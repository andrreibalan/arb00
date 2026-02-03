<?php
$page_title = 'Dashboard';
require_once BASE_PATH . 'includes/config.php';
require_once BASE_PATH . 'includes/auth.php';

requireAuth(); // doar logat poate intra
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-12 text-center">
            <h2 class="mb-4">Bine ai venit, <?= htmlspecialchars($_SESSION['username'] ?? 'Utilizator') ?>!</h2>
            <p class="lead">Sistem Management Parohial - în dezvoltare</p>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Aici vei vedea statistici, acces rapid la module și alte funcții.
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>