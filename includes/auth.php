<?php
// auth.php - gestionare login, roluri, acces

// Verifică dacă user-ul e logat
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Obține rolul curent
function getUserRole() {
    return $_SESSION['user_role'] ?? null;
}

// Verifică dacă are un anumit rol
function hasRole($role) {
    return getUserRole() === $role;
}

// Middleware: obligă login
function requireAuth() {
    if (!isLoggedIn()) {
        redirect(BASE_URL . 'index.php');
    }
}

// Middleware: obligă un rol specific
function requireRole($role) {
    requireAuth();
    if (!hasRole($role)) {
        die("Acces interzis! Nu aveți permisiunile necesare.");
    }
}

// Verifică acces la o parohie specifică (pentru roluri protopop/paroh)
function hasAccessToParohie($id_parohie) {
    if (hasRole('admin')) return true;

    if (hasRole('protopop')) {
        return isset($_SESSION['user_proterie']) && 
               checkParohieInProtopopiat($id_parohie, $_SESSION['user_proterie']);
    }

    if (hasRole('paroh')) {
        return isset($_SESSION['user_parohie']) && $_SESSION['user_parohie'] == $id_parohie;
    }

    return false;
}

// Funcție helper pentru protopop (verifică dacă parohia e în protopopiatul său)
function checkParohieInProtopopiat($id_parohie, $id_proterie) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM parohii WHERE id_parohie = ? AND id_proterie = ?");
    $stmt->execute([$id_parohie, $id_proterie]);
    return $stmt->fetchColumn() > 0;
}

// Obține user-ul curent (cu date extra)
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT u.*, r.nume_rol, p.nume_parohie, pr.denumire as nume_proterie
        FROM users u
        LEFT JOIN roluri r ON u.id_rol = r.id_rol
        LEFT JOIN parohii p ON u.id_parohie = p.id_parohie
        LEFT JOIN protopopiate pr ON u.id_proterie = pr.id_proterie
        WHERE u.id_user = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Funcție checkLogin (folosită în index.php)
function checkLogin($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT u.*, r.nume_rol 
        FROM users u 
        LEFT JOIN roluri r ON u.id_rol = r.id_rol 
        WHERE u.username = ? AND u.status = 'activ'
    ");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// Regenerare ID sesiune (extra securitate după login)
function regenerateSession() {
    session_regenerate_id(true);
}
?>