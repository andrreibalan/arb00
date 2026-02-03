<?php
// Pornim sesiunea (pentru CSRF, mesaje, login)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Constante – modifică după nevoie
define('DB_HOST', 'localhost');
define('DB_NAME', 'arb01');
define('DB_USER', 'root');
define('DB_PASS', '');

// BASE_URL – foarte important pentru link-uri corecte
// BASE_URL deja definit (ex. '/arb33/')
define('BASE_PATH', __DIR__ . '/../');  // calea fizică pe server (pentru require/include)


// Conexiune PDO
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Eroare conexiune DB: " . $e->getMessage());
}

// Funcții de securitate & utilitare
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    if (headers_sent()) {
        echo "<script>window.location.href='" . $url . "';</script>";
        exit;
    }
    header("Location: " . $url);
    exit;
}

function showAlert($message, $type = 'info') {
    return "<div class='alert alert-$type alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}

// CSRF – obligatoriu pentru toate form-urile
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken($token) {
    if (!isset($_SESSION['csrf_token'])) return false;
    $valid = hash_equals($_SESSION['csrf_token'], $token);
    if ($valid) unset($_SESSION['csrf_token']); // one-time use
    return $valid;
}
?>