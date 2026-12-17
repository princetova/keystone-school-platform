<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Http\Responses\AdmissionsApplicantRegisterResponse;
use App\Http\Responses\KeystoneLoginResponse;
use App\Http\Responses\KeystonePasskeyLoginResponse;
use App\Http\Responses\KeystoneVerifyEmailResponse;
use App\Models\StudentRecord;
use App\Models\User;
use App\Support\StudentRegistrationNumber;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\RegisterResponse;
use Laravel\Fortify\Contracts\VerifyEmailResponse;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Laravel\Passkeys\Contracts\PasskeyLoginResponse;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(RegisterResponse::class, AdmissionsApplicantRegisterResponse::class);
        $this->app->singleton(LoginResponse::class, KeystoneLoginResponse::class);
        $this->app->singleton(VerifyEmailResponse::class, KeystoneVerifyEmailResponse::class);
        $this->app->singleton(PasskeyLoginResponse::class, KeystonePasskeyLoginResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('release.public_only') && config('admissions.enabled')) {
            config(['fortify.home' => '/admin/admission-enquiries']);
        }
        $this->configureActions();
        $this->configureAuthentication();
        $this->configureViews();
        $this->configureRateLimiting();
    }

    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::createUsersUsing(CreateNewUser::class);
    }

    /**
     * Preserve email login for every account while allowing activated students
     * to use their permanent school registration number as the username.
     */
    private function configureAuthentication(): void
    {
        Fortify::authenticateUsing(function (Request $request): ?User {
            $login = trim((string) $request->input(Fortify::username()));

            if (str_contains($login, '@')) {
                $user = User::query()->where('email', Str::lower($login))->first();
            } else {
                $registrationNumber = StudentRegistrationNumber::normalize($login);
                $user = StudentRegistrationNumber::isValid($registrationNumber)
                    ? StudentRecord::query()
                        ->with('user')
                        ->where('registration_number', $registrationNumber)
                        ->whereNotNull('user_id')
                        ->first()?->user
                    : null;
            }

            if (config('release.public_only') && config('admissions.enabled') && ($user === null || ! $user->can_manage_admission_enquiries)) {
                return null;
            }

            return $user !== null && Hash::check((string) $request->input('password'), $user->password)
                ? $user
                : null;
        });
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(fn (Request $request) => Inertia::render(config('release.public_only') && config('admissions.enabled') ? 'public/admissions/StaffLogin' : 'auth/Login', [
            'canResetPassword' => Features::enabled(Features::resetPasswords()),
            'status' => $request->session()->get('status'),
        ]));

        Fortify::resetPasswordView(fn (Request $request) => Inertia::render('auth/ResetPassword', [
            'email' => $request->email,
            'token' => $request->route('token'),
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]));

        Fortify::requestPasswordResetLinkView(fn (Request $request) => Inertia::render('auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::verifyEmailView(fn (Request $request) => Inertia::render('auth/VerifyEmail', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::registerView(fn () => Inertia::render('auth/Register', [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]));

        Fortify::twoFactorChallengeView(fn () => Inertia::render('auth/TwoFactorChallenge'));

        Fortify::confirmPasswordView(fn () => Inertia::render('auth/ConfirmPassword'));
    }

    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('admission-enquiries', fn (Request $request) => [
            Limit::perMinute(5)->by('minute:'.hash_hmac('sha256', (string) $request->ip(), (string) config('app.key'))),
            Limit::perHour(20)->by('hour:'.hash_hmac('sha256', (string) $request->ip(), (string) config('app.key'))),
        ]);
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('passkeys', function (Request $request) {
            return Limit::perMinute(10)->by(
                ($request->input('credential.id') ?: $request->session()->getId()).'|'.$request->ip(),
            );
        });
    }
}
