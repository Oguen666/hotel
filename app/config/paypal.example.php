<?php
if (!defined('PAYPAL_CLIENT_ID')) {
    define('PAYPAL_CLIENT_ID', getenv('PAYPAL_CLIENT_ID') ?: '');
}
if (!defined('PAYPAL_CLIENT_SECRET')) {
    define('PAYPAL_CLIENT_SECRET', getenv('PAYPAL_CLIENT_SECRET') ?: '');
}
if (!defined('PAYPAL_API_BASE')) {
    define('PAYPAL_API_BASE', getenv('PAYPAL_API_BASE') ?: 'https://api-m.sandbox.paypal.com');
}
if (!defined('PAYPAL_CURRENCY')) {
    define('PAYPAL_CURRENCY', 'MXN');
}
if (!defined('PAYPAL_BRAND_NAME')) {
    define('PAYPAL_BRAND_NAME', 'Gran Hotel Campestre');
}
