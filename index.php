<?php
require_once __DIR__ . '/includes/visitor_header.php';

$search = trim($_GET['search'] ?? '');
$place = trim($_GET['place'] ?? '');
$category = trim($_GET['category'] ?? '');
$date = trim($_GET['date'] ?? '');

/* =========================
   EVENEMENTS A VENIR SEULEMENT
========================= */
$sql = "
    SELECT 
        r.id,
        r.reference_code,
        r.event_date,
        r.special_request,
        v.id AS venue_id,
        v.name AS venue_name,
        v.address,
        et.name AS event_type_name,
        (
            SELECT ei.image_path
            FROM event_images ei
            WHERE ei.reservation_event_id = r.id
            ORDER BY ei.id DESC
            LIMIT 1
        ) AS event_image,
        (
            SELECT vi.image_path
            FROM venue_images vi
            WHERE vi.venue_id = v.id
            ORDER BY vi.id ASC
            LIMIT 1
        ) AS venue_image
    FROM reservations r
    INNER JOIN venues v ON v.id = r.venue_id
    INNER JOIN event_types et ON et.id = r.event_type_id
    WHERE r.status = 'confirmed'
      AND r.event_date >= CURDATE()
";

$params = [];

if ($search !== '') {
    $sql .= " AND (v.name LIKE ? OR et.name LIKE ? OR r.special_request LIKE ? OR v.address LIKE ?)";
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($place !== '') {
    $sql .= " AND v.address LIKE ?";
    $params[] = '%' . $place . '%';
}

if ($category !== '') {
    $sql .= " AND et.name = ?";
    $params[] = $category;
}

if ($date !== '') {
    $sql .= " AND r.event_date = ?";
    $params[] = $date;
}

$sql .= " ORDER BY r.event_date ASC LIMIT 40";

$stmtEvents = $pdo->prepare($sql);
$stmtEvents->execute($params);
$events = $stmtEvents->fetchAll();

/* Grouper les événements par paquets de 4 */
$eventGroups = array_chunk($events, 4);

$eventTypes = $pdo->query("SELECT * FROM event_types ORDER BY name ASC")->fetchAll();
$venuesPlaces = $pdo->query("SELECT DISTINCT address FROM venues WHERE is_active = 1 ORDER BY address ASC")->fetchAll();

/* =========================
   TESTIMONIALS
========================= */
$stmtTestimonials = $pdo->prepare("
    SELECT *
    FROM testimonials
    WHERE status = 'approved'
    ORDER BY created_at DESC
    LIMIT 3
");
$stmtTestimonials->execute();
$testimonials = $stmtTestimonials->fetchAll();

/* =========================
   STATS REELLES
========================= */
$avgRating = (float)$pdo->query("
    SELECT COALESCE(AVG(rating), 0)
    FROM testimonials
    WHERE status = 'approved'
")->fetchColumn();

$totalProcessedReservations = (int)$pdo->query("
    SELECT COUNT(*)
    FROM reservations
    WHERE status IN ('confirmed', 'cancelled')
")->fetchColumn();

$totalTestimonials = (int)$pdo->query("
    SELECT COUNT(*)
    FROM testimonials
    WHERE status = 'approved'
")->fetchColumn();

$positiveTestimonials = (int)$pdo->query("
    SELECT COUNT(*)
    FROM testimonials
    WHERE status = 'approved' AND rating >= 4
")->fetchColumn();

$satisfactionPercent = $totalTestimonials > 0
    ? round(($positiveTestimonials / $totalTestimonials) * 100)
    : 0;

$heroImage = !empty($settings['cover_image'])
    ? BASE_URL . '/' . $settings['cover_image']
    : BASE_URL . '/assets/images/hero-event.jpg';
?>

<section class="hero" style="background: linear-gradient(rgba(13, 18, 35, 0.30), rgba(13, 18, 35, 0.30)), url('<?= e($heroImage) ?>') center/cover no-repeat;">
    <div class="hero-left">
        <form method="GET" action="<?= BASE_URL ?>/index.php">
            <div class="search-box">
                <input type="text" name="search" value="<?= e($search) ?>" placeholder="Rechercher des événements, salles, dates...">
                <button type="submit" style="border:none;background:transparent;padding:0;margin:0;">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            <div class="filter-row">
                <select name="category">
                    <option value="">Catégorie</option>
                    <?php foreach ($eventTypes as $type): ?>
                        <option value="<?= e($type['name']) ?>" <?= $category === $type['name'] ? 'selected' : '' ?>>
                            <?= e($type['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="place">
                    <option value="">Lieu</option>
                    <?php foreach ($venuesPlaces as $p): ?>
                        <option value="<?= e($p['address']) ?>" <?= $place === $p['address'] ? 'selected' : '' ?>>
                            <?= e($p['address']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="date" name="date" value="<?= e($date) ?>" class="form-control" style="min-width:150px;height:44px;">

                <button type="submit">Rechercher</button>
            </div>
        </form>
    </div>

    <div class="hero-card">
        <h2>Réservez votre<br>événement en un<br>clic !</h2>
        <a href="<?= BASE_URL ?>/reservation.php" class="cta-btn">Réserver maintenant</a>
    </div>
</section>

<section class="page-section">
    <div class="section-title">Bienvenue</div>
    <hr>
    <div class="sub-title">Événements à venir</div>

    <?php if ($events): ?>
        <div class="events-horizontal-slider fade-in-up" id="eventsSlider">
            <div class="events-track" id="eventsTrack">

                <?php foreach ($events as $event): ?>
                    <?php
                    $eventCover = !empty($event['event_image'])
                        ? $event['event_image']
                        : (!empty($event['venue_image']) ? $event['venue_image'] : null);
                    ?>

                    <div class="event-slide">
                        <div class="event-card">
                            <img
                                src="<?= $eventCover ? BASE_URL . '/' . e($eventCover) : BASE_URL . '/assets/images/event1.jpg' ?>"
                                alt="<?= e($event['event_type_name']) ?>"
                            >

                            <div class="event-card-body">
                                <h5><?= e($event['event_type_name']) ?></h5>

                                <div class="event-meta">
                                    <div><i class="far fa-calendar-alt"></i> <?= e($event['event_date']) ?></div>
                                    <div><i class="fas fa-map-marker-alt"></i> <?= e($event['venue_name']) ?></div>
                                </div>

                                <div class="event-desc">
                                    <?= e(mb_strimwidth((string)($event['special_request'] ?? ''), 0, 60, '...')) ?>
                                </div>

                                <a href="<?= BASE_URL ?>/venue_details.php?id=<?= (int)$event['venue_id'] ?>" class="details-btn d-block text-center">
                                    Détails
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    <?php else: ?>
        <div class="card p-4 fade-in-up">
            Aucun événement à venir pour cette recherche.
        </div>
    <?php endif; ?>
    <div class="d-flex justify-content-between align-items-center mt-5 mb-3 flex-wrap">
        <div class="sub-title mb-0">Ce que disent nos utilisateurs</div>
        <a href="<?= BASE_URL ?>/testimonial_submit.php" class="btn btn-outline-primary mt-2 mt-md-0">Laisser un avis</a>
    </div>

    <div class="testimonials-grid testimonials-grid-lg">
        <?php if ($testimonials): ?>
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="testimonial-card fade-in-up">
                    <img src="<?= BASE_URL ?>/assets/images/user1.jpg" alt="Utilisateur">
                    <div>
                        <div class="stars">
                            <?= str_repeat('★', (int)$testimonial['rating']) . str_repeat('☆', 5 - (int)$testimonial['rating']) ?>
                        </div>
                        <h6><?= e($testimonial['full_name']) ?></h6>
                        <small><?= e($testimonial['event_type']) ?></small>
                        <p><?= e($testimonial['message']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card p-4" style="grid-column:1/-1;">
                Aucun avis publié pour le moment. Soyez le premier à partager votre expérience.
            </div>
        <?php endif; ?>
    </div>

    <div class="opinions-stats fade-in-up">
        <div class="opinion-stat-card">
            <strong><?= number_format($avgRating, 1) ?>/5</strong>
            <span>Satisfaction moyenne</span>
        </div>
        <div class="opinion-stat-card">
            <strong>+<?= $totalProcessedReservations ?></strong>
            <span>Réservations traitées</span>
        </div>
        <div class="opinion-stat-card">
            <strong><?= $satisfactionPercent ?>%</strong>
            <span>Clients satisfaits</span>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/visitor_footer.php'; ?>