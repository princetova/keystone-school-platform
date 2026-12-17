<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AdmissionsStaffAuthentication
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('release.public_only') && config('admissions.enabled')) {
            if ($request->routeIs('verification.notice', 'verification.verify', 'verification.send') && $request->user() !== null) {
                abort_unless($request->user()->can_manage_admission_enquiries, 403);
            }
            if ($request->isMethod('post') && $request->routeIs('password.email', 'password.update')) {
                $eligible = User::query()->where('email', Str::lower(trim((string) $request->input('email'))))->where('can_manage_admission_enquiries', true)->exists();
                if (! $eligible) {
                    if ($request->routeIs('password.email')) {
                        return $request->wantsJson() ? response()->json(['message' => __(Password::RESET_LINK_SENT)]) : back()->with('status', __(Password::RESET_LINK_SENT));
                    }

                    return back()->withErrors(['email' => __('passwords.token')]);
                }
            }
            if ($request->routeIs('two-factor.login', 'two-factor.login.store') && $request->session()->has('login.id')) {
                if (! User::query()->whereKey($request->session()->get('login.id'))->where('can_manage_admission_enquiries', true)->exists()) {
                    $request->session()->forget(['login.id', 'login.remember']);

                    return redirect()->route('login');
                }
            }
        }

        return $next($request);
    }
}
