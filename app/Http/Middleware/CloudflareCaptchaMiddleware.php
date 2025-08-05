<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CloudflareCaptchaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->get('captcha_passed')) {
            return $next($request);
        }

        // Show CAPTCHA verification page
        return response()->view('captcha.verify', [
            'endpoint' => $request->url()
        ]);
    }
}
