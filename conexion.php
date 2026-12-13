<?php
/**
 * Conexión única a MySQL para Centinela Digital.
 * XAMPP por defecto: usuario root, contraseña vacía.
 */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'centi_digital';
$DB_PORT = 3306;

try {
    $mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
    $mysqli->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Error de conexión Centinela Digital: ' . $e->getMessage());
    http_response_code(500);
    exit('No se pudo conectar con la base de datos centi_digital. Verifica que MySQL esté iniciado en XAMPP y que hayas importado el archivo SQL.');
}
