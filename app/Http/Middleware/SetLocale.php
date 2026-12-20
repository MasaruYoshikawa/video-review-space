<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Stevebauman\Location\Facades\Location;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (Session::has('applocale')) {
            App::setLocale(Session::get('applocale'));
        } else {
            $position = Location::get();
            $locale = ($position && $position->countryName != 'Japan' && $position->countryName != 'New Zealand')
                ? 'en'
                : 'ja';

            Session::put('applocale', $locale);
            App::setLocale($locale);
        }

        return $next($request);
    }
}
