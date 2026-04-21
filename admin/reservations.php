<?php
require_once __DIR__ . '/../includes/admin_header.php';
require_once __DIR__ . '/../includes/mailer.php';

if (isset($_GET['status'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];

    if (in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
        if ($status === 'confirmed') {
            $stmtInfo = $pdo->prepare('SELECT venue_id, event_date FROM reservations WHERE id = ? LIMIT 1');
            $stmtInfo->execute([$id]);
            $reservationInfo = $stmtInfo->fetch();

            if ($reservationInfo) {
                $stmtConflict = $pdo->prepare("
                    SELECT id
                    FROM reservations
                    WHERE venue_id = ? AND event_date = ? AND status = 'confirmed' AND id != ?
                    LIMIT 1
                ");
                $stmtConflict->execute([$reservationInfo['venue_id'], $reservationInfo['event_date'], $id]);
                $existingConfirmed = $stmtConflict->fetch();

                if ($existingConfirmed) {
                    $stmtCancelCurrent = $pdo->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = ?");
                    $stmtCancelCurrent->execute([$id]);

                    $stmtReservation = $pdo->prepare("
                        SELECT r.*, v.name AS venue_name, et.name AS event_type_name, p.name AS pack_name
                        FROM reservations r
                        INNER JOIN venues v ON v.id = r.venue_id
                        INNER JOIN event_types et ON et.id = r.event_type_id
                        INNER JOIN packs p ON p.id = r.pack_id
                        WHERE r.id = ?
                    ");
                    $stmtReservation->execute([$id]);
                    $reservation = $stmtReservation->fetch();

                    if ($reservation && !empty($reservation['customer_email'])) {
                        send_reservation_status_email($reservation, 'annulée');
                    }

                    redirect(BASE_URL . '/admin/reservations.php');
                }

                $stmtConfirm = $pdo->prepare("UPDATE reservations SET status = 'confirmed' WHERE id = ?");
                $stmtConfirm->execute([$id]);

                $stmtReservation = $pdo->prepare("
                    SELECT r.*, v.name AS venue_name, et.name AS event_type_name, p.name AS pack_name
                    FROM reservations r
                    INNER JOIN venues v ON v.id = r.venue_id
                    INNER JOIN event_types et ON et.id = r.event_type_id
                    INNER JOIN packs p ON p.id = r.pack_id
                    WHERE r.id = ?
                ");
                $stmtReservation->execute([$id]);
                $confirmedReservation = $stmtReservation->fetch();

                if ($confirmedReservation && !empty($confirmedReservation['customer_email'])) {
                    send_reservation_status_email($confirmedReservation, 'confirmée');
                }

                $stmtOthers = $pdo->prepare("
                    SELECT r.*, v.name AS venue_name, et.name AS event_type_name, p.name AS pack_name
                    FROM reservations r
                    INNER JOIN venues v ON v.id = r.venue_id
                    INNER JOIN event_types et ON et.id = r.event_type_id
                    INNER JOIN packs p ON p.id = r.pack_id
                    WHERE r.venue_id = ?
                      AND r.event_date = ?
                      AND r.id != ?
                      AND r.status IN ('pending','confirmed')
                ");
                $stmtOthers->execute([$reservationInfo['venue_id'], $reservationInfo['event_date'], $id]);
                $otherReservations = $stmtOthers->fetchAll();

                $stmtCancelOthers = $pdo->prepare("
                    UPDATE reservations
                    SET status = 'cancelled'
                    WHERE venue_id = ?
                      AND event_date = ?
                      AND id != ?
                      AND status IN ('pending','confirmed')
                ");
                $stmtCancelOthers->execute([$reservationInfo['venue_id'], $reservationInfo['event_date'], $id]);

                foreach ($otherReservations as $otherReservation) {
                    if (!empty($otherReservation['customer_email'])) {
                        send_reservation_status_email($otherReservation, 'annulée');
                    }
                }
            }
        } else {
            $stmt = $pdo->prepare('UPDATE reservations SET status = ? WHERE id = ?');
            $stmt->execute([$status, $id]);

            $stmtReservation = $pdo->prepare("
                SELECT r.*, v.name AS venue_name, et.name AS event_type_name, p.name AS pack_name
                FROM reservations r
                INNER JOIN venues v ON v.id = r.venue_id
                INNER JOIN event_types et ON et.id = r.event_type_id
                INNER JOIN packs p ON p.id = r.pack_id
                WHERE r.id = ?
            ");
            $stmtReservation->execute([$id]);
            $reservation = $stmtReservation->fetch();

            if ($reservation && !empty($reservation['customer_email'])) {
                $label = $status === 'cancelled' ? 'annulée' : 'en attente';
                send_reservation_status_email($reservation, $label);
            }
        }

        redirect(BASE_URL . '/admin/reservations.php');
    }
}

$reservations = $pdo->query("
    SELECT r.*, v.name AS venue_name, p.name AS pack_name, et.name AS event_type_name
    FROM reservations r
    JOIN venues v ON v.id = r.venue_id
    JOIN packs p ON p.id = r.pack_id
    JOIN event_types et ON et.id = r.event_type_id
    ORDER BY r.id DESC
")->fetchAll();
?>

<div class="section-title fade-in-up">Réservations</div>

<div class="card fade-in-up">
    <div class="card-body p-4">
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td><?= e($reservation['reference_code']) ?></td>
                            <td><?= e($reservation['customer_name']) ?><br><small><?= e($reservation['customer_email']) ?></small></td>
                            <td><?= e($reservation['event_date']) ?></td>
                            <td><?= e($reservation['venue_name']) ?></td>
                            <td><?= e($reservation['event_type_name']) ?></td>
                            <td><?= e($reservation['pack_name']) ?></td>
                            <td><?= number_format((float)$reservation['total_price'], 2) ?> DA</td>
                            <td><?= e($reservation['status']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/admin/reservation_view.php?id=<?= (int)$reservation['id'] ?>" class="btn btn-sm btn-info">Voir</a>
                                <a href="<?= BASE_URL ?>/admin/reservations.php?id=<?= (int)$reservation['id'] ?>&status=confirmed" class="btn btn-sm btn-success">Confirmer</a>
                                <a href="<?= BASE_URL ?>/admin/reservations.php?id=<?= (int)$reservation['id'] ?>&status=cancelled" class="btn btn-sm btn-danger">Annuler</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>