<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLanguage
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check if lang parameter exists in URL
        if ($request->has('lang')) {
            $lang = $request->get('lang');
            if (in_array($lang, ['fr', 'en'])) {
                Session::put('locale', $lang);
            }
        }

        // 2. Set the application locale
        $locale = Session::get('locale', config('app.locale'));
        App::setLocale($locale);

        return $next($request);
    }
}
