<?php
require_once __DIR__ . '/../includes/admin_header.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmtImages = $pdo->prepare('SELECT image_path FROM venue_images WHERE venue_id = ?');
    $stmtImages->execute([$id]);
    $allImages = $stmtImages->fetchAll();

    foreach ($allImages as $img) {
        $absolute = __DIR__ . '/../' . $img['image_path'];
        if (is_file($absolute)) {
            unlink($absolute);
        }
    }

    $stmt = $pdo->prepare('DELETE FROM venues WHERE id = ?');
    $stmt->execute([$id]);
    redirect(BASE_URL . '/admin/venues.php');
}

$venues = $pdo->query(" 
    SELECT 
        v.*,
        (
            SELECT vi.image_path
            FROM venue_images vi
            WHERE vi.venue_id = v.id
            ORDER BY vi.id ASC
            LIMIT 1
        ) AS cover_image,
        (
            SELECT COUNT(*)
            FROM venue_images vi2
            WHERE vi2.venue_id = v.id
        ) AS image_count
    FROM venues v
    ORDER BY v.id DESC
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3 fade-in-up">
    <div class="section-title mb-0">Salles</div>
    <a href="<?= BASE_URL ?>/admin/venue_form.php" class="btn btn-primary">Ajouter une salle</a>
</div>

<div class="card fade-in-up">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Nom</th>
                        <th>Adresse</th>
                        <th>Capacité</th>
                        <th>Prix</th>
                        <th>Images</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($venues as $venue): ?>
                        <tr>
                            <td><?= (int)$venue['id'] ?></td>
                            <td style="width:140px;">
                                <?php if (!empty($venue['cover_image'])): ?>
                                    <img src="<?= BASE_URL ?>/<?= e($venue['cover_image']) ?>" alt="<?= e($venue['name']) ?>" style="width:120px;height:80px;object-fit:cover;border-radius:12px;">
                                <?php else: ?>
                                    <img src="<?= BASE_URL ?>/assets/images/event1.jpg" alt="Sans image" style="width:120px;height:80px;object-fit:cover;border-radius:12px;">
                                <?php endif; ?>
                            </td>
                            <td><?= e($venue['name']) ?></td>
                            <td><?= e($venue['address']) ?></td>
                            <td><?= (int)$venue['capacity'] ?></td>
                            <td><?= number_format((float)$venue['base_price'], 2) ?> DA</td>
                            <td><?= (int)$venue['image_count'] ?></td>
                            <td><?= (int)$venue['is_active'] === 1 ? 'Active' : 'Inactive' ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/admin/venue_form.php?id=<?= (int)$venue['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                                <a href="<?= BASE_URL ?>/admin/venues.php?delete=<?= (int)$venue['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette salle ?')">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>