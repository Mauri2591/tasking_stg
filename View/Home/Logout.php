<?php
require_once __DIR__ . "/../../Config/Conexion.php";
require_once __DIR__ . "/../../Config/Config.php";
require_once __DIR__ . "/../../Model/Login.php";

$login = new Login();

// Registrar auditoría si todavía existe una sesión válida
if (!empty($_SESSION['usu_id'])) {
    $login->audit_logout(
        $_SESSION['usu_id'],
        $_SESSION['sector_id'],
        $_SERVER['REMOTE_ADDR'],
        "SI"
    );
}

$_SESSION = [];
session_destroy();

// Validar si el cierre se produjo por una sesión expirada
if (($_GET['error'] ?? '') === 'session_expired') {
    header("Location: " . URL . "?error=session_expired");
} else {
    header("Location: " . URL);
}

exit;