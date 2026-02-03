<?php
session_start(); // dacă nu e deja în config

require_once '../includes/config.php';
require_once '../includes/auth.php';

// Procesare POST – aici, înainte de orice HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['error_message'] = 'Eroare CSRF. Reîncarcă pagina.';
    } else {
        $action = $_POST['action'] ?? '';
        $id_institutie = $_POST['id_institutie'] ?? null;
        $nivel = $_POST['nivel'] ?? '';
        $denumire = sanitize($_POST['denumire'] ?? '');
        $cui = sanitize($_POST['cui'] ?? '');
        $adresa = sanitize($_POST['adresa'] ?? '');
        $localitate = sanitize($_POST['localitate'] ?? '');
        $judet = sanitize($_POST['judet'] ?? '');
        $telefon = sanitize($_POST['telefon'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $site_web = sanitize($_POST['site_web'] ?? '');
        $obs = sanitize($_POST['obs'] ?? '');

        if ($action === 'add' || $action === 'edit') {
            try {
                if ($action === 'add') {
                    $stmt = $pdo->prepare("
                        INSERT INTO institutii_ierarhice (nivel, denumire, cui, adresa, localitate, judet, telefon, email, site_web, obs)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$nivel, $denumire, $cui, $adresa, $localitate, $judet, $telefon, $email, $site_web, $obs]);
                    $_SESSION['success_message'] = 'Instituție adăugată!';
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE institutii_ierarhice SET nivel = ?, denumire = ?, cui = ?, adresa = ?, localitate = ?, judet = ?, telefon = ?, email = ?, site_web = ?, obs = ?
                        WHERE id_institutie = ?
                    ");
                    $stmt->execute([$nivel, $denumire, $cui, $adresa, $localitate, $judet, $telefon, $email, $site_web, $obs, $id_institutie]);
                    $_SESSION['success_message'] = 'Instituție actualizată!';
                }
            } catch (PDOException $e) {
                $_SESSION['error_message'] = 'Eroare: ' . $e->getMessage();
            }
        }
    }
    // Redirect aici, înainte de orice output
    redirect('institutii.php');
}

// Acum include header și restul
$page_title = 'Gestionare Instituții Ierarhice';
require_once '../includes/header.php';

// Lista instituțiilor (restul codului tău rămâne identic)
$stmt = $pdo->query("SELECT * FROM institutii_ierarhice ORDER BY nivel, denumire");
$institutii = $stmt->fetchAll();
?>

<!-- Restul HTML-ului tău (card, tabel, modal etc.) -->
<!-- ... copiază de aici în jos exact ce ai tu ... -->

<?php require_once '../includes/footer.php'; ?>