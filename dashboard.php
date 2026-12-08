<?php
/**
 * Shared dashboard for logged-in users (menu per role).
 * Visitors without a session are redirected to login.php.
 *
 * @package Polymatheia
 */
require __DIR__ . '/includes/bootstrap.php';

Auth::requireLogin();

$pageTitle = 'Dashboard';
$menu      = Auth::MENUS[Auth::roleId()];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/dashboard-menu.php';
?>
    <section class="dash-content">
        <h1>Καλώς ήρθατε, <?= e(Auth::username()) ?></h1>
        <p class="muted">Είστε συνδεδεμένος/η ως <strong><?= e(Auth::roleLabel(Auth::roleId())) ?></strong>.
            Επιλέξτε μια ενότητα από το μενού.</p>
        <div class="tiles">
            <?php foreach ($menu as $file => $label): ?>
                <a class="tile" href="<?= e($file) ?>">
                    <span class="tile-title"><?= e($label) ?></span>
                    <span class="tile-note">Β΄ Μέρος</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php';
