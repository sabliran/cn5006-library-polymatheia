<?php
/**
 * Member page: catalog (placeholder for Part B).
 * Only users with the ROLE_MEMBER role may open it; others get "Forbidden Action".
 *
 * @package Polymatheia
 */
require __DIR__ . '/includes/bootstrap.php';

Auth::requireRole(ROLE_MEMBER);
render_placeholder('Κατάλογος βιβλίων', 'Αναζήτηση στον κατάλογο και κράτηση διαθέσιμων αντιτύπων.');
