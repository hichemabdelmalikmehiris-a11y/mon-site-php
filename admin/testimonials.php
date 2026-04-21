<?php
require_once __DIR__ . '/../includes/admin_header.php';

if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $pdo->prepare("UPDATE testimonials SET status = 'approved' WHERE id = ?");
    $stmt->execute([$id]);
    redirect(BASE_URL . '/admin/testimonials.php');
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $stmt = $pdo->prepare("UPDATE testimonials SET status = 'rejected' WHERE id = ?");
    $stmt->execute([$id]);
    redirect(BASE_URL . '/admin/testimonials.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    redirect(BASE_URL . '/admin/testimonials.php');
}

$stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC");
$testimonials = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3 fade-in-up">
    <div class="section-title mb-0">Avis des utilisateurs</div>
</div>

<div class="card fade-in-up">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Note</th>
                        <th>Message</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($testimonials): ?>
                        <?php foreach ($testimonials as $item): ?>
                            <tr>
                                <td><?= (int)$item['id'] ?></td>
                                <td><?= e($item['full_name']) ?></td>
                                <td><?= e($item['email']) ?></td>
                                <td><?= e($item['event_type']) ?></td>
                                <td><?= (int)$item['rating'] ?>/5</td>
                                <td><?= e($item['message']) ?></td>
                                <td><?= e($item['status']) ?></td>
                                <td><?= e($item['created_at']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>/admin/testimonials.php?approve=<?= (int)$item['id'] ?>" class="btn btn-sm btn-success">Approuver</a>
                                    <a href="<?= BASE_URL ?>/admin/testimonials.php?reject=<?= (int)$item['id'] ?>" class="btn btn-sm btn-warning">Rejeter</a>
                                    <a href="<?= BASE_URL ?>/admin/testimonials.php?delete=<?= (int)$item['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet avis ?')">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9">Aucun avis trouvé.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>