<?php
require_once __DIR__ . '/../includes/admin_header.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== (int)$_SESSION['admin_id']) {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
    }
    redirect(BASE_URL . '/admin/users.php');
}

$users = $pdo->query('SELECT * FROM users ORDER BY id DESC')->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3 fade-in-up">
    <div class="section-title mb-0">Utilisateurs</div>
    <a href="<?= BASE_URL ?>/admin/user_form.php" class="btn btn-primary">Ajouter</a>
</div>

<div class="card fade-in-up">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead><tr><th>ID</th><th>Nom</th><th>Username</th><th>Rôle</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= (int)$user['id'] ?></td>
                            <td><?= e($user['full_name']) ?></td>
                            <td><?= e($user['username']) ?></td>
                            <td><?= e($user['role']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/admin/user_form.php?id=<?= (int)$user['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                                <?php if ((int)$user['id'] !== (int)$_SESSION['admin_id']): ?>
                                    <a href="<?= BASE_URL ?>/admin/users.php?delete=<?= (int)$user['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>