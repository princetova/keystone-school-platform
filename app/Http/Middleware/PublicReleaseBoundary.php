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

        if (! in_array($request->method(), ['GET', 'HEAD'], true) || (! in_array($path, $pages, true) && ! $publishedResource)) {
            $response = response('Private school services are not available in this public website release.', 503)
                ->header('Content-Type', 'text/plain; charset=UTF-8')
                ->header('Cache-Control', 'no-store, private');
        } else {
            $response = $next($request);
        }

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        if (config('release.noindex')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }

        return $response;
    }
}
