<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PublicReleaseBoundary
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('release.public_only')) {
            return $next($request);
        }

        $path = rawurldecode($request->getPathInfo());
        $pages = [
            '/', '/the-school', '/academics', '/school-life', '/admissions', '/news', '/alumni',
            '/discover-keystone', '/academics/learning-journey', '/boarding', '/life-at-keystone',
            '/health-and-safety', '/admissions/plan-your-visit', '/events', '/up',
        ];
        $publishedResource = preg_match('~^/(?:news|events|school-life)/[a-zA-Z0-9][a-zA-Z0-9_-]*$~D', $path) === 1
            || preg_match('~^/(?:news-events|school-life)/media/[0-9]+$~D', $path) === 1;

        $enquiryAccess = false;
        if (config('admissions.enabled')) {
            $method = $request->method();
            $read = in_array($method, ['GET', 'HEAD'], true);
            $enquiryAccess = ($path === '/admissions/enquiry' && ($read || $method === 'POST'))
                || ($read && $path === '/admissions/enquiry/received')
                || ($read && preg_match('~^/admissions/enquiry/whatsapp/[12]$~D', $path) === 1)
                || ($read && preg_match('~^/admin/admission-enquiries(?:/[1-9][0-9]*)?$~D', $path) === 1)
                || ($method === 'PATCH' && preg_match('~^/admin/admission-enquiries/[1-9][0-9]*$~D', $path) === 1)
                || ($method === 'POST' && preg_match('~^/admin/admission-enquiries/[1-9][0-9]*/notifications/retry$~D', $path) === 1)
                || (($read || $method === 'POST') && in_array($path, ['/login', '/forgot-password', '/two-factor-challenge'], true))
                || ($method === 'POST' && in_array($path, ['/logout', '/reset-password', '/email/verification-notification', '/passkeys/login'], true))
                || ($read && in_array($path, ['/email/verify', '/passkeys/login/options'], true))
                || ($read && preg_match('~^/reset-password/[a-zA-Z0-9_-]{20,128}$~D', $path) === 1)
                || ($read && preg_match('~^/email/verify/[1-9][0-9]*/[a-f0-9]{40}$~D', $path) === 1);
        }

        if (! $enquiryAccess && (! in_array($request->method(), ['GET', 'HEAD'], true) || (! in_array($path, $pages, true) && ! $publishedResource))) {
            $response = response('Private school services are not available in this public website release.', 503)
                ->header('Content-Type', 'text/plain; charset=UTF-8')
                ->header('Cache-Control', 'no-store, private');
        } else {
            $response = $next($request);
        }

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', $enquiryAccess ? 'no-referrer' : 'strict-origin-when-cross-origin');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        if ($enquiryAccess) {
            $response->headers->set('Cache-Control', 'no-store, private');
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }
        if (config('release.noindex')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }

        return $response;
    }
}
