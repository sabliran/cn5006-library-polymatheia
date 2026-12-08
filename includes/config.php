<?php
/**
 * Configuration constants (DB credentials, registration codes, roles).
 *
 * Defaults match a stock XAMPP install (root user, empty password).
 * Each DB value can be overridden with an environment variable of the
 * same name, so the app runs unchanged on another server.
 *
 * @package Polymatheia
 */

define('APP_NAME', 'Δημοτική Βιβλιοθήκη «Πολυμάθεια»');

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'library_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

/** Role ids — must match the rows of the `roles` table. */
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

/**
 * Registration codes handed out by the library management.
 * Key = role_id, value = the code a user must type to get that role.
 */
define('REGISTRATION_CODES', [
    ROLE_MEMBER    => 'MEMB2026',
    ROLE_LIBRARIAN => 'LIBR2026',
]);

/** Library location shown on the public map. */
define('LIBRARY_LAT', 37.98026);
define('LIBRARY_LNG', 23.73128);
