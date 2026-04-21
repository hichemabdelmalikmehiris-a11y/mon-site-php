<?php
require_once __DIR__ . '/includes/visitor_header.php';
$ref = $_GET['ref'] ?? '';

$stmt = $pdo->prepare('SELECT r.*, v.name AS venue_name, v.address AS venue_address, p.name AS pack_name, et.name AS event_type_name FROM reservations r JOIN venues v ON v.id = r.venue_id JOIN packs p ON p.id = r.pack_id JOIN event_types et ON et.id = r.event_type_id WHERE r.reference_code = ?');
$stmt->execute([$ref]);
$reservation = $stmt->fetch();

if (!$reservation) {
    set_flash('danger', 'Facture introuvable.');
    redirect(BASE_URL . '/index.php');
}

$stmtServices = $pdo->prepare('SELECT rs.unit_price, s.name AS service_name FROM reservation_services rs JOIN services s ON s.id = rs.service_id WHERE rs.reservation_id = ?');
$stmtServices->execute([$reservation['id']]);
$services = $stmtServices->fetchAll();
?>

<section class="page-section">
    <div class="invoice-box fade-in-up">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <div class="section-title mb-2">Facture client</div>
                <p class="mb-1"><strong>Référence :</strong> <?= e($reservation['reference_code']) ?></p>
                <p class="mb-1"><strong>Date événement :</strong> <?= e($reservation['event_date']) ?></p>
                <p class="mb-0"><strong>Statut :</strong> <?= e($reservation['status']) ?></p>
            </div>
            <div class="text-right">
                <button onclick="window.print()" class="btn btn-primary no-print">Imprimer</button>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-md-6">
                <h5>Client</h5>
                <p class="mb-1"><?= e($reservation['customer_name']) ?></p>
                <p class="mb-1"><?= e($reservation['customer_email']) ?></p>
                <p class="mb-0"><?= e($reservation['customer_phone']) ?></p>
            </div>
            <div class="col-md-6">
                <h5>Événement</h5>
                <p class="mb-1"><strong>Type :</strong> <?= e($reservation['event_type_name']) ?></p>
                <p class="mb-1"><strong>Pack :</strong> <?= e($reservation['pack_name']) ?></p>
                <p class="mb-1"><strong>Salle :</strong> <?= e($reservation['venue_name']) ?></p>
                <p class="mb-0"><strong>Adresse :</strong> <?= e($reservation['venue_address']) ?></p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th class="text-right">Montant</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Réservation de la salle</td>
                    <td class="text-right"><?= number_format((float)$reservation['venue_price'], 2) ?> DA</td>
                </tr>
                <?php foreach ($services as $service): ?>
                    <tr>
                        <td><?= e($service['service_name']) ?></td>
                        <td class="text-right"><?= number_format((float)$service['unit_price'], 2) ?> DA</td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <th>Total</th>
                    <th class="text-right"><?= number_format((float)$reservation['total_price'], 2) ?> DA</th>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/includes/visitor_footer.php'; ?>