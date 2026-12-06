<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetDisplayLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $original = app()->getLocale();
        $selected = $request->session()->get('display_locale');

        if (in_array($selected, ['fa', 'en'], true)) {
            app()->setLocale($selected);
        }

        try {
            return $next($request);
        } finally {
            if (app()->getLocale() !== $original) {
                app()->setLocale($original);
            }
        }
    }
}
