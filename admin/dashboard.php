<?php
require_once __DIR__ . '/../includes/admin_header.php';

/* Statistiques globales */
$totalVenues = (int)$pdo->query("SELECT COUNT(*) FROM venues")->fetchColumn();
$totalServices = (int)$pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$totalReservations = (int)$pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
$pendingReservations = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'pending'")->fetchColumn();
$confirmedReservations = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'confirmed'")->fetchColumn();
$cancelledReservations = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'cancelled'")->fetchColumn();

$totalRevenue = (float)$pdo->query("
    SELECT COALESCE(SUM(total_price), 0)
    FROM reservations
    WHERE status = 'confirmed'
")->fetchColumn();

/* Prochain événement confirmé */
$stmtNextEvent = $pdo->prepare("
    SELECT r.event_date, r.customer_name, v.name AS venue_name, et.name AS event_type_name
    FROM reservations r
    INNER JOIN venues v ON v.id = r.venue_id
    INNER JOIN event_types et ON et.id = r.event_type_id
    WHERE r.status = 'confirmed' AND r.event_date >= CURDATE()
    ORDER BY r.event_date ASC
    LIMIT 1
");
$stmtNextEvent->execute();
$nextEvent = $stmtNextEvent->fetch();

/* Dernières réservations */
$stmtLatestReservations = $pdo->prepare("
    SELECT r.reference_code, r.customer_name, r.event_date, r.total_price, r.status,
           v.name AS venue_name, et.name AS event_type_name
    FROM reservations r
    INNER JOIN venues v ON v.id = r.venue_id
    INNER JOIN event_types et ON et.id = r.event_type_id
    ORDER BY r.id DESC
    LIMIT 5
");
$stmtLatestReservations->execute();
$latestReservations = $stmtLatestReservations->fetchAll();

/* Salles les plus demandées */
$stmtTopVenues = $pdo->prepare("
    SELECT v.name, COUNT(r.id) AS total_bookings
    FROM venues v
    LEFT JOIN reservations r ON r.venue_id = v.id
    GROUP BY v.id, v.name
    ORDER BY total_bookings DESC, v.name ASC
    LIMIT 5
");
$stmtTopVenues->execute();
$topVenues = $stmtTopVenues->fetchAll();

/* Répartition par pack */
$stmtPackStats = $pdo->prepare("
    SELECT p.name, COUNT(r.id) AS total_count
    FROM packs p
    LEFT JOIN reservations r ON r.pack_id = p.id
    GROUP BY p.id, p.name
    ORDER BY p.id ASC
");
$stmtPackStats->execute();
$packStats = $stmtPackStats->fetchAll();

/* Répartition par type d’événement */
$stmtEventTypeStats = $pdo->prepare("
    SELECT et.name, COUNT(r.id) AS total_count
    FROM event_types et
    LEFT JOIN reservations r ON r.event_type_id = et.id
    GROUP BY et.id, et.name
    ORDER BY total_count DESC, et.name ASC
    LIMIT 6
");
$stmtEventTypeStats->execute();
$eventTypeStats = $stmtEventTypeStats->fetchAll();
?>

<div class="section-title fade-in-up">Dashboard</div>

<div class="dashboard-grid fade-in-up">
    <div class="dashboard-stat-card stat-blue">
        <div class="stat-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div class="stat-content">
            <span>Salles</span>
            <strong><?= $totalVenues ?></strong>
        </div>
    </div>

    <div class="dashboard-stat-card stat-green">
        <div class="stat-icon"><i class="fas fa-concierge-bell"></i></div>
        <div class="stat-content">
            <span>Services</span>
            <strong><?= $totalServices ?></strong>
        </div>
    </div>

    <div class="dashboard-stat-card stat-indigo">
        <div class="stat-icon"><i class="fas fa-file-invoice"></i></div>
        <div class="stat-content">
            <span>Réservations</span>
            <strong><?= $totalReservations ?></strong>
        </div>
    </div>

    <div class="dashboard-stat-card stat-orange">
        <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
        <div class="stat-content">
            <span>En attente</span>
            <strong><?= $pendingReservations ?></strong>
        </div>
    </div>

    <div class="dashboard-stat-card stat-teal">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-content">
            <span>Confirmées</span>
            <strong><?= $confirmedReservations ?></strong>
        </div>
    </div>

    <div class="dashboard-stat-card stat-red">
        <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
        <div class="stat-content">
            <span>Annulées</span>
            <strong><?= $cancelledReservations ?></strong>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8 mb-4 fade-in-up">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="sub-title mb-0">Résumé financier</div>
                    <span class="dashboard-badge">Mis à jour</span>
                </div>

                <div class="revenue-box">
                    <div class="revenue-label">Chiffre d’affaires confirmé</div>
                    <div class="revenue-value"><?= number_format($totalRevenue, 2) ?> DA</div>
                </div>

                <hr>

                <div class="sub-title mb-3" style="font-size:20px;">Répartition par pack</div>
                <div class="mini-stat-list">
                    <?php foreach ($packStats as $pack): ?>
                        <div class="mini-stat-item">
                            <span><?= e($pack['name']) ?></span>
                            <strong><?= (int)$pack['total_count'] ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4 fade-in-up">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="sub-title mb-3">Prochain événement</div>

                <?php if ($nextEvent): ?>
                    <div class="next-event-box">
                        <div class="next-event-date"><?= e($nextEvent['event_date']) ?></div>
                        <h5 class="mt-2 mb-2"><?= e($nextEvent['event_type_name']) ?></h5>
                        <p class="mb-1"><strong>Client :</strong> <?= e($nextEvent['customer_name']) ?></p>
                        <p class="mb-0"><strong>Salle :</strong> <?= e($nextEvent['venue_name']) ?></p>
                    </div>
                <?php else: ?>
                    <div class="empty-state-box">
                        Aucun événement confirmé à venir.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4 fade-in-up">
        <div class="card">
            <div class="card-body p-4">
                <div class="sub-title mb-3">Dernières réservations</div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Salle</th>
                                <th>Total</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($latestReservations): ?>
                                <?php foreach ($latestReservations as $row): ?>
                                    <tr>
                                        <td><?= e($row['reference_code']) ?></td>
                                        <td><?= e($row['customer_name']) ?></td>
                                        <td><?= e($row['event_date']) ?></td>
                                        <td><?= e($row['event_type_name']) ?></td>
                                        <td><?= e($row['venue_name']) ?></td>
                                        <td><?= number_format((float)$row['total_price'], 2) ?> DA</td>
                                        <td>
                                            <?php if ($row['status'] === 'confirmed'): ?>
                                                <span class="status-pill status-confirmed">Confirmée</span>
                                            <?php elseif ($row['status'] === 'pending'): ?>
                                                <span class="status-pill status-pending">En attente</span>
                                            <?php else: ?>
                                                <span class="status-pill status-cancelled">Annulée</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7">Aucune réservation trouvée.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4 fade-in-up">
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="sub-title mb-3">Salles les plus demandées</div>

                <?php if ($topVenues): ?>
                    <div class="mini-stat-list">
                        <?php foreach ($topVenues as $venue): ?>
                            <div class="mini-stat-item">
                                <span><?= e($venue['name']) ?></span>
                                <strong><?= (int)$venue['total_bookings'] ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state-box">Aucune donnée disponible.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <div class="sub-title mb-3">Types d’événements</div>

                <?php if ($eventTypeStats): ?>
                    <div class="mini-stat-list">
                        <?php foreach ($eventTypeStats as $type): ?>
                            <div class="mini-stat-item">
                                <span><?= e($type['name']) ?></span>
                                <strong><?= (int)$type['total_count'] ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state-box">Aucune donnée disponible.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>