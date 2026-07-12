<?php
ob_start();
// Keep login sessions for a longer period (1 year).
$sessionLifetime = 31536000;
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
ini_set('session.gc_maxlifetime', (string)$sessionLifetime);
ini_set('session.cookie_lifetime', (string)$sessionLifetime);
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => $sessionLifetime,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();
ini_set('max_execution_time', '3000');
define('domain', 'http://localhost/eddc/');
define('DB_NAME', 'eddc');
define('DB_USER', 'root');
define('DB_PASS', '');
spl_autoload_register(function($clsname){
    include_once 'config/'.$clsname.'.php';
});
$db = new Functions();
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = md5(time());
}

require_once  'phpoffice/vendor/autoload.php';