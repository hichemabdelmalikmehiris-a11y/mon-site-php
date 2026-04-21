<?php
require_once __DIR__ . '/../includes/admin_header.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM services WHERE id = ?');
    $stmt->execute([$id]);
    redirect(BASE_URL . '/admin/services.php');
}

$services = $pdo->query('SELECT * FROM services ORDER BY id DESC')->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3 fade-in-up">
    <div class="section-title mb-0">Services</div>
    <a href="<?= BASE_URL ?>/admin/service_form.php" class="btn btn-primary">Ajouter un service</a>
</div>

<div class="card fade-in-up">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix Classique</th>
                        <th>Prix VIP</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                        <tr>
                            <td><?= (int)$service['id'] ?></td>
                            <td><?= e($service['name']) ?></td>
                            <td><?= e($service['category']) ?></td>
                            <td><?= number_format((float)$service['classic_price'], 2) ?> DA</td>
                            <td><?= number_format((float)$service['vip_price'], 2) ?> DA</td>
                            <td><?= (int)$service['is_active'] === 1 ? 'Active' : 'Inactive' ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/admin/service_form.php?id=<?= (int)$service['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                                <a href="<?= BASE_URL ?>/admin/services.php?delete=<?= (int)$service['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce service ?')">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>