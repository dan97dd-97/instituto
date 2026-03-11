<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLangMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        //lang le establezco con uno de estos valores:
        //si tngo en variable de seseión llamada lang
        //si no le dejo el valor que tengo en el fichero de configuración
        $lang=session("lang")?? config("app.locale");

        //modifico la variable de mi app global Locale
        app()->setLocale($lang);

        return $next($request);
    }
}
