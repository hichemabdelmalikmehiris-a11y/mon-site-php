<?php
require_once __DIR__ . '/includes/visitor_header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM venues WHERE id = ? AND is_active = 1');
$stmt->execute([$id]);
$venue = $stmt->fetch();

if (!$venue) {
    set_flash('danger', 'Salle introuvable.');
    redirect(BASE_URL . '/venues.php');
}

$stmtImages = $pdo->prepare('SELECT * FROM venue_images WHERE venue_id = ? ORDER BY id DESC');
$stmtImages->execute([$id]);
$images = $stmtImages->fetchAll();
?>

<section class="page-section">
    <div class="card fade-in-up">
        <div class="card-body p-4">
            <div class="mini-meta mb-2">Salle disponible</div>
            <div class="section-title mb-2"><?= e($venue['name']) ?></div>
            <p><?= nl2br(e($venue['description'])) ?></p>
            <p><strong>Adresse :</strong> <?= e($venue['address']) ?></p>
            <p><strong>Capacité :</strong> <?= (int)$venue['capacity'] ?> personnes</p>
            <p><strong>Prix de base :</strong> <?= number_format((float)$venue['base_price'], 2) ?> DA</p>
            <a href="<?= BASE_URL ?>/reservation.php?venue_id=<?= (int)$venue['id'] ?>" class="btn btn-primary">Réserver cette salle</a>
        </div>
    </div>

    <?php if (!empty($images)): ?>
        <div class="sub-title mt-4">Galerie de la salle</div>
        <div class="gallery-scroll-wrap fade-in-up">
            <button type="button" class="gallery-nav prev" data-gallery-target="venueGalleryRow_<?= (int)$venue['id'] ?>">&#10094;</button>

            <div class="gallery-scroll" id="venueGalleryRow_<?= (int)$venue['id'] ?>">
                <?php foreach ($images as $index => $image): ?>
                    <div class="gallery-scroll-item">
                        <img
                            src="<?= BASE_URL ?>/<?= e($image['image_path']) ?>"
                            alt="Photo de salle"
                            data-lightbox-image="<?= BASE_URL ?>/<?= e($image['image_path']) ?>"
                        >
                        <div class="gallery-scroll-caption">Photo <?= $index + 1 ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" class="gallery-nav next" data-gallery-target="venueGalleryRow_<?= (int)$venue['id'] ?>">&#10095;</button>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/visitor_footer.php'; ?>