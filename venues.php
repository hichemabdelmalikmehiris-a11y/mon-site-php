<?php
require_once __DIR__ . '/includes/visitor_header.php';

$venues = $pdo->query("
    SELECT 
        v.*
    FROM venues v
    WHERE v.is_active = 1
    ORDER BY v.name ASC
")->fetchAll();
?>

<section class="page-section">
    <div class="section-title">Nos salles</div>

    <div class="events-grid">
        <?php foreach ($venues as $venue): ?>
            <?php
            $stmtImages = $pdo->prepare("SELECT image_path FROM venue_images WHERE venue_id = ? ORDER BY id ASC");
            $stmtImages->execute([(int)$venue['id']]);
            $images = $stmtImages->fetchAll();
            ?>

            <div class="event-card fade-in-up venue-slider-card">
                <div class="venue-slider-wrapper">
                    <?php if (!empty($images)): ?>
                        <div id="venueCarousel<?= (int)$venue['id'] ?>" class="carousel slide" data-ride="carousel" data-interval="3000">
                            <div class="carousel-inner">
                                <?php foreach ($images as $index => $image): ?>
                                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                        <img
                                            src="<?= BASE_URL ?>/<?= e($image['image_path']) ?>"
                                            alt="<?= e($venue['name']) ?>"
                                            class="venue-cover"
                                        >
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php if (count($images) > 1): ?>
                                <a class="carousel-control-prev" href="#venueCarousel<?= (int)$venue['id'] ?>" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Précédent</span>
                                </a>
                                <a class="carousel-control-next" href="#venueCarousel<?= (int)$venue['id'] ?>" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Suivant</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <img
                            src="<?= BASE_URL ?>/assets/images/event1.jpg"
                            alt="Sans image"
                            class="venue-cover"
                        >
                    <?php endif; ?>
                </div>

                <div class="event-card-body">
                    <h5><?= e($venue['name']) ?></h5>

                    <div class="event-meta">
                        <div><i class="fas fa-map-marker-alt"></i> <?= e($venue['address']) ?></div>
                        <div><i class="fas fa-users"></i> <?= (int)$venue['capacity'] ?> personnes</div>
                    </div>

                    <div class="event-desc">
                        <?= e($venue['description']) ?>
                    </div>

                    <a href="<?= BASE_URL ?>/venue_details.php?id=<?= (int)$venue['id'] ?>" class="details-btn d-block text-center">
                        Détails
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/visitor_footer.php'; ?>