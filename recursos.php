<?php
require_once 'lib.php';
requiereSesion();
if (esAdmin()) { header('Location: admin.php'); exit; }
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Recursos | Centinela Digital</title><link rel="stylesheet" href="CSS/app.css"></head>
<body>
<header id="encabezado"><a href="inicio.php" id="logo" style="color:white;text-decoration:none;font-weight:bold;font-size:1.5rem">🛡 Centinela Digital</a><nav><a href="recursos.php">Recursos</a><a href="logout.php">Cerrar sesión</a></nav></header>
<main><section class="card"><h1>Recursos</h1><p>Selecciona el recurso que necesitas consultar.</p>
<div class="centros-lista">
  <a class="boton" href="emergencias.php">🚨 Emergencias</a>
  <a class="boton" href="centros_apoyo.php">📍 Centros de apoyo</a>
</div>
<p style="margin-top:24px"><a class="boton" href="inicio.php">Regresar</a></p>
</section></main><footer>Centinela Digital | Juntos por un entorno más seguro</footer>
</body></html>
