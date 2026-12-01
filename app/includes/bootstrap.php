<?php

declare(strict_types=1);

function app_config(): array
{
    static $config = null;
    if (is_array($config)) {
        return $config;
    }

    $localFile = dirname(__DIR__) . '/config/config.php';
    $exampleFile = dirname(__DIR__) . '/config/config.example.php';
    $config = require is_file($localFile) ? $localFile : $exampleFile;

    $config['base_url'] = rtrim((string) (getenv('APP_BASE_URL') ?: $config['base_url']), '/');
    $config['db']['host'] = getenv('DB_HOST') ?: $config['db']['host'];
    $config['db']['port'] = getenv('DB_PORT') ?: $config['db']['port'];
    $config['db']['name'] = getenv('DB_NAME') ?: $config['db']['name'];
    $config['db']['user'] = getenv('DB_USER') ?: $config['db']['user'];
    $config['db']['password'] = getenv('DB_PASSWORD') ?: $config['db']['password'];

    date_default_timezone_set($config['timezone']);
    return $config;
}

$cookieSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_name('painel_enade_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $cookieSecure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';

