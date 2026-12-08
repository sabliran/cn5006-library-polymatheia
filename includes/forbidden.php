<?php
/**
 * 403 page shown by Auth::requireRole() when a user opens a page of
 * the other role. Rendered inside the normal layout.
 *
 * @package Polymatheia
 */
require __DIR__ . '/header.php';
?>
<section class="container narrow">
    <div class="card forbidden">
        <p class="forbidden-code">403</p>
        <h1>Forbidden Action</h1>
        <p>Η σελίδα αυτή δεν είναι διαθέσιμη για τον ρόλο
            <strong><?= e(Auth::roleLabel(Auth::roleId())) ?></strong>.</p>
        <a class="btn btn-primary" href="dashboard.php">Επιστροφή στο dashboard</a>
    </div>
</section>
<?php require __DIR__ . '/footer.php';
