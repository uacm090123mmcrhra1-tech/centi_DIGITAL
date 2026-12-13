<?php
require_once 'lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?vista=registro');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$correo = strtolower(trim($_POST['correo'] ?? ''));
$pass = $_POST['contrasena'] ?? '';
$confirmar = $_POST['confirmar'] ?? '';

if ($nombre === '' || $apellido === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)
    || strlen($pass) < 8 || $pass !== $confirmar) {
    header('Location: index.php?vista=registro&error=' . urlencode('Verifica tus datos, escribe un correo válido y confirma que las contraseñas coincidan (mínimo 8 caracteres).'));
    exit;
}

try {
    $mysqli->begin_transaction();

    // El correo es el identificador que la persona utilizará para iniciar sesión.
    $check = $mysqli->prepare('SELECT id_persona FROM persona WHERE correo = ? LIMIT 1');
    $check->bind_param('s', $correo);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $check->close();
        throw new RuntimeException('El correo ya está registrado.');
    }
    $check->close();

    $q = $mysqli->prepare('INSERT INTO persona (nombre, apellido, telefono, correo) VALUES (?, ?, ?, ?)');
    $q->bind_param('ssss', $nombre, $apellido, $telefono, $correo);
    $q->execute();
    $idPersona = $mysqli->insert_id;
    $q->close();

    // Se genera un identificador interno; ya no se solicita al usuario en el formulario.
    $usuario = $correo;
    if (strlen($usuario) > 50) {
        $base = preg_replace('/[^a-z0-9_]/', '', strstr($correo, '@', true) ?: 'cuenta');
        $base = substr($base ?: 'cuenta', 0, 35);
        $usuario = $base . '_' . bin2hex(random_bytes(4));
    } else {
        $checkusuario = $mysqli->prepare('SELECT id_usuario FROM usuario WHERE usuario = ? LIMIT 1');
        $checkusuario->bind_param('s', $usuario);
        $checkusuario->execute();
        $ocupado = $checkusuario->get_result()->num_rows > 0;
        $checkusuario->close();
        if ($ocupado) {
            $base = substr(preg_replace('/[^a-z0-9_]/', '', strstr($correo, '@', true) ?: 'cuenta'), 0, 35);
            $usuario = ($base ?: 'cuenta') . '_' . bin2hex(random_bytes(4));
        }
    }
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $atributo = 'Activo';

    $q = $mysqli->prepare('INSERT INTO usuario (id_persona, usuario, contrasena, atributo) VALUES (?, ?, ?, ?)');
    $q->bind_param('isss', $idPersona, $usuario, $hash, $atributo);
    $q->execute();
    $q->close();

    $mysqli->commit();
    header('Location: index.php?vista=login&error=' . urlencode('Registro correcto. Ahora inicia sesión con tu correo electrónico y contraseña.'));
} catch (Throwable $e) {
    $mysqli->rollback();
    error_log($e->getMessage());
    $mensaje = $e instanceof RuntimeException ? $e->getMessage() : 'No se pudo completar el registro. Inténtalo nuevamente.';
    header('Location: index.php?vista=registro&error=' . urlencode($mensaje));
}
exit;
