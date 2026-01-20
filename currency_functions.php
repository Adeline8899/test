<?php
// includes/currency_functions.php

class CurrencyManager {
    // Курсы валют к KZT (тенге) - основная валюта
    private static $exchangeRates = [
        'KZT' => 1.0,       // Базовая валюта
        'RUB' => 5.0,       // 1 RUB = 5 KZT (примерный курс)
        'USD' => 450.0,     // 1 USD = 450 KZT (примерный курс)
        'EUR' => 490.0      // 1 EUR = 490 KZT (примерный курс)
    ];
    
    // Символы валют
    private static $currencySymbols = [
        'KZT' => '₸',
        'RUB' => '₽',
        'USD' => '$',
        'EUR' => '€'
    ];
    
    /**
     * Получить курс обмена для валюты
     */
    public static function getExchangeRate($currency) {
        return self::$exchangeRates[$currency] ?? self::$exchangeRates['KZT'];
    }
    
    /**
     * Конвертировать цену из KZT в другую валюту
     */
    public static function convertFromKzt($priceKzt, $targetCurrency) {
        $rate = self::getExchangeRate($targetCurrency);
        return $priceKzt / $rate;
    }
    
    /**
     * Получить символ валюты
     */
    public static function getCurrencySymbol($currency) {
        return self::$currencySymbols[$currency] ?? '₸';
    }
    
    /**
     * Форматировать цену с символом валюты
     */
    public static function formatPrice($price, $currency) {
        $symbol = self::getCurrencySymbol($currency);
        $formattedPrice = number_format($price, 0, '', ' ');
        
        // Для RUB и KZT символ ставится после цифры
        if ($currency === 'RUB' || $currency === 'KZT') {
            return $formattedPrice . ' ' . $symbol;
        }
        // Для USD и EUR символ ставится перед цифрой
        else {
            return $symbol . ' ' . $formattedPrice;
        }
    }
    
    /**
     * Получить валюту пользователя
     */
    public static function getUserCurrency($pdo, $userId = null) {
        // Если пользователь авторизован, берем его валюту из БД
        if ($userId && isset($_SESSION['user_id'])) {
            try {
                $stmt = $pdo->prepare("SELECT currency FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch();
                
                if ($user && $user['currency']) {
                    return $user['currency'];
                }
            } catch (Exception $e) {
                error_log("Ошибка получения валюты пользователя: " . $e->getMessage());
            }
        }
        
        // По умолчанию KZT
        return 'KZT';
    }
}