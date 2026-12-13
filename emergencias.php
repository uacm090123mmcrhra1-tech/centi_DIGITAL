<?php
require_once 'lib.php';
requiereSesion();
if (esAdmin()) { header('Location: admin.php'); exit; }
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Emergencias | Centinela Digital</title><link rel="stylesheet" href="CSS/app.css"></head><body>
<header id="encabezado"><a href="inicio.php" id="logo" style="color:white;text-decoration:none;font-weight:bold;font-size:1.5rem">🛡 Centinela Digital</a><nav><a href="recursos.php">Recursos</a><a href="logout.php">Cerrar sesión</a></nav></header>
<main><section class="card"><h1>Números de emergencia</h1><p>Si estás en peligro inmediato en México, llama al 911.</p>
<div class="tabla-wrap"><table><tr><th>Servicio</th><th>Número</th><th>Acción</th></tr>
<tr><td>Emergencias (policía, ambulancia y bomberos)</td><td><strong>911</strong></td><td><a class="boton" href="tel:911">📞 Llamar</a></td></tr>
<tr><td>Denuncia anónima</td><td><strong>089</strong></td><td><a class="boton" href="tel:089">📞 Llamar</a></td></tr>
<tr><td>Línea de la Vida</td><td><strong>800 911 2000</strong></td><td><a class="boton" href="tel:8009112000">📞 Llamar</a></td></tr>
</table></div>
<p>Los enlaces de llamada funcionan desde un dispositivo con servicio telefónico. Si no puedes hablar con seguridad, busca un lugar seguro y pide ayuda a alguien de confianza.</p>
<p style="margin-top:24px"><a class="boton" href="recursos.php">Regresar</a></p></section></main><footer>Centinela Digital | Juntos por un entorno más seguro</footer></body></html>
