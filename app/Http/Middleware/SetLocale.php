<?php

namespace App\Http\Middleware;

    use Closure;
    use Illuminate\Support\Facades\App;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Cookie;

class SetLocale
{
    public function handle($request, Closure $next)
    {
        // Check for ?lang= in the URL
        if ($request->has('lang')) {
            $language = $request->get('lang');
            Session::put('app_locale', $language); // Update session
            Cookie::queue('lang', $language, 43200); // Update cookie (30 days)
        } elseif (Session::has('app_locale')) {
            $language = Session::get('app_locale');
        } elseif (Cookie::has('lang')) {
            $language = Cookie::get('lang');
        } else {
            $language = 'fr'; // Default language
        }

        App::setLocale($language); // Set the application locale

        return $next($request);
    }
}
