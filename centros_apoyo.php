<?php
require_once 'lib.php';
requiereSesion();
if (esAdmin()) { header('Location: admin.php'); exit; }
$centros = [
 ['nombre'=>'Secretaría de las Mujeres de la CDMX (SEMUJERES)','servicio'=>'Atención integral a mujeres','direccion'=>'Av. Morelos 20, Col. Centro, Cuauhtémoc, Ciudad de México','lat'=>19.4316,'lng'=>-99.1469],
 ['nombre'=>'Centro de Atención — Colonia Obrera','servicio'=>'Orientación jurídica y psicológica','direccion'=>'Calle Lucas Alamán 122, Col. Obrera, Cuauhtémoc, Ciudad de México','lat'=>19.4198,'lng'=>-99.1419],
 ['nombre'=>'Fiscalía General de Justicia de la CDMX — Atención a Víctimas','servicio'=>'Orientación para denuncia y atención a víctimas','direccion'=>'Calle Gral. Gabriel Hernández 56, Col. Doctores, Cuauhtémoc, Ciudad de México','lat'=>19.4239,'lng'=>-99.1487],
 ['nombre'=>'Hospital General de México Dr. Eduardo Liceaga','servicio'=>'Atención médica y urgencias','direccion'=>'Dr. Balmis 148, Col. Doctores, Cuauhtémoc, Ciudad de México','lat'=>19.4133,'lng'=>-99.1526],
 ['nombre'=>'Centro de apoyo — Barrio San Lucas','servicio'=>'Orientación y apoyo comunitario','direccion'=>'Aldama 63, Barrio San Lucas, Iztapalapa, Ciudad de México','lat'=>19.3587,'lng'=>-99.0926],
];
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Centros de apoyo | Centinela Digital</title><link rel="stylesheet" href="CSS/app.css"><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"></head><body>
<header id="encabezado"><a href="inicio.php" id="logo" style="color:white;text-decoration:none;font-weight:bold;font-size:1.5rem">🛡 Centinela Digital</a><nav><a href="recursos.php">Recursos</a><a href="logout.php">Cerrar sesión</a></nav></header>
<main><section class="card"><h1>Centros de apoyo</h1><p>Consulta los centros y sus ubicaciones aproximadas en el mapa. Confirma por teléfono la dirección, los horarios y los servicios antes de acudir.</p>
<ul class="centros-lista">
<?php foreach($centros as $i=>$c): ?><li class="card" style="margin:0;padding:14px"><strong><?=h($c['nombre'])?></strong><p><?=h($c['servicio'])?></p><p><?=h($c['direccion'])?></p><button type="button" class="btn-centro" data-lat="<?=h($c['lat'])?>" data-lng="<?=h($c['lng'])?>" data-nombre="<?=h($c['nombre'])?>">Ver en el mapa</button></li><?php endforeach; ?>
</ul><h2>Mapa de ubicaciones</h2><div id="mapa-centros" style="height:420px;width:100%;border-radius:10px;z-index:1"></div>
<p style="margin-top:24px"><a class="boton" href="recursos.php">Regresar</a></p>
</section></main><footer>Centinela Digital | Juntos por un entorno más seguro</footer>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><script>
const mapa=L.map('mapa-centros').setView([19.42,-99.14],11);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'&copy; OpenStreetMap'}).addTo(mapa);
const marcadores=[];
document.querySelectorAll('.btn-centro').forEach(b=>{const lat=Number(b.dataset.lat),lng=Number(b.dataset.lng);const m=L.marker([lat,lng]).addTo(mapa).bindPopup(b.dataset.nombre);marcadores.push(m);b.addEventListener('click',()=>{mapa.setView([lat,lng],16);m.openPopup();});});
if(marcadores.length){const grupo=L.featureGroup(marcadores);mapa.fitBounds(grupo.getBounds().pad(.15));}
</script></body></html>
