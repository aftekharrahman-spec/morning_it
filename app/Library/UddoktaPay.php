<?php

namespace App\Library;

use Exception;
use App\Models\SiteSetting;

class UddoktaPay
{
    /**
     * Get configured API Domain
     */
    public static function getPaymentDomain(): string
    {
        $domain = SiteSetting::get('uddoktapay_domain');
        if (empty($domain)) {
            $domain = env('UDDOKTAPAY_PAYMENT_DOMAIN') ?: env('UDDOKTAPAY_API_URL');
        }
        if (empty($domain)) {
            $domain = 'https://sandbox.uddoktapay.com';
        }
        $domain = rtrim($domain, '/');
        // If domain ends with /api, remove it because /api/checkout-v2 appends /api
        $domain = preg_replace('/\/api$/i', '', $domain);
        return rtrim($domain, '/');
    }

    /**
     * Get configured API Key
     */
    public static function getApiKey(): string
    {
        $key = SiteSetting::get('uddoktapay_api_key');
        if (empty($key)) {
            $key = env('UDDOKTAPAY_API_KEY', '');
        }
        return trim($key);
    }

    /**
     * Check if UddoktaPay is enabled
     */
    public static function isEnabled(): bool
    {
        return SiteSetting::get('uddoktapay_enabled', '1') === '1' && !empty(self::getApiKey());
    }

    /**
     * Send payment request & get checkout URL
     *
     * @param array $requestData
     * @return string Payment checkout URL
     * @throws Exception
     */
    public static function init_payment(array $requestData): string
    {
        $domain = self::getPaymentDomain();
        $host = parse_url($domain, PHP_URL_HOST);
        $scheme = parse_url($domain, PHP_URL_SCHEME) ?: 'https';
        
        if (empty($host)) {
            $host = str_replace(['http://', 'https://'], '', $domain);
        }

        $apiUrl = "{$scheme}://{$host}/api/checkout-v2";
        $apiKey = self::getApiKey();

        if (empty($apiKey)) {
            throw new Exception("UddoktaPay API Key is not configured in Admin Panel.");
        }

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($requestData),
            CURLOPT_HTTPHEADER => [
                "RT-UDDOKTAPAY-API-KEY: " . $apiKey,
                "accept: application/json",
                "content-type: application/json"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            throw new Exception("cURL Error: " . $err);
        }

        $result = json_decode($response, true);

        if (isset($result['status']) && $result['status'] === true && isset($result['payment_url'])) {
            return $result['payment_url'];
        }

        if (isset($result['payment_url'])) {
            return $result['payment_url'];
        }

        $message = $result['message'] ?? 'Unable to connect to UddoktaPay payment gateway.';
        throw new Exception($message);
    }

    /**
     * Verify payment with invoice ID
     *
     * @param string $invoice_id
     * @return array
     * @throws Exception
     */
    public static function verify_payment(string $invoice_id): array
    {
        $domain = self::getPaymentDomain();
        $host = parse_url($domain, PHP_URL_HOST);
        $scheme = parse_url($domain, PHP_URL_SCHEME) ?: 'https';

        if (empty($host)) {
            $host = str_replace(['http://', 'https://'], '', $domain);
        }

        $verifyUrl = "{$scheme}://{$host}/api/verify-payment";
        $apiKey = self::getApiKey();

        $invoice_data = [
            'invoice_id' => $invoice_id
        ];

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $verifyUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($invoice_data),
            CURLOPT_HTTPHEADER => [
                "RT-UDDOKTAPAY-API-KEY: " . $apiKey,
                "accept: application/json",
                "content-type: application/json"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            throw new Exception("cURL Error: " . $err);
        }

        $result = json_decode($response, true);

        if (is_array($result)) {
            return $result;
        }

        throw new Exception("Invalid response from UddoktaPay verification service.");
    }
}
