<?php
require_once __DIR__ . '/../includes/admin_header.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = ['full_name' => '', 'username' => '', 'role' => 'admin'];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch() ?: $user;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($id > 0) {
        if ($password !== '') {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET full_name=?, username=?, password_hash=? WHERE id=?');
            $stmt->execute([$fullName, $username, $passwordHash, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE users SET full_name=?, username=? WHERE id=?');
            $stmt->execute([$fullName, $username, $id]);
        }
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, username, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$fullName, $username, $passwordHash, 'admin']);
    }

    redirect(BASE_URL . '/admin/users.php');
}
?>

<div class="section-title fade-in-up"><?= $id > 0 ? 'Modifier utilisateur' : 'Ajouter utilisateur' ?></div>

<form method="POST" class="card fade-in-up">
    <div class="card-body p-4">
        <div class="form-group"><label>Nom complet</label><input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required></div>
        <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" value="<?= e($user['username']) ?>" required></div>
        <div class="form-group"><label>Mot de passe <?= $id > 0 ? '(laisser vide pour ne pas changer)' : '' ?></label><input type="password" name="password" class="form-control" <?= $id === 0 ? 'required' : '' ?>></div>
        <button class="btn btn-primary">Enregistrer</button>
        <a href="<?= BASE_URL ?>/admin/users.php" class="btn btn-secondary">Retour</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>