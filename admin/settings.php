<?php
require_once __DIR__ . '/../includes/admin_header.php';

$settings = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch();

if (!$settings) {
    $stmtInsert = $pdo->prepare("
        INSERT INTO settings (site_name, site_email, site_phone, about_content, cover_image, site_theme)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmtInsert->execute([
        'Event Reservation System',
        'contact@example.com',
        '+213 000 00 00 00',
        'Bienvenue sur notre plateforme de gestion et réservation d’événements.',
        null,
        'light'
    ]);
    $settings = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteName = trim($_POST['site_name'] ?? '');
    $siteEmail = trim($_POST['site_email'] ?? '');
    $sitePhone = trim($_POST['site_phone'] ?? '');
    $aboutContent = trim($_POST['about_content'] ?? '');
    $siteTheme = ($_POST['site_theme'] ?? 'light') === 'dark' ? 'dark' : 'light';
    $coverImagePath = $settings['cover_image'];

    if (!empty($_FILES['cover_image']['tmp_name'])) {
        $uploadDir = __DIR__ . '/../uploads/system';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $allowed, true)) {
            $newName = 'hero_cover_' . time() . '.' . $extension;
            $destination = $uploadDir . '/' . $newName;

            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $destination)) {
                if (!empty($settings['cover_image'])) {
                    $oldPath = __DIR__ . '/../' . $settings['cover_image'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $coverImagePath = 'uploads/system/' . $newName;
            }
        }
    }

    $stmtUpdate = $pdo->prepare("
        UPDATE settings
        SET site_name = ?, site_email = ?, site_phone = ?, about_content = ?, cover_image = ?, site_theme = ?
        WHERE id = ?
    ");
    $stmtUpdate->execute([
        $siteName,
        $siteEmail,
        $sitePhone,
        $aboutContent,
        $coverImagePath,
        $siteTheme,
        $settings['id']
    ]);

    redirect(BASE_URL . '/admin/settings.php');
}
?>

<div class="section-title fade-in-up">Paramètres du système</div>

<form method="POST" enctype="multipart/form-data" class="card fade-in-up">
    <div class="card-body p-4">
        <div class="form-group">
            <label>Nom du système</label>
            <input type="text" name="site_name" class="form-control" value="<?= e($settings['site_name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="site_email" class="form-control" value="<?= e($settings['site_email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Contact</label>
            <input type="text" name="site_phone" class="form-control" value="<?= e($settings['site_phone'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Apparence du site</label>
            <select name="site_theme" class="form-control" required>
                <option value="light" <?= ($settings['site_theme'] ?? 'light') === 'light' ? 'selected' : '' ?>>Light mode</option>
                <option value="dark" <?= ($settings['site_theme'] ?? 'light') === 'dark' ? 'selected' : '' ?>>Dark mode</option>
            </select>
        </div>

        <div class="form-group">
            <label>Texte À propos</label>
            <textarea name="about_content" class="form-control" rows="8" required><?= e($settings['about_content'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Photo de fond de l’accueil</label>
            <input type="file" name="cover_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <?php if (!empty($settings['cover_image'])): ?>
            <div class="mb-3">
                <p class="mb-2"><strong>Image actuelle :</strong></p>
                <img
                    src="<?= BASE_URL ?>/<?= e($settings['cover_image']) ?>"
                    alt="Background accueil"
                    style="width:100%;max-width:520px;height:240px;object-fit:cover;border-radius:14px;box-shadow:0 8px 20px rgba(0,0,0,0.12);"
                >
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary">Enregistrer les paramètres</button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>