<?php
require_once __DIR__ . '/../includes/admin_header.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT r.*, v.name AS venue_name, p.name AS pack_name, et.name AS event_type_name FROM reservations r JOIN venues v ON v.id = r.venue_id JOIN packs p ON p.id = r.pack_id JOIN event_types et ON et.id = r.event_type_id WHERE r.id = ?");
$stmt->execute([$id]);
$reservation = $stmt->fetch();

if (!$reservation) {
    redirect(BASE_URL . '/admin/reservations.php');
}

$stmtServices = $pdo->prepare('SELECT rs.*, s.name AS service_name FROM reservation_services rs JOIN services s ON s.id = rs.service_id WHERE rs.reservation_id = ?');
$stmtServices->execute([$id]);
$services = $stmtServices->fetchAll();
?>

<div class="section-title fade-in-up">Détail réservation</div>

<div class="card mb-3 fade-in-up">
    <div class="card-body p-4">
        <p><strong>Référence:</strong> <?= e($reservation['reference_code']) ?></p>
        <p><strong>Client:</strong> <?= e($reservation['customer_name']) ?></p>
        <p><strong>Email:</strong> <?= e($reservation['customer_email']) ?></p>
        <p><strong>Téléphone:</strong> <?= e($reservation['customer_phone']) ?></p>
        <p><strong>Date:</strong> <?= e($reservation['event_date']) ?></p>
        <p><strong>Salle:</strong> <?= e($reservation['venue_name']) ?></p>
        <p><strong>Type:</strong> <?= e($reservation['event_type_name']) ?></p>
        <p><strong>Pack:</strong> <?= e($reservation['pack_name']) ?></p>
        <p><strong>Invités:</strong> <?= (int)$reservation['guests_count'] ?></p>
        <p><strong>Demandes spéciales:</strong> <?= nl2br(e($reservation['special_request'] ?? '')) ?></p>
        <p><strong>Prix salle:</strong> <?= number_format((float)$reservation['venue_price'], 2) ?> DA</p>
        <p><strong>Services:</strong> <?= number_format((float)$reservation['services_total'], 2) ?> DA</p>
        <p><strong>Total:</strong> <?= number_format((float)$reservation['total_price'], 2) ?> DA</p>
        <p><strong>Statut:</strong> <?= e($reservation['status']) ?></p>
    </div>
</div>

<div class="card fade-in-up">
    <div class="card-body p-4">
        <div class="sub-title">Services choisis</div>
        <table class="table table-bordered mb-0">
            <thead><tr><th>Service</th><th>Prix</th></tr></thead>
            <tbody>
                <?php if ($services): ?>
                    <?php foreach ($services as $service): ?>
                        <tr><td><?= e($service['service_name']) ?></td><td><?= number_format((float)$service['unit_price'], 2) ?> DA</td></tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="2">Aucun service sélectionné.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>