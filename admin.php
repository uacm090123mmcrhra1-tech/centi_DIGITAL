<?php
require_once __DIR__ . '/lib.php';
requiereSesion();
if (!esAdmin()) {
    http_response_code(403);
    exit('Acceso exclusivo para administrador.');
}

$mensaje = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCSRF();
    $idReporte = filter_input(INPUT_POST, 'id_reporte', FILTER_VALIDATE_INT);
    $idAsignado = ($_POST['id_usuario_asignado'] ?? '') === '' ? null : filter_var($_POST['id_usuario_asignado'], FILTER_VALIDATE_INT);
    $estado = trim((string)($_POST['estado_asignacion'] ?? 'Pendiente'));
    $estadosPermitidos = ['Pendiente', 'En atención', 'Atendido'];
    if (!$idReporte || !in_array($estado, $estadosPermitidos, true) || ($idAsignado !== null && !$idAsignado)) {
        $error = 'Los datos de asignación no son válidos.';
    } else {
        // Solo se puede asignar a cuentas autorizadas como administradores.
        if ($idAsignado !== null) {
            $check = $mysqli->prepare("SELECT id_usuario FROM usuario WHERE id_usuario = ? AND LOWER(atributo) = 'admin'");
            $check->bind_param('i', $idAsignado);
            $check->execute();
            $valido = $check->get_result()->num_rows === 1;
            $check->close();
            if (!$valido) $error = 'El responsable seleccionado no es una cuenta administradora.';
        }
        if ($error === '') {
            $upd = $mysqli->prepare('UPDATE reporte SET id_usuario_asignado = ?, estado_asignacion = ? WHERE id_reporte = ?');
            $upd->bind_param('isi', $idAsignado, $estado, $idReporte);
            $upd->execute();
            $upd->close();
            $mensaje = 'La asignación del reporte se guardó correctamente.';
        }
    }
}

$administradores = $mysqli->query("SELECT u.id_usuario, u.usuario, p.nombre, p.apellido FROM usuario u LEFT JOIN persona p ON p.id_persona = u.id_persona WHERE LOWER(u.atributo) = 'admin' ORDER BY p.nombre, u.usuario");
$sql = "SELECT r.id_reporte, r.folio, r.tipo_reporte, r.descripcion_contacto, r.correo_datos,
               r.fecha_hora_recepcion, r.estado_asignacion, r.id_usuario_asignado,
               p.nombre, p.apellido, responsable.usuario AS usuario_responsable,
               pr.nombre AS responsable_nombre, pr.apellido AS responsable_apellido,
               ub.estado, ub.municipio, ub.colonia, ub.calle, ub.latitud, ub.longitud
        FROM reporte r
        LEFT JOIN persona p ON p.id_persona = r.id_persona
        LEFT JOIN ubicacion ub ON ub.id_reporte = r.id_reporte
        LEFT JOIN usuario responsable ON responsable.id_usuario = r.id_usuario_asignado
        LEFT JOIN persona pr ON pr.id_persona = responsable.id_persona
        ORDER BY r.fecha_hora_recepcion DESC";
$rows = $mysqli->query($sql);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Administración | Centinela Digital</title><link rel="stylesheet" href="CSS/app.css">
<style>
.tabla-wrap{overflow-x:auto} table{width:100%;border-collapse:collapse;min-width:1050px} th,td{padding:10px;border-bottom:1px solid #ddd;text-align:left;vertical-align:top} textarea{min-width:190px;min-height:90px} select{max-width:190px;padding:8px} .asignar-form{display:grid;gap:7px;min-width:190px}.estado{font-weight:bold}
</style>
</head>
<body>
<header><h1>Panel de administración</h1><p>Gestión y asignación de reportes</p></header>
<main><section class="card">
<?php if ($mensaje): ?><p class="status-msg"><?= h($mensaje) ?></p><?php endif; ?>
<?php if ($error): ?><p class="alerta"><?= h($error) ?></p><?php endif; ?>
<p><strong>Reportes recibidos:</strong> <?= (int)$rows->num_rows ?></p>
<?php if ($administradores->num_rows === 0): ?><p class="alerta">No hay cuentas administradoras disponibles para asignar reportes. Registra otra cuenta y cambia su atributo a admin en phpMyAdmin.</p><?php endif; ?>
<div class="tabla-wrap"><table>
<thead><tr><th>folio</th><th>Persona</th><th>Tipo</th><th>Descripción</th><th>Correo</th><th>Fecha</th><th>Ubicación</th><th>Responsable y estado</th></tr></thead>
<tbody>
<?php while ($r = $rows->fetch_assoc()): ?>
<tr>
<td><?= h($r['folio'] ?: ('CEN-' . str_pad((string)$r['id_reporte'], 6, '0', STR_PAD_LEFT))) ?></td>
<td><?= h(trim(($r['nombre'] ?? '') . ' ' . ($r['apellido'] ?? ''))) ?: 'Anónimo' ?></td>
<td><?= h($r['tipo_reporte']) ?></td>
<td><?= nl2br(h($r['descripcion_contacto'])) ?></td>
<td><?= h($r['correo_datos'] ?? '') ?></td>
<td><?= h($r['fecha_hora_recepcion']) ?></td>
<td><?= h(implode(', ', array_filter([$r['calle'] ?? '', $r['colonia'] ?? '', $r['municipio'] ?? '', $r['estado'] ?? '']))) ?><br>
<?php if ($r['latitud'] !== null && $r['longitud'] !== null): ?><?= h($r['latitud']) ?>, <?= h($r['longitud']) ?><br><a href="https://www.openstreetmap.org/?mlat=<?= rawurlencode((string)$r['latitud']) ?>&mlon=<?= rawurlencode((string)$r['longitud']) ?>#map=17/<?= rawurlencode((string)$r['latitud']) ?>/<?= rawurlencode((string)$r['longitud']) ?>" target="_blank" rel="noopener">Ver mapa</a><?php endif; ?></td>
<td>
<form method="post" class="asignar-form">
<input type="hidden" name="csrf_token" value="<?= h(tokenCSRF()) ?>"><input type="hidden" name="id_reporte" value="<?= (int)$r['id_reporte'] ?>">
<label>Asignar a
<select name="id_usuario_asignado"><option value="">Sin asignar</option>
<?php $administradores->data_seek(0); while ($a = $administradores->fetch_assoc()): ?>
<option value="<?= (int)$a['id_usuario'] ?>" <?= (int)$r['id_usuario_asignado'] === (int)$a['id_usuario'] ? 'selected' : '' ?>><?= h(trim(($a['nombre'] ?? '') . ' ' . ($a['apellido'] ?? '')) ?: $a['usuario']) ?></option>
<?php endwhile; ?></select></label>
<label>Estado<select name="estado_asignacion"><?php foreach (['Pendiente','En atención','Atendido'] as $e): ?><option value="<?= h($e) ?>" <?= ($r['estado_asignacion'] ?? 'Pendiente') === $e ? 'selected' : '' ?>><?= h($e) ?></option><?php endforeach; ?></select></label>
<button type="submit">Guardar asignación</button>
<?php if ($r['usuario_responsable']): ?><small>Responsable actual: <?= h(trim(($r['responsable_nombre'] ?? '') . ' ' . ($r['responsable_apellido'] ?? '')) ?: $r['usuario_responsable']) ?></small><?php endif; ?>
</form>
</td></tr>
<?php endwhile; ?>
</tbody></table></div>
<p><a class="boton" href="index.php">Inicio</a> <a class="boton" href="logout.php">Cerrar sesión</a></p>
</section></main></body></html>









