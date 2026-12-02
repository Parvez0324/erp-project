<?php

namespace App\Http\Middleware;

use Closure;

class XSS
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if($request->method() == 'POST' || $request->method() == 'PUT')
        {
            $input = $request->all();
            array_walk_recursive($input, function(&$input) {
                if ($input && is_string($input)) {
                    $input  = clean($input);
                }
            });
            $request->merge($input);
            $response = $next($request);
        } else {
            if ($request->query()) {
                $input = $request->all();
                array_walk_recursive($input, function(&$input) {
                    if ($input && is_string($input)) {
                        $input = htmlentities(clean($input));
                    }
                });
                $request->merge($input);
            }
            $response = $next($request);
        }

        // Enterprise Security Headers
        if ($response && method_exists($response, 'header')) {
            $response->header('X-Frame-Options', 'SAMEORIGIN');
            $response->header('X-Content-Type-Options', 'nosniff');
            $response->header('X-XSS-Protection', '1; mode=block');
            $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');
        }

        return $response;

    }
}
