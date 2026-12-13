<?php
// Funciones compartidas. La conexión real está en conexion.php.
require_once __DIR__ . '/conexion.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function h($valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function requiereSesion(): void {
    if (empty($_SESSION['id_usuario'])) {
        header('Location: index.php?vista=login');
        exit;
    }
}

function esAdmin(): bool {
    return strtolower((string)($_SESSION['rol'] ?? '')) === 'admin';
}

function tokenCSRF(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function validarCSRF(): void {
    $tokenSesion = (string)($_SESSION['csrf'] ?? '');
    $tokenPost = (string)($_POST['csrf_token'] ?? '');
    if ($tokenSesion === '' || $tokenPost === '' || !hash_equals($tokenSesion, $tokenPost)) {
        http_response_code(403);
        exit('Solicitud no válida. Recarga la página e inténtalo nuevamente.');
    }
}
