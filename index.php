<?php
require_once 'lib.php';

if (!empty($_SESSION['id_usuario'])) {
    if (esAdmin()) {
        header('Location: admin.php');
    } else {
        header('Location: inicio.php');
    }
    exit;
}

$error = $_GET['error'] ?? '';
$vista = $_GET['vista'] ?? 'bienvenida';
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Centinela Digital</title>

<link rel="stylesheet" href="CSS/app.css">

</head>

<body>

<header>
    <h1>🛡️ CENTINELA DIGITAL</h1>
    <p>Tu voz también cuenta</p>
</header>

<main>

<?php if ($error): ?>
<div class="alerta">
    <?= h($error) ?>
</div>
<?php endif; ?>


<?php if ($vista === 'registro'): ?>

<section class="card">

<h2>Crear cuenta</h2>

<form action="guardar_registro.php" method="POST" class="formulario">

<label>Nombre
<input type="text" name="nombre" required>
</label>

<label>Apellido
<input type="text" name="apellido" required>
</label>

<label>Teléfono
<input type="text" name="telefono">
</label>

<label>Correo electrónico
<input type="email" name="correo" maxlength="150" required>
</label>

<label>Contraseña
<input type="password" name="contrasena" minlength="8" required>
</label>

<label>Confirmar contraseña
<input type="password" name="confirmar" minlength="8" required>
</label>

<button type="submit">Registrarme</button>

</form>

<p>¿Ya tienes cuenta?
<a href="index.php?vista=login">Iniciar sesión</a>
</p>

</section>


<?php elseif ($vista === 'login' || $vista === 'admin'): ?>

<section class="card">

<h2>
<?= $vista === 'admin' ? 'Acceso administrador' : 'Iniciar sesión' ?>
</h2>

<form action="validar_login.php" method="POST" class="formulario">
<input type="hidden" name="tipo_acceso" value="<?= $vista === 'admin' ? 'admin' : 'usuario' ?>">

<label><?= $vista === 'admin' ? 'usuario administrador' : 'Correo electrónico o usuario' ?>
<input type="text" name="login" autocomplete="username" required>
</label>

<label>Contraseña
<input type="password" name="contrasena" required>
</label>

<button type="submit">Ingresar</button>

</form>

<?php if ($vista !== 'admin'): ?>
<p><a href="recuperar_contrasena.php">¿Olvidaste tu contraseña?</a></p>
<p>¿No tienes cuenta? <a href="index.php?vista=registro">Registrarse</a></p>
<?php else: ?>
<p><a href="recuperar_contrasena.php">¿Olvidaste tu contraseña?</a></p>
<p><a href="index.php">Volver al inicio</a></p>
<?php endif; ?>

</section>


<?php else: ?>

<section class="card">

<h2>Bienvenido a Centinela Digital</h2>

<p>
Una plataforma segura y confidencial para reportar
cualquier tipo de violencia y encontrar ayuda.
</p>

<a href="index.php?vista=login" class="boton">
Iniciar sesión
</a>

<a href="index.php?vista=registro" class="boton">
Registrarse
</a>

<a href="index.php?vista=admin" class="boton">
Administrador
</a>

</section>

<?php endif; ?>

</main>

<footer>
Centinela Digital | Juntos por un entorno más seguro
</footer>

</body>
</html>