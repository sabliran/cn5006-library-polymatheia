<?php
/**
 * Shared page header and navigation.
 *
 * Variables read from the including page:
 *   $pageTitle (string) — text of the <title>
 *   $loadMap   (bool)   — load the Leaflet CSS/JS for the map
 *
 * @package Polymatheia
 */
$pageTitle = $pageTitle ?? APP_NAME;
$loadMap   = $loadMap ?? false;
$current   = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Δημοτική Βιβλιοθήκη Πολυμάθεια — κατάλογος, κρατήσεις και δανεισμοί βιβλίων online.">
    <title><?= e($pageTitle) ?> · Πολυμάθεια</title>
    <link rel="icon" href="pictures/logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;600;700&family=Noto+Serif:wght@600;700&display=swap">
    <?php if ($loadMap): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <?php endif; ?>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/nav.js" defer></script>
    <script src="js/validation.js" defer></script>
</head>
<body>
<a class="skip-link" href="#main">Μετάβαση στο περιεχόμενο</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">
            <img src="pictures/logo.svg" alt="" width="36" height="36">
            <span>Πολυμάθεια<small>Δημοτική Βιβλιοθήκη</small></span>
        </a>
        <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="Μενού">
            <span></span><span></span><span></span>
        </button>
        <nav id="main-nav" class="main-nav">
            <ul>
                <?php if (Auth::check()): ?>
                    <li><a href="index.php">Αρχική</a></li>
                    <li><a href="dashboard.php" <?= $current === 'dashboard.php' ? 'aria-current="page"' : '' ?>>Dashboard</a></li>
                    <li class="nav-user"><span><?= e(Auth::username()) ?> · <?= e(Auth::roleLabel(Auth::roleId())) ?></span></li>
                    <li><a class="btn btn-outline" href="logout.php">Αποσύνδεση</a></li>
                <?php else: ?>
                    <li><a href="index.php#about">Η βιβλιοθήκη</a></li>
                    <li><a href="index.php#services">Υπηρεσίες</a></li>
                    <li><a href="index.php#visit">Επίσκεψη</a></li>
                    <li><a href="login.php" <?= $current === 'login.php' ? 'aria-current="page"' : '' ?>>Σύνδεση</a></li>
                    <li><a class="btn btn-primary" href="register.php">Εγγραφή</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
<main id="main">
<?php foreach (take_flashes() as $f): ?>
    <div class="container"><div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div></div>
<?php endforeach; ?>
