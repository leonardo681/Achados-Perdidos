<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__.'/auth.php';
?>
<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/config.php';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achados e Perdidos - FMPSC</title>
    <link rel="icon" href="/projeto/img/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/projeto/img/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/projeto/css/style.css">
</head>
<body>
    <div class="login-container">
        <?php if(!isLoggedIn()): ?>
        <div class="hamburger-menu" onclick="window.location.href='/projeto/admin/'">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <?php endif; ?>
        
<div class="header-with-icon" style="text-align: center;">
            <i class="fas fa-box-open header-icon"></i>
            <h1 class="login-title">Achados e Perdidos</h1>
        </div>
        <div class="subtitle" style="text-align: center;">Faculdade Municipal de Palhoça</div>
