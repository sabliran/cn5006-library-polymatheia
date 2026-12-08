<?php
/**
 * Librarian page: reservations (placeholder for Part B).
 * Only users with the ROLE_LIBRARIAN role may open it; others get "Forbidden Action".
 *
 * @package Polymatheia
 */
require __DIR__ . '/includes/bootstrap.php';

Auth::requireRole(ROLE_LIBRARIAN);
render_placeholder('Κρατήσεις', 'Όλες οι κρατήσεις των μελών και μετατροπή τους σε δανεισμό.');
