<?php

require_once 'lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$login = trim($_POST['login'] ?? '');
$pass = $_POST['contrasena'] ?? '';
$tipoAcceso = ($_POST['tipo_acceso'] ?? 'usuario') === 'admin' ? 'admin' : 'usuario';
$vistaError = $tipoAcceso === 'admin' ? 'admin' : 'login';

$q = $mysqli->prepare("
SELECT
u.id_usuario,
u.usuario,
u.contrasena,
u.atributo,
p.nombre,
p.apellido,
p.correo
FROM usuario u
INNER JOIN persona p ON p.id_persona = u.id_persona
WHERE u.usuario = ? OR p.correo = ?
LIMIT 1
");

$q->bind_param('ss', $login, $login);
$q->execute();

$u = $q->get_result()->fetch_assoc();

$q->close();

if (!$u || !password_verify($pass, $u['contrasena'])) {

    header('Location: index.php?vista=' . $vistaError . '&error=' .
    urlencode('usuario o contraseña incorrectos.'));

    exit;
}

if ($tipoAcceso === 'admin' && strtolower(trim($u['atributo'])) !== 'admin') {
    header('Location: index.php?vista=admin&error=' . urlencode('Esta cuenta no tiene permisos de administrador.'));
    exit;
}

session_regenerate_id(true);

$_SESSION['id_usuario'] = (int)$u['id_usuario'];

$_SESSION['usuario'] = $u['usuario'];

$_SESSION['nombre'] = $u['nombre'] . ' ' . $u['apellido'];

$_SESSION['correo'] = $u['correo'];

$_SESSION['rol'] =
    strtolower(trim($u['atributo'])) === 'admin'
    ? 'admin'
    : 'usuario';


if (esAdmin()) {

    header('Location: admin.php');

} else {

    header('Location: inicio.php');

}

exit;
?>