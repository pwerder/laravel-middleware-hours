<?php

namespace App\Http\Middleware;

use App\Services\CheckingDate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckNoBusinessHours
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $businessHours = CheckingDate::businessHours();

        if ($businessHours) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
