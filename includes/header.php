<?php
// header.php - doar logica, fără HTML încă

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';

$current_user = getCurrentUser();

// Aici poți pune orice logică comună (ex. mesaje session)
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS local -->
    <link href="<?= BASE_URL ?>assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS local -->
    <link href="<?= BASE_URL ?>assets/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- Font Awesome (poți lăsa CDN sau descarci local) -->
    <link href="<?= BASE_URL ?>assets/fonts/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/styles.css">
</head>
<body>
    <!-- Aici navbar-ul tău rămâne identic -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <!-- ... restul navbar-ului tău ... -->
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Conținutul principal va fi aici în pagini -->