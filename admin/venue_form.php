<?php
require_once __DIR__ . '/../includes/admin_header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$venue = [
    'name' => '',
    'address' => '',
    'description' => '',
    'capacity' => 0,
    'base_price' => 0,
    'is_active' => 1
];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM venues WHERE id = ?');
    $stmt->execute([$id]);
    $venue = $stmt->fetch() ?: $venue;
}

if ($id > 0 && isset($_GET['delete_image'])) {
    $imageId = (int)$_GET['delete_image'];
    $stmt = $pdo->prepare('SELECT * FROM venue_images WHERE id = ? AND venue_id = ?');
    $stmt->execute([$imageId, $id]);
    $imageRow = $stmt->fetch();

    if ($imageRow) {
        $absolutePath = __DIR__ . '/../' . $imageRow['image_path'];
        if (is_file($absolutePath)) {
            unlink($absolutePath);
        }
        $stmtDelete = $pdo->prepare('DELETE FROM venue_images WHERE id = ?');
        $stmtDelete->execute([$imageId]);
    }

    redirect(BASE_URL . '/admin/venue_form.php?id=' . $id);
}

if ($id > 0 && isset($_POST['replace_image'], $_POST['image_id'])) {
    $imageId = (int)$_POST['image_id'];

    $stmt = $pdo->prepare('SELECT * FROM venue_images WHERE id = ? AND venue_id = ?');
    $stmt->execute([$imageId, $id]);
    $imageRow = $stmt->fetch();

    if ($imageRow && !empty($_FILES['new_image']['tmp_name'])) {
        $extension = strtolower(pathinfo($_FILES['new_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $allowed, true)) {
            $uploadDir = __DIR__ . '/../uploads/venues';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $newName = 'venue_' . $id . '_replace_' . time() . '_' . $imageId . '.' . $extension;
            $destination = $uploadDir . '/' . $newName;

            if (move_uploaded_file($_FILES['new_image']['tmp_name'], $destination)) {
                $oldAbsolutePath = __DIR__ . '/../' . $imageRow['image_path'];
                if (is_file($oldAbsolutePath)) {
                    unlink($oldAbsolutePath);
                }

                $relativePath = 'uploads/venues/' . $newName;
                $stmtUpdate = $pdo->prepare('UPDATE venue_images SET image_path = ? WHERE id = ?');
                $stmtUpdate->execute([$relativePath, $imageId]);
            }
        }
    }

    redirect(BASE_URL . '/admin/venue_form.php?id=' . $id);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['replace_image'])) {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 0);
    $basePrice = (float)($_POST['base_price'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE venues SET name=?, address=?, description=?, capacity=?, base_price=?, is_active=? WHERE id=?');
        $stmt->execute([$name, $address, $description, $capacity, $basePrice, $isActive, $id]);
        $venueId = $id;
    } else {
        $stmt = $pdo->prepare('INSERT INTO venues (name, address, description, capacity, base_price, is_active) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $address, $description, $capacity, $basePrice, $isActive]);
        $venueId = (int)$pdo->lastInsertId();
        $id = $venueId;
    }

    $uploadDir = __DIR__ . '/../uploads/venues';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (!empty($_FILES['gallery']['name'][0])) {
        $stmtInsertImage = $pdo->prepare('INSERT INTO venue_images (venue_id, image_path) VALUES (?, ?)');

        foreach ($_FILES['gallery']['tmp_name'] as $index => $tmpName) {
            if (!is_uploaded_file($tmpName)) {
                continue;
            }

            $originalName = $_FILES['gallery']['name'][$index];
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($extension, $allowed, true)) {
                continue;
            }

            $newName = 'venue_' . $venueId . '_' . time() . '_' . $index . '.' . $extension;
            $destination = $uploadDir . '/' . $newName;

            if (move_uploaded_file($tmpName, $destination)) {
                $relativePath = 'uploads/venues/' . $newName;
                $stmtInsertImage->execute([$venueId, $relativePath]);
            }
        }
    }

    redirect(BASE_URL . '/admin/venue_form.php?id=' . $venueId);
}

$images = [];
if ($id > 0) {
    $stmtImages = $pdo->prepare('SELECT * FROM venue_images WHERE venue_id = ? ORDER BY id DESC');
    $stmtImages->execute([$id]);
    $images = $stmtImages->fetchAll();
}
?>

<div class="section-title fade-in-up"><?= $id > 0 ? 'Modifier la salle' : 'Ajouter une salle' ?></div>

<form method="POST" enctype="multipart/form-data" class="card fade-in-up">
    <div class="card-body p-4">
        <div class="form-group"><label>Nom</label><input type="text" name="name" class="form-control" value="<?= e($venue['name']) ?>" required></div>
        <div class="form-group"><label>Adresse</label><input type="text" name="address" class="form-control" value="<?= e($venue['address']) ?>" required></div>
        <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="4" required><?= e($venue['description']) ?></textarea></div>
        <div class="form-group"><label>Capacité</label><input type="number" name="capacity" class="form-control" value="<?= (int)$venue['capacity'] ?>" required></div>
        <div class="form-group"><label>Prix de base</label><input type="number" step="0.01" name="base_price" class="form-control" value="<?= e((string)$venue['base_price']) ?>" required></div>
        <div class="form-group"><label>Photos de la salle</label><input type="file" name="gallery[]" class="form-control" accept=".jpg,.jpeg,.png,.webp" multiple><small class="text-muted">Tu peux sélectionner plusieurs images.</small></div>
        <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_active" id="is_active" <?= (int)$venue['is_active'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="is_active">Active</label></div>
        <button class="btn btn-primary">Enregistrer</button>
        <a href="<?= BASE_URL ?>/admin/venues.php" class="btn btn-secondary">Retour</a>
    </div>
</form>

<?php if (!empty($images)): ?>
    <div class="card mt-4 fade-in-up">
        <div class="card-body p-4">
            <div class="sub-title">Galerie actuelle</div>
            <div class="admin-gallery">
                <?php foreach ($images as $image): ?>
                    <div class="admin-gallery-card">
                        <img src="<?= BASE_URL ?>/<?= e($image['image_path']) ?>" alt="Photo salle" data-lightbox-image="<?= BASE_URL ?>/<?= e($image['image_path']) ?>">
                        <div class="admin-gallery-card-body">
                            <div class="mini-meta mb-2">Image #<?= (int)$image['id'] ?></div>
                            <div class="admin-gallery-actions">
                                <a href="<?= BASE_URL ?>/admin/venue_form.php?id=<?= $id ?>&delete_image=<?= (int)$image['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette photo ?')">Supprimer</a>
                            </div>
                            <form method="POST" enctype="multipart/form-data" class="image-replace-form">
                                <input type="hidden" name="replace_image" value="1">
                                <input type="hidden" name="image_id" value="<?= (int)$image['id'] ?>">
                                <input type="file" name="new_image" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
                                <button type="submit" class="btn btn-sm btn-warning">Remplacer cette photo</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>