<?php
/**
 * Shared page footer.
 *
 * Variables read from the including page:
 *   $loadMap (bool) — also load Leaflet + js/map.js
 *
 * @package Polymatheia
 */
?>
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <div>
            <strong>Δημοτική Βιβλιοθήκη «Πολυμάθεια»</strong><br>
            Πλατεία Κλαυθμώνος 1, 105 59 Αθήνα<br>
            Τηλ. 210 000 0000 · info@polymatheia.gr
        </div>
        <div class="footer-hours">
            Δευ–Παρ 08:30–20:00<br>Σάββατο 09:00–14:00
        </div>
        <div class="footer-copy">&copy; <?= date('Y') ?> Πολυμάθεια · CN5006 Coursework</div>
    </div>
</footer>
<?php if (!empty($loadMap)): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="js/map.js"></script>
<?php endif; ?>
</body>
</html>
