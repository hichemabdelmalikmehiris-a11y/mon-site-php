<?php
require_once __DIR__ . '/includes/visitor_header.php';

$venues = $pdo->query("SELECT * FROM venues WHERE is_active = 1 ORDER BY name ASC")->fetchAll();
$eventTypes = $pdo->query("SELECT * FROM event_types ORDER BY name ASC")->fetchAll();
$packs = $pdo->query("SELECT * FROM packs ORDER BY id ASC")->fetchAll();
$services = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY category, name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = trim($_POST['customer_name'] ?? '');
    $customerEmail = trim($_POST['customer_email'] ?? '');
    $customerPhone = trim($_POST['customer_phone'] ?? '');
    $eventDate = $_POST['event_date'] ?? '';
    $venueId = (int)($_POST['venue_id'] ?? 0);
    $eventTypeId = (int)($_POST['event_type_id'] ?? 0);
    $packId = (int)($_POST['pack_id'] ?? 0);
    $guestsCount = (int)($_POST['guests_count'] ?? 1);
    $specialRequest = trim($_POST['special_request'] ?? '');
    $selectedServices = $_POST['services'] ?? [];

    if ($customerName === '' || $customerEmail === '' || $customerPhone === '' || $eventDate === '' || $venueId <= 0 || $eventTypeId <= 0 || $packId <= 0) {
        set_flash('danger', 'Veuillez remplir tous les champs obligatoires.');
        redirect(BASE_URL . '/reservation.php');
    }

    $stmtExistingConfirmed = $pdo->prepare("SELECT id FROM reservations WHERE venue_id = ? AND event_date = ? AND status = 'confirmed' LIMIT 1");
    $stmtExistingConfirmed->execute([$venueId, $eventDate]);
    if ($stmtExistingConfirmed->fetch()) {
        set_flash('danger', 'Cette salle est déjà réservée à cette date.');
        redirect(BASE_URL . '/reservation.php');
    }

    $stmtVenue = $pdo->prepare('SELECT * FROM venues WHERE id = ? AND is_active = 1');
    $stmtVenue->execute([$venueId]);
    $venue = $stmtVenue->fetch();

    $stmtPack = $pdo->prepare('SELECT * FROM packs WHERE id = ?');
    $stmtPack->execute([$packId]);
    $pack = $stmtPack->fetch();

    if (!$venue || !$pack) {
        set_flash('danger', 'Salle ou pack invalide.');
        redirect(BASE_URL . '/reservation.php');
    }

    $venuePrice = (float)$venue['base_price'] * (float)$pack['multiplier'];
    $servicesTotal = 0;
    $serviceRows = [];

    if (!empty($selectedServices)) {
        $ids = array_map('intval', $selectedServices);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmtServices = $pdo->prepare("SELECT * FROM services WHERE id IN ($placeholders) AND is_active = 1");
        $stmtServices->execute($ids);
        $serviceRows = $stmtServices->fetchAll();

        foreach ($serviceRows as $service) {
            $price = $pack['name'] === 'VIP' ? (float)$service['vip_price'] : (float)$service['classic_price'];
            $servicesTotal += $price;
        }
    }

    $totalPrice = $venuePrice + $servicesTotal;
    $referenceCode = generate_reference();

    $stmt = $pdo->prepare('INSERT INTO reservations (reference_code, customer_name, customer_email, customer_phone, event_date, venue_id, event_type_id, pack_id, guests_count, special_request, venue_price, services_total, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $referenceCode,
        $customerName,
        $customerEmail,
        $customerPhone,
        $eventDate,
        $venueId,
        $eventTypeId,
        $packId,
        $guestsCount,
        $specialRequest,
        $venuePrice,
        $servicesTotal,
        $totalPrice,
        'pending'
    ]);

    $reservationId = (int)$pdo->lastInsertId();

    if (!empty($serviceRows)) {
        $stmtInsertService = $pdo->prepare('INSERT INTO reservation_services (reservation_id, service_id, unit_price) VALUES (?, ?, ?)');
        foreach ($serviceRows as $service) {
            $price = $pack['name'] === 'VIP' ? (float)$service['vip_price'] : (float)$service['classic_price'];
            $stmtInsertService->execute([$reservationId, (int)$service['id'], $price]);
        }
    }

    if (!empty($_FILES['event_image']['tmp_name'])) {
        $uploadDir = __DIR__ . '/uploads/events';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES['event_image']['name'], PATHINFO_EXTENSION));
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $newName = 'event_' . $reservationId . '_' . time() . '.' . $extension;
            $destination = $uploadDir . '/' . $newName;
            if (move_uploaded_file($_FILES['event_image']['tmp_name'], $destination)) {
                $stmtImg = $pdo->prepare('INSERT INTO event_images (reservation_event_id, image_path) VALUES (?, ?)');
                $stmtImg->execute([$reservationId, 'uploads/events/' . $newName]);
            }
        }
    }

    redirect(BASE_URL . '/my_reservation_success.php?ref=' . urlencode($referenceCode));
}

