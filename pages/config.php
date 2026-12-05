<?php
// Basic configuration for MDRRMO web app

date_default_timezone_set('Asia/Manila');

// Server-only overrides (e.g. Hostinger DB credentials) live OUTSIDE public_html
// so Git deployments never overwrite them. The file only needs define() calls.
$serverConfigFile = dirname(__DIR__, 2) . '/centrix-config.php';
if (is_file($serverConfigFile)) {
    require_once $serverConfigFile;
}

// Local XAMPP defaults, used only when the server file doesn't define them.
defined('DB_HOST') || define('DB_HOST', 'localhost'); // On Hostinger, PHP must use localhost (srv2050.hstgr.io is remote-only)
defined('DB_NAME') || define('DB_NAME', 'u148239449_mdrrmoFinal');
defined('DB_USER') || define('DB_USER', 'u148239449_centrix');
defined('DB_PASS') || define('DB_PASS', 'Martefloresjr09');

// Mail settings for PHPMailer (configure according to your SMTP provider)
const MAIL_FROM_ADDRESS  = 'centrixomdrrmo@gmail.com'; //old email ko
const MAIL_FROM_NAME     = 'MDRRMO San Ildefonso';
const MAIL_SMTP_HOST     = 'smtp.gmail.com';
const MAIL_SMTP_PORT     = 587;
const MAIL_SMTP_USERNAME = 'centrixomdrrmo@gmail.com'; //old email ko
const MAIL_SMTP_PASSWORD = 'mfbm souh dcwv bnnx'; //sdayahycscuwagro - old app just incase
const MAIL_SMTP_SECURE   = 'tls';

// Weather API (optional, used by cron_fetch_weather.php)
// Obtain an API key from a provider such as OpenWeatherMap and place it here.
const WEATHER_API_KEY = '69eaf017b4b5ae9da5f860057b79920d';

