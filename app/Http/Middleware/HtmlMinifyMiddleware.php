<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use voku\helper\HtmlMin;

class HtmlMinifyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Получаем ответ от следующего слоя
        $response = $next($request);

        // Проверяем, что ответ является HTML
        if ($response->headers->get('Content-Type') === 'text/html; charset=UTF-8') {
            $htmlMin = new HtmlMin();

            // Минимизируем HTML
            $minifiedHtml = $htmlMin->minify($response->getContent());
            $response->setContent($minifiedHtml);
        }

        return $response;

        //return $next($request);
    }
}