$flash = get_flash();
$selectedVenueId = isset($_GET['venue_id']) ? (int)$_GET['venue_id'] : 0;
?>

<section class="page-section">
    <div class="card fade-in-up">
        <div class="card-body p-4">
            <div class="section-title">Réserver votre événement</div>

            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Nom complet</label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Email</label>
                        <input type="email" name="customer_email" class="form-control" required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Téléphone</label>
                        <input type="text" name="customer_phone" class="form-control" required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Date de l’événement</label>
                        <input type="date" name="event_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Salle</label>
                        <select name="venue_id" id="venue_id" class="form-control" required>
                            <option value="">Choisir</option>
                            <?php foreach ($venues as $venue): ?>
                                <option value="<?= (int)$venue['id'] ?>" data-price="<?= (float)$venue['base_price'] ?>" <?= $selectedVenueId === (int)$venue['id'] ? 'selected' : '' ?>>
                                    <?= e($venue['name']) ?> - <?= number_format((float)$venue['base_price'], 2) ?> DA
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Type d’événement</label>
                        <select name="event_type_id" class="form-control" required>
                            <option value="">Choisir</option>
                            <?php foreach ($eventTypes as $eventType): ?>
                                <option value="<?= (int)$eventType['id'] ?>"><?= e($eventType['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Pack</label>
                        <select name="pack_id" id="pack_id" class="form-control" required>
                            <option value="">Choisir</option>
                            <?php foreach ($packs as $pack): ?>
                                <option value="<?= (int)$pack['id'] ?>" data-name="<?= e($pack['name']) ?>" data-multiplier="<?= (float)$pack['multiplier'] ?>">
                                    <?= e($pack['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Nombre d’invités</label>
                        <input type="number" name="guests_count" class="form-control" min="1" value="1" required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Image de l’événement</label>
                        <input type="file" name="event_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="col-md-12 form-group">
                        <label>Services</label>
                        <div class="row">
                            <?php foreach ($services as $service): ?>
                                <div class="col-md-6 mb-2">
                                    <div class="card p-3 h-100">
                                        <div class="form-check">
                                            <input class="form-check-input service-checkbox" type="checkbox" name="services[]" value="<?= (int)$service['id'] ?>" id="service_<?= (int)$service['id'] ?>" data-classic="<?= (float)$service['classic_price'] ?>" data-vip="<?= (float)$service['vip_price'] ?>">
                                            <label class="form-check-label" for="service_<?= (int)$service['id'] ?>">
                                                <strong><?= e($service['name']) ?></strong> - <?= e($service['category']) ?><br>
                                                <small>Classique: <?= number_format((float)$service['classic_price'], 2) ?> DA | VIP: <?= number_format((float)$service['vip_price'], 2) ?> DA</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="col-md-12 form-group">
                        <label>Demandes spéciales</label>
                        <textarea name="special_request" class="form-control" rows="4"></textarea>
                    </div>
                </div>

                <div class="alert alert-info">
                    <p class="mb-1"><strong>Prix salle:</strong> <span id="venue_price_display">0.00</span> DA</p>
                    <p class="mb-1"><strong>Prix services:</strong> <span id="services_price_display">0.00</span> DA</p>
                    <p class="mb-0"><strong>Total:</strong> <span id="total_price_display">0.00</span> DA</p>
                </div>

                <button type="submit" class="btn btn-primary">Confirmer la réservation</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/visitor_footer.php'; ?>