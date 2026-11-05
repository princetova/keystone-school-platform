<?php

namespace App\Providers;

use App\Models\GuardianRecord;
use App\Models\StudentRecord;
use App\Models\User;
use App\Policies\GuardianRecordPolicy;
use App\Policies\StudentRecordPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(GuardianRecord::class, GuardianRecordPolicy::class);
        Gate::policy(StudentRecord::class, StudentRecordPolicy::class);
        Gate::define(
            'manage-academic-enrollment',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_academic_enrollment,
        );
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
