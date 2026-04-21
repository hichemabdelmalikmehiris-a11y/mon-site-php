<?php
require_once __DIR__ . '/includes/visitor_header.php';
$ref = $_GET['ref'] ?? '';
$stmt = $pdo->prepare('SELECT r.*, v.name AS venue_name, p.name AS pack_name, et.name AS event_type_name FROM reservations r JOIN venues v ON v.id = r.venue_id JOIN packs p ON p.id = r.pack_id JOIN event_types et ON et.id = r.event_type_id WHERE r.reference_code = ?');
$stmt->execute([$ref]);
$reservation = $stmt->fetch();

if (!$reservation) {
    set_flash('danger', 'Réservation introuvable.');
    redirect(BASE_URL . '/index.php');
}
?>

<section class="page-section">
    <div class="card fade-in-up">
        <div class="card-body p-4">
            <div class="section-title text-success">Réservation enregistrée</div>
            <p><strong>Référence:</strong> <?= e($reservation['reference_code']) ?></p>
            <p><strong>Client:</strong> <?= e($reservation['customer_name']) ?></p>
            <p><strong>Date:</strong> <?= e($reservation['event_date']) ?></p>
            <p><strong>Salle:</strong> <?= e($reservation['venue_name']) ?></p>
            <p><strong>Type d’événement:</strong> <?= e($reservation['event_type_name']) ?></p>
            <p><strong>Pack:</strong> <?= e($reservation['pack_name']) ?></p>
            <p><strong>Total:</strong> <?= number_format((float)$reservation['total_price'], 2) ?> DA</p>
            <p><strong>Statut:</strong> <?= e($reservation['status']) ?></p>
            <a href="<?= BASE_URL ?>/invoice.php?ref=<?= urlencode($reservation['reference_code']) ?>" class="btn btn-outline-primary">Voir / imprimer la facture</a>
            <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary">Retour à l’accueil</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/visitor_footer.php'; ?>