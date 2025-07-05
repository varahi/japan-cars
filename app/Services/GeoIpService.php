<?php

namespace App\Services;

use GeoIp2\Database\Reader;

class GeoIpService
{
    private $reader;
    public function __construct()
    {
        $this->reader = new Reader(storage_path('geoip/GeoLite2-City.mmdb'));
    }

    public function getCityByIp($ip)
    {
        //$ip = $request->ip();
        //$ip = '80.91.223.74';
        $ip = '176.15.169.77';

        try {
            $record = $this->reader->city($ip);
            return $record->city->name ?? null;
        } catch (\Exception $e) {
            return null; // Или логируйте ошибку
        }
    }
}
