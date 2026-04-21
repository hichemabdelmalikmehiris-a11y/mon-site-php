<?php
require_once __DIR__ . '/../includes/admin_header.php';

$date = trim($_GET['date'] ?? '');
$status = trim($_GET['status'] ?? '');

$sql = "
    SELECT r.*, v.name AS venue_name, et.name AS event_type_name, p.name AS pack_name
    FROM reservations r
    INNER JOIN venues v ON v.id = r.venue_id
    INNER JOIN event_types et ON et.id = r.event_type_id
    INNER JOIN packs p ON p.id = r.pack_id
    WHERE 1=1
";
$params = [];

if ($date !== '') {
    $sql .= " AND r.event_date = ?";
    $params[] = $date;
}

if ($status !== '') {
    $sql .= " AND r.status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY r.event_date DESC, r.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3 fade-in-up no-print">
    <div class="section-title mb-0">Rapport des réservations</div>
    <button class="btn btn-primary" onclick="window.print()">Imprimer</button>
</div>

<div class="card fade-in-up">
    <div class="card-body p-4">
        <form method="GET" class="row no-print mb-4">
            <div class="col-md-4 form-group">
                <label>Date</label>
                <input type="date" name="date" value="<?= e($date) ?>" class="form-control">
            </div>
            <div class="col-md-4 form-group">
                <label>Statut</label>
                <select name="status" class="form-control">
                    <option value="">Tous</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>En attente</option>
                    <option value="confirmed" <?= $status === 'confirmed' ? 'selected' : '' ?>>Confirmée</option>
                    <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Annulée</option>
                </select>
            </div>
            <div class="col-md-4 form-group d-flex align-items-end">
                <button class="btn btn-primary mr-2">Filtrer</button>
                <a href="<?= BASE_URL ?>/admin/report_reservations.php" class="btn btn-secondary">Réinitialiser</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Salle</th>
                        <th>Type</th>
                        <th>Pack</th>
                        <th>Total</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($rows): ?>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td><?= e($row['reference_code']) ?></td>
                                <td><?= e($row['customer_name']) ?></td>
                                <td><?= e($row['event_date']) ?></td>
                                <td><?= e($row['venue_name']) ?></td>
                                <td><?= e($row['event_type_name']) ?></td>
                                <td><?= e($row['pack_name']) ?></td>
                                <td><?= number_format((float)$row['total_price'], 2) ?> DA</td>
                                <td><?= e($row['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8">Aucune donnée.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>