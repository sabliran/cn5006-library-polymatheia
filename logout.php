<?php
/**
 * Destroys the session and redirects to the public page.
 *
 * @package Polymatheia
 */
require __DIR__ . '/includes/bootstrap.php';

Auth::logout();
redirect('index.php');
