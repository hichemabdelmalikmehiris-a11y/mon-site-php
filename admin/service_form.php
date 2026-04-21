<?php
require_once __DIR__ . '/../includes/admin_header.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$service = ['name' => '', 'category' => '', 'description' => '', 'classic_price' => 0, 'vip_price' => 0, 'is_active' => 1];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM services WHERE id = ?');
    $stmt->execute([$id]);
    $service = $stmt->fetch() ?: $service;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $classicPrice = (float)($_POST['classic_price'] ?? 0);
    $vipPrice = (float)($_POST['vip_price'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE services SET name=?, category=?, description=?, classic_price=?, vip_price=?, is_active=? WHERE id=?');
        $stmt->execute([$name, $category, $description, $classicPrice, $vipPrice, $isActive, $id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO services (name, category, description, classic_price, vip_price, is_active) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $category, $description, $classicPrice, $vipPrice, $isActive]);
    }

    redirect(BASE_URL . '/admin/services.php');
}
?>

<div class="section-title fade-in-up"><?= $id > 0 ? 'Modifier le service' : 'Ajouter un service' ?></div>

<form method="POST" class="card fade-in-up">
    <div class="card-body p-4">
        <div class="form-group"><label>Nom</label><input type="text" name="name" class="form-control" value="<?= e($service['name']) ?>" required></div>
        <div class="form-group"><label>Catégorie</label><input type="text" name="category" class="form-control" value="<?= e($service['category']) ?>" required></div>
        <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="4"><?= e($service['description']) ?></textarea></div>
        <div class="form-group"><label>Prix Classique</label><input type="number" step="0.01" name="classic_price" class="form-control" value="<?= e((string)$service['classic_price']) ?>" required></div>
        <div class="form-group"><label>Prix VIP</label><input type="number" step="0.01" name="vip_price" class="form-control" value="<?= e((string)$service['vip_price']) ?>" required></div>
        <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_active" id="service_active" <?= (int)$service['is_active'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="service_active">Actif</label></div>
        <button class="btn btn-primary">Enregistrer</button>
        <a href="<?= BASE_URL ?>/admin/services.php" class="btn btn-secondary">Retour</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>