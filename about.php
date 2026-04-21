<?php
require_once __DIR__ . '/includes/visitor_header.php';
?>

<section class="page-section">
    <div class="card fade-in-up">
        <div class="card-body p-4">
            <div class="section-title">À propos</div>
            <div><?= nl2br(e($settings['about_content'] ?? '')) ?></div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/visitor_footer.php'; ?>