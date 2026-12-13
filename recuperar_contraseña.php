<?php
require_once 'lib.php';

$mensaje = '';
$error = '';

$codigoVisible = $_SESSION['codigo_recuperacion_demo'] ?? '';
$correoVisible = $_SESSION['correo_recuperacion_demo'] ?? '';

if (empty($_SESSION['csrf_recuperacion'])) {
    $_SESSION['csrf_recuperacion'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $csrf = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_recuperacion'], $csrf)) {
        exit('Solicitud no válida');
    }

    $accion = $_POST['accion'] ?? '';

    // GENERAR CODIGO
    if ($accion === 'solicitar') {

        $correo = strtolower(trim($_POST['correo'] ?? ''));

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $error = 'Correo no válido.';
        } else {

            $consulta = $mysqli->prepare("
                SELECT u.id_usuario
                FROM usuario u
                INNER JOIN persona p
                ON p.id_persona = u.id_persona
                WHERE LOWER(p.correo) = ?
                LIMIT 1
            ");

            $consulta->bind_param("s", $correo);
            $consulta->execute();

            $cuenta = $consulta->get_result()->fetch_assoc();
            $consulta->close();

            if ($cuenta) {

                $codigo = (string) random_int(100000, 999999);

                $hash = hash('sha256', $codigo);

                $expira = date('Y-m-d H:i:s', time() + 600);

                $id_usuario = (int)$cuenta['id_usuario'];

                $guardar = $mysqli->prepare("
                    INSERT INTO recuperacion_contrasena
                    (id_usuario, token_hash, expira_en, usado)
                    VALUES (?, ?, ?, 0)
                ");

                $guardar->bind_param(
                    "iss",
                    $id_usuario,
                    $hash,
                    $expira
                );

                $guardar->execute();
                $guardar->close();

                $_SESSION['codigo_recuperacion_demo'] = $codigo;
                $_SESSION['correo_recuperacion_demo'] = $correo;

                $codigoVisible = $codigo;
                $correoVisible = $correo;

                $mensaje = 'Código generado correctamente.';

            } else {
                $error = 'No existe una cuenta con ese correo.';
            }
        }
    }

    // CAMBIAR CONTRASEÑA
    if ($accion === 'cambiar') {

        $correo = strtolower(trim($_POST['correo'] ?? ''));
        $codigo = trim($_POST['codigo'] ?? '');
        $nueva = $_POST['contrasena'] ?? '';
        $confirmar = $_POST['confirmar'] ?? '';

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)
            || !preg_match('/^\d{6}$/', $codigo)) {

            $error = 'Verifica tu correo y código.';

        } elseif (strlen($nueva) < 8 || $nueva !== $confirmar) {

            $error = 'Las contraseñas deben coincidir y tener al menos 8 caracteres.';

        } else {

            $consulta = $mysqli->prepare("
                SELECT u.id_usuario
                FROM usuario u
                INNER JOIN persona p
                ON p.id_persona = u.id_persona
                WHERE LOWER(p.correo) = ?
                LIMIT 1
            ");

            $consulta->bind_param("s", $correo);
            $consulta->execute();

            $cuenta = $consulta->get_result()->fetch_assoc();
            $consulta->close();

            $registro = null;

            if ($cuenta) {

                $id_usuario = (int)$cuenta['id_usuario'];
                $hashCodigo = hash('sha256', $codigo);

                $buscar = $mysqli->prepare("
                    SELECT id
                    FROM recuperacion_contrasena
                    WHERE id_usuario = ?
                    AND token_hash = ?
                    AND usado = 0
                    AND expira_en > NOW()
                    ORDER BY id DESC
                    LIMIT 1
                ");

                $buscar->bind_param(
                    "is",
                    $id_usuario,
                    $hashCodigo
                );

                $buscar->execute();

                $registro = $buscar->get_result()->fetch_assoc();
                $buscar->close();
            }

            if (!$registro) {

                $error = 'Código incorrecto o vencido.';

            } else {

                $hashPassword = password_hash(
                    $nueva,
                    PASSWORD_DEFAULT
                );

                $mysqli->begin_transaction();

                try {

                    $actualizar = $mysqli->prepare("
                        UPDATE usuario
                        SET contrasena = ?
                        WHERE id_usuario = ?
                    ");

                    $actualizar->bind_param(
                        "si",
                        $hashPassword,
                        $id_usuario
                    );

                    $actualizar->execute();
                    $actualizar->close();

                    $consumir = $mysqli->prepare("
                        UPDATE recuperacion_contrasena
                        SET usado = 1
                        WHERE id_usuario = ?
                        AND usado = 0
                    ");

                    $consumir->bind_param("i", $id_usuario);
                    $consumir->execute();
                    $consumir->close();

                    $mysqli->commit();

                    unset(
                        $_SESSION['codigo_recuperacion_demo'],
                        $_SESSION['correo_recuperacion_demo']
                    );

                    $codigoVisible = '';

                    $mensaje = '¡Contraseña actualizada! Ya puedes iniciar sesión.';

                } catch (Throwable $e) {

                    $mysqli->rollback();

                    $error = 'No se pudo actualizar la contraseña.';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Recuperar contraseña</title>

<link rel="stylesheet" href="CSS/app.css">

</head>

<body>

<header>
<h1>CENTINELA DIGITAL</h1>
<p>Recuperación de contraseña</p>
</header>

<main>

<section class="card">

<h2>¿Olvidaste tu contraseña?</h2>

<?php if ($mensaje): ?>
<p><?= h($mensaje) ?></p>
<?php endif; ?>

<?php if ($error): ?>
<p><?= h($error) ?></p>
<?php endif; ?>

<form method="POST">

<input type="hidden" name="accion" value="solicitar">

<input type="hidden"
name="csrf_token"
value="<?= h($_SESSION['csrf_recuperacion']) ?>">

<label>Correo electrónico</label>

<input type="email"
name="correo"
value="<?= h($correoVisible) ?>"
required>

<button type="submit">
Generar código
</button>

</form>

<?php if ($codigoVisible !== ''): ?>

<h3>Tu código de recuperación es:</h3>

<h2><?= h($codigoVisible) ?></h2>

<p>Este código vence en 10 minutos.</p>

<?php endif; ?>

<hr>

<h3>Crear nueva contraseña</h3>

<form method="POST">

<input type="hidden" name="accion" value="cambiar">

<input type="hidden"
name="csrf_token"
value="<?= h($_SESSION['csrf_recuperacion']) ?>">

<label>Correo electrónico</label>

<input type="email"
name="correo"
value="<?= h($correoVisible) ?>"
required>

<label>Código de 6 dígitos</label>

<input type="text"
name="codigo"
maxlength="6"
pattern="[0-9]{6}"
inputmode="numeric"
required>

<label>Nueva contraseña</label>

<input type="password"
name="contrasena"
minlength="8"
required>

<label>Confirmar contraseña</label>

<input type="password"
name="confirmar"
minlength="8"
required>

<button type="submit">
Cambiar contraseña
</button>

</form>

<p>
<a href="index.php?vista=login">
Volver a iniciar sesión
</a>
</p>

</section>

</main>

</body>
</html>