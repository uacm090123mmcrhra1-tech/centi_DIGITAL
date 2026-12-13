
<?php
require_once __DIR__ . '/lib.php';
requiereSesion();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

validarCSRF();

$anonimo = (($_POST['anonimo'] ?? '0') === '1');
$sms = (($_POST['sms'] ?? '0') === '1');
$acompanamiento = (($_POST['acompanamiento'] ?? '0') === '1');
$confirmacion = (($_POST['confirmacion'] ?? '0') === '1');
if (!$confirmacion) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensaje' => 'Confirma el registro del reporte para continuar.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$tiposRaw = $_POST['tipo'] ?? [];
$tiposLista = [];
if (is_array($tiposRaw)) {
    foreach ($tiposRaw as $t) {
        $limpio = trim((string)$t);
        if ($limpio !== '') {
            $tiposLista[] = $limpio;
        }
    }
} else {
    foreach (explode(',', (string)$tiposRaw) as $parte) {
        $limpio = trim($parte);
        if ($limpio !== '') {
            $tiposLista[] = $limpio;
        }
    }
}
$tiposLista = array_values(array_unique($tiposLista));
$tipo = implode(', ', $tiposLista);

$desc = trim((string)($_POST['descripcion'] ?? ''));
$nombres = $anonimo ? '' : trim((string)($_POST['nombres'] ?? ''));
$apellidos = $anonimo ? '' : trim((string)($_POST['apellidos'] ?? ''));
$telefono = $anonimo ? '' : trim((string)($_POST['contacto'] ?? ''));
$correo = $anonimo ? '' : trim((string)($_POST['correo'] ?? ''));
$lugar = trim((string)($_POST['lugar'] ?? ''));
$fecha = trim((string)($_POST['fecha_incidente'] ?? ($_POST['fecha_situacion'] ?? '')));
$hora = trim((string)($_POST['hora_incidente'] ?? ''));

$estadoLugar = trim((string)($_POST['estado'] ?? ''));
$municipioLugar = trim((string)($_POST['municipio'] ?? ''));
$coloniaLugar = trim((string)($_POST['colonia'] ?? ''));
$calleLugar = trim((string)($_POST['calle'] ?? ''));
$latRaw = trim((string)($_POST['lat'] ?? ''));
$lonRaw = trim((string)($_POST['lon'] ?? ''));

if ($tipo === '' || $desc === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensaje' => 'Completa el tipo de violencia y la descripción.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!$anonimo && ($nombres === '' || $apellidos === '')) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensaje' => 'Completa nombres y apellidos o activa el modo anónimo.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensaje' => 'El correo no es válido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($latRaw === '' || $lonRaw === '' || !is_numeric($latRaw) || !is_numeric($lonRaw)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensaje' => 'Marca la ubicación en el mapa antes de enviar.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$lat = (float)$latRaw;
$lon = (float)$lonRaw;
$uid = (int)($_SESSION['id_usuario'] ?? 0);

$pid = null;
if (!$anonimo) {
    $q = $mysqli->prepare('SELECT id_persona FROM usuario WHERE id_usuario = ?');
    $q->bind_param('i', $uid);
    $q->execute();
    $persona = $q->get_result()->fetch_assoc();
    $q->close();

    if ($persona && !empty($persona['id_persona'])) {
        $pid = (int)$persona['id_persona'];
        $updP = $mysqli->prepare('UPDATE persona SET nombre = ?, apellido = ?, telefono = ?, correo = ? WHERE id_persona = ?');
        $updP->bind_param('ssssi', $nombres, $apellidos, $telefono, $correo, $pid);
        $updP->execute();
        $updP->close();
    } else {
        $insP = $mysqli->prepare('INSERT INTO persona (nombre, apellido, telefono, correo) VALUES (?, ?, ?, ?)');
        $insP->bind_param('ssss', $nombres, $apellidos, $telefono, $correo);
        $insP->execute();
        $pid = (int)$mysqli->insert_id;
        $insP->close();

        if ($uid > 0) {
            $updU = $mysqli->prepare('UPDATE usuario SET id_persona = ? WHERE id_usuario = ?');
            $updU->bind_param('ii', $pid, $uid);
            $updU->execute();
            $updU->close();
        }
    }
}

$partesLugar = array_filter([
    $lugar !== '' ? $lugar : '',
    $calleLugar !== '' ? "Calle/Ref: {$calleLugar}" : '',
    $coloniaLugar !== '' ? "Colonia: {$coloniaLugar}" : '',
    $municipioLugar !== '' ? "Municipio: {$municipioLugar}" : '',
    $estadoLugar !== '' ? "Estado: {$estadoLugar}" : '',
]);
$lugarTexto = !empty($partesLugar) ? implode(' | ', $partesLugar) : 'Ubicación marcada en mapa';

$correoDato = $correo !== '' ? $correo : (string)($_SESSION['correo'] ?? '');

$detalleDesc = implode("\n", array_filter([
    "Modalidad: " . ($anonimo ? 'Anónimo' : 'Identificado'),
    !$anonimo ? "Persona: {$nombres} {$apellidos}" : '',
    (!$anonimo && $telefono !== '') ? "Teléfono: {$telefono} (" . ($sms ? 'SMS seguro' : 'SMS no indicado') . ")" : '',
    $fecha !== '' ? "Fecha incidente: {$fecha}" . ($hora !== '' ? " {$hora}" : '') : '',
    "Ubicación: {$lugarTexto}",
    "Coordenadas: " . number_format($lat, 5, '.', '') . ", " . number_format($lon, 5, '.', ''),
    "Acompañamiento: " . ($acompanamiento ? 'Sí' : 'No'),
    "Confirmación: " . ($confirmacion ? 'Sí' : 'No'),
    "Descripción: {$desc}"
]));

try {
    $mysqli->begin_transaction();

    $q = $mysqli->prepare(
    "INSERT INTO reporte
    (id_persona, tipo_reporte, folio, descripcion_contacto, correo_datos)
    VALUES (?, ?, '', ?, ?)"
    );

    $q->bind_param('isss', $pid, $tipo, $detalleDesc, $correoDato);
    $q->execute();

    $rid = (int)$mysqli->insert_id;
    $q->close();

    // Generar folio
    $folio = 'CEN-' . str_pad((string)$rid, 6, '0', STR_PAD_LEFT);

    // Actualizar folio
    $updF = $mysqli->prepare(
    "UPDATE reporte SET folio = ? WHERE id_reporte = ?"
    );

    $updF->bind_param('si', $folio, $rid);
    $updF->execute();
    $updF->close();

    // Guardar la ubicación del reporte en su propia tabla (sin archivos/evidencias).
    $ubicacion = $mysqli->prepare(
        'INSERT INTO ubicacion (id_reporte, estado, municipio, colonia, calle, latitud, longitud) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $ubicacion->bind_param('issssdd', $rid, $estadoLugar, $municipioLugar, $coloniaLugar, $calleLugar, $lat, $lon);
    $ubicacion->execute();
    $ubicacion->close();

    
    $mysqli->commit();

    echo json_encode([
        'ok' => true,
        'folio' => $folio,
        'id_reporte' => $rid,
        'mensaje' => 'Reporte guardado correctamente.'
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $mysqli->rollback();
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'mensaje' => 'No se pudo guardar el reporte. Revisa la conexión y la estructura de la base de datos.'
    ], JSON_UNESCAPED_UNICODE);
}