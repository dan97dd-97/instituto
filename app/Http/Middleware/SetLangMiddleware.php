<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLangMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Para depuración: ver lo que hay en sesión
        info(session()->all());

        // Tomar el idioma de la sesión, si no existe usar el default
        $locale = session('locale', config('app.locale'));

        // Validar que sea uno de los idiomas soportados
        if (!in_array($locale, ['es', 'en', 'bg'])) {
            $locale = config('app.locale');
        }

        // Aplicar el idioma a la app
        app()->setLocale($locale);

        return $next($request);
    }
}
