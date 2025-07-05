<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use GeoIp2\Database\Reader;

class GeoLocationMiddleware
{
    private $reader;

    public function __construct()
    {
        $this->reader = new Reader(storage_path('geoip/GeoLite2-City.mmdb'));
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Получаем IP-адрес пользователя
            $ip = $request->ip();

            // Получаем данные геолокации
            $record = $this->reader->city($ip);

            // Получаем город
            $city = $record->city->name ?? null;

            // Сохраняем город в сессии
            if ($city) {
                session(['city' => $city]);
            }
        } catch (\Exception $e) {
            // Обработка ошибок, если IP не найден в базе данных
        }

        return $next($request);
    }
}
