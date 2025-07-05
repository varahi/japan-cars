<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use GeoIp2\Database\Reader;
use Illuminate\Support\Facades\Session;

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
        if (!Session::has('city')) {

            //$ip = $request->ip();
            //$ip = '80.91.223.74';
            $ip = '176.15.169.77';
            $city = $this->getCityByIp($ip);

            if ($city) {
                Session::put('city', $city);
            }
        }


        return $next($request);
    }

    private function getCityByIp($ip)
    {
        try {
            $record = $this->reader->city($ip);
            return $record->city->name ?? null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
