<?php
/**
 * Librarian page: loans (placeholder for Part B).
 * Only users with the ROLE_LIBRARIAN role may open it; others get "Forbidden Action".
 *
 * @package Polymatheia
 */
require __DIR__ . '/includes/bootstrap.php';

Auth::requireRole(ROLE_LIBRARIAN);
render_placeholder('Δανεισμοί', 'Καταχώρηση δανεισμών, επιστροφών και καθυστερήσεων.');
