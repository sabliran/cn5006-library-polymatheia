<?php
/**
 * Member page: reservations (placeholder for Part B).
 * Only users with the ROLE_MEMBER role may open it; others get "Forbidden Action".
 *
 * @package Polymatheia
 */
require __DIR__ . '/includes/bootstrap.php';

Auth::requireRole(ROLE_MEMBER);
render_placeholder('Οι κρατήσεις μου', 'Λίστα με τις ενεργές και παλαιότερες κρατήσεις σας, με δυνατότητα ακύρωσης.');
