<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CurrencyService
{
    public function getExchangeRates()
    {
        // Используем кэш для хранения данных курс валют
        return Cache::remember('exchange_rates', 1440, function () { // 1440 минут = 1 день
            $url = 'https://www.cbr-xml-daily.ru/daily_utf8.xml';

            // Загружаем XML
            $xmlData = simplexml_load_file($url);

            // Проверка на успешную загрузку
            if ($xmlData === false) {
                return null; // Не удалось загрузить данные
            }

            // Указываем валюты, которые нас интересуют
            $currencies = ['JPY', 'KRW', 'USD', 'EUR', 'CNY'];

            // Создаем массив для хранения курсов валют
            $exchangeRates = [];

            // Перебираем валюты и получаем их курсы
            foreach ($currencies as $currency) {
                foreach ($xmlData->Valute as $valute) {
                    if ($valute->CharCode == $currency) {
                        // Сохраняем курс валюты по отношению к рублю
                        $exchangeRates[$currency] = (float)$valute->Value;
                    }
                }
            }

            return $exchangeRates;
        });
    }
}
