    <footer class="footer compact-footer">
        <div class="footer-grid compact-footer-grid">
            <div>
                <h5>Nous contacter</h5>
                <p><i class="fas fa-envelope mr-2"></i><?= e($settings['site_email'] ?? 'contact@example.com') ?></p>
                <p><i class="fas fa-phone-alt mr-2"></i><?= e($settings['site_phone'] ?? '+213 000 00 00 00') ?></p>
            </div>

            <div>
                <h5>Suivez-nous</h5>
                <div class="socials">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <div>
                <h5>Liens rapides</h5>
                <ul class="quick-links-horizontal">
                    <li><a href="<?= BASE_URL ?>/index.php">Accueil</a></li>
                    <li><a href="<?= BASE_URL ?>/venues.php">Salles</a></li>
                    <li><a href="<?= BASE_URL ?>/reservation.php">Réserver</a></li>
                    <li><a href="<?= BASE_URL ?>/about.php">À propos</a></li>
                    <li><a href="<?= BASE_URL ?>/testimonial_submit.php">Donner un avis</a></li>
                    <li><a href="<?= BASE_URL ?>/login.php">Admin</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom compact-footer-bottom">
            © 2026 <?= e($settings['site_name'] ?? 'Event Reservation System') ?>. Tous droits réservés.
        </div>
    </footer>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>