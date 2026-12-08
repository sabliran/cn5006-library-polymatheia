<?php
/**
 * Common startup: config, class loading, hardened session.
 * Every page includes this file first.
 *
 * @package Polymatheia
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

// Load classes from includes/ on demand (Database, Validator, Auth).
spl_autoload_register(static function (string $class): void {
    $file = __DIR__ . '/' . $class . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,   // JS cannot read the session cookie
        'samesite' => 'Lax',  // basic CSRF protection
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_name('POLYSESSID');
    session_start();
}
