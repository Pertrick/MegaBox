<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'planetf' => [
        'validation_url' => env('PLANET_F_VALIDATION_URL'),
        'api_key' => env('PLANET_F_API_KEY'),
        'airtime_url' => env('PLANET_F_AIRTIME_URL', 'https://planetf.com.ng/api/v2/bulk/airtime'),
        'data_url' => env('PLANET_F_DATA_URL', 'https://planetf.com.ng/api/v2/bulk/data'),
        'data_token' => env('PLANET_F_DATA_TOKEN'),
        /** When PIN is empty (Korapay / guest bulk data + airtime). Wallet users still pass their real PIN. */
        'default_bulk_data_pin' => env('PLANET_F_DEFAULT_BULK_DATA_PIN', ''),
        /** Planet F account email for Korapay (guest) bulk fulfillment; buyer email stays on the order for payment only. */
        'default_bulk_fulfillment_email' => env('PLANET_F_DEFAULT_BULK_FULFILLMENT_EMAIL', ''),
        /** Base URL for read-only bundle catalog (MTN/Airtel/Glo/9Mobile pricing pages). */
        'plan_catalog_base_url' => rtrim(env('PLANET_F_PLAN_CATALOG_BASE_URL', 'https://planetf.com.ng/api/v2'), '/').'/',
        /** HTTP Authorization header value for catalog calls (often same as PLANET_F_API_KEY). */
        'plan_catalog_authorization' => env('PLANET_F_PLAN_CATALOG_AUTH', env('PLANET_F_API_KEY')),
    ],

    /*
    | MCD (5star) — GET catalogue when PLAN_CATALOG_DRIVER=MCD (same paths as Planet F: airtime, data/{NETWORK}).
    | Base example: https://transactiontest.mcd.5starcompany.com.ng/api/v1/
    */
    'mcd' => [
        /** Prefer MCD_CATALOG_BASE_URL. MCD_CATALOG_LIST_URL kept only as legacy fallback when it holds an API root (not …/reseller/list). */
        'catalog_base_url' => rtrim((string) (env('MCD_CATALOG_BASE_URL')
            ?: env('MCD_CATALOG_TRANSACTION_BASE_URL')
            ?: env('MCD_CATALOG_LIST_URL')
            ?: 'https://transactiontest.mcd.5starcompany.com.ng/api/v1'), '/').'/',
        'catalog_authorization' => env('MCD_CATALOG_AUTH', env('MCD_PAYMENT_KEY')),
        'timeout_seconds' => (int) env('MCD_CATALOG_TIMEOUT', 30),
        /** Reseller pay (bulk fulfillment) when TELECOM_FULFILLMENT_DRIVER=mcd */
        'pay_url' => env('MCD_PAY_URL', 'https://test.mcd.5starcompany.com.ng/api/reseller/pay'),
    ],

];
