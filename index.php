<?php
/**
 * Public library homepage: info, images, map, login/register links.
 *
 * @package Polymatheia
 */
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Αρχική';
$loadMap   = true;
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <p class="eyebrow">Δημοτική Βιβλιοθήκη Αθήνας</p>
            <h1>Πολυμάθεια — η βιβλιοθήκη της γειτονιάς σου, τώρα και online.</h1>
            <p>Πάνω από 40.000 τίτλοι, αναγνωστήρια, εργαστήρια για παιδιά και
                ψηφιακές υπηρεσίες. Γίνε μέλος, κάνε κράτηση από το κινητό σου και
                παρέλαβε το βιβλίο στον πάγκο δανεισμού.</p>
            <div class="hero-actions">
                <?php if (Auth::check()): ?>
                    <a class="btn btn-primary btn-lg" href="dashboard.php">Μετάβαση στο dashboard</a>
                <?php else: ?>
                    <a class="btn btn-primary btn-lg" href="register.php">Εγγραφή</a>
                    <a class="btn btn-outline btn-lg" href="login.php">Σύνδεση</a>
                <?php endif; ?>
            </div>
        </div>
        <img class="hero-img" src="pictures/library-building.svg"
             alt="Η πρόσοψη της Δημοτικής Βιβλιοθήκης Πολυμάθεια" width="560" height="420">
    </div>
</section>

<section id="about" class="section">
    <div class="container">
        <h2>Η βιβλιοθήκη</h2>
        <div class="grid-2">
            <p>Η Δημοτική Βιβλιοθήκη «Πολυμάθεια» λειτουργεί από το 1962 στο κέντρο
                της Αθήνας. Στεγάζεται σε ένα διατηρητέο νεοκλασικό κτίριο που
                ανακαινίστηκε το 2024, με προσβασιμότητα για άτομα με αναπηρία,
                δωρεάν Wi-Fi και 120 θέσεις μελέτης.</p>
            <p>Η συλλογή περιλαμβάνει ελληνική και ξένη λογοτεχνία, επιστημονικά
                συγγράμματα, παιδικά βιβλία και τοπικό αρχείο. Κάθε αντίτυπο είναι
                καταχωρημένο ξεχωριστά, ώστε να βλέπετε σε πραγματικό χρόνο αν είναι
                διαθέσιμο για κράτηση.</p>
        </div>
        <ul class="stats">
            <li><strong>40.000+</strong><span>τίτλοι</span></li>
            <li><strong>120</strong><span>θέσεις μελέτης</span></li>
            <li><strong>6.500</strong><span>ενεργά μέλη</span></li>
            <li><strong>21 ημέρες</strong><span>διάρκεια δανεισμού</span></li>
        </ul>
    </div>
</section>

<section id="services" class="section section-alt">
    <div class="container">
        <h2>Υπηρεσίες</h2>
        <div class="cards">
            <article class="card">
                <img src="pictures/reading-room.svg" alt="Αναγνωστήριο με τραπέζια και ράφια" width="400" height="240">
                <h3>Αναγνωστήριο</h3>
                <p>Ήσυχος χώρος μελέτης με φυσικό φως, πρίζες σε κάθε θέση και δωρεάν Wi-Fi.</p>
            </article>
            <article class="card">
                <img src="pictures/kids-corner.svg" alt="Παιδική γωνιά με μαξιλάρια και βιβλία" width="400" height="240">
                <h3>Παιδική γωνιά</h3>
                <p>Αφήγηση παραμυθιών κάθε Σάββατο και εργαστήρια δημιουργικής γραφής.</p>
            </article>
            <article class="card">
                <img src="pictures/online-loans.svg" alt="Κινητό τηλέφωνο με εφαρμογή κράτησης βιβλίων" width="400" height="240">
                <h3>Online κρατήσεις</h3>
                <p>Βρείτε ένα βιβλίο στον κατάλογο, κρατήστε το και παραλάβετε το μέσα σε 3 ημέρες.</p>
            </article>
        </div>
    </div>
</section>

<section id="visit" class="section">
    <div class="container grid-2 visit">
        <div>
            <h2>Επισκεφθείτε μας</h2>
            <p><strong>Διεύθυνση:</strong> Πλατεία Κλαυθμώνος 1, 105 59 Αθήνα</p>
            <p><strong>Μετρό:</strong> Πανεπιστήμιο (γραμμή 2), 4 λεπτά με τα πόδια</p>
            <table class="hours">
                <caption>Ωράριο λειτουργίας</caption>
                <tr><th scope="row">Δευτέρα – Παρασκευή</th><td>08:30 – 20:00</td></tr>
                <tr><th scope="row">Σάββατο</th><td>09:00 – 14:00</td></tr>
                <tr><th scope="row">Κυριακή</th><td>Κλειστά</td></tr>
            </table>
        </div>
        <div id="library-map" class="map" role="region" aria-label="Χάρτης τοποθεσίας βιβλιοθήκης"
             data-lat="<?= e(LIBRARY_LAT) ?>" data-lng="<?= e(LIBRARY_LNG) ?>"
             data-title="Δημοτική Βιβλιοθήκη «Πολυμάθεια»"
             data-address="Πλατεία Κλαυθμώνος 1, Αθήνα">
            <noscript>Ενεργοποιήστε τη JavaScript για να δείτε τον χάρτη.</noscript>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php';
