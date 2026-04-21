<?php
require_once __DIR__ . '/includes/visitor_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $eventType = trim($_POST['event_type'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $message = trim($_POST['message'] ?? '');

    if ($fullName === '' || $email === '' || $eventType === '' || $message === '') {
        set_flash('danger', 'Veuillez remplir tous les champs.');
        redirect(BASE_URL . '/testimonial_submit.php');
    }

    if ($rating < 1 || $rating > 5) {
        $rating = 5;
    }

    $stmt = $pdo->prepare("
        INSERT INTO testimonials (full_name, email, event_type, rating, message, status)
        VALUES (?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([$fullName, $email, $eventType, $rating, $message]);

    set_flash('success', 'Merci ! Votre avis a été envoyé et sera affiché après validation.');
    redirect(BASE_URL . '/testimonial_submit.php');
}

$flash = get_flash();
?>

<section class="page-section">
    <div class="card fade-in-up">
        <div class="card-body p-4">
            <div class="section-title">Donnez votre avis</div>

            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Nom complet</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Type d’événement</label>
                        <input type="text" name="event_type" class="form-control" placeholder="Mariage, anniversaire, conférence..." required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Note</label>
                        <select name="rating" class="form-control" required>
                            <option value="5">5 étoiles</option>
                            <option value="4">4 étoiles</option>
                            <option value="3">3 étoiles</option>
                            <option value="2">2 étoiles</option>
                            <option value="1">1 étoile</option>
                        </select>
                    </div>

                    <div class="col-md-12 form-group">
                        <label>Votre avis</label>
                        <textarea name="message" class="form-control" rows="5" required></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Envoyer mon avis</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/visitor_footer.php'; ?>