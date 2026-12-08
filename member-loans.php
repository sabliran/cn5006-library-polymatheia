<?php
/**
 * Member page: loans (placeholder for Part B).
 * Only users with the ROLE_MEMBER role may open it; others get "Forbidden Action".
 *
 * @package Polymatheia
 */
require __DIR__ . '/includes/bootstrap.php';

Auth::requireRole(ROLE_MEMBER);
render_placeholder('Οι δανεισμοί μου', 'Τα βιβλία που έχετε δανειστεί και οι ημερομηνίες επιστροφής τους.');
