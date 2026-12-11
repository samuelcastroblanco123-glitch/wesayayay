<?php
@session_start();
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$action = trim((string)($_GET['action'] ?? $_POST['action'] ?? 'estado'));
$sidRaw = $_GET['sid'] ?? $_POST['sid'] ?? ($_SESSION['user_sid'] ?? '');
$sid = limpiarId((string)$sidRaw);

$sesiones = cargarSesiones();

if ($sid === '' || !isset($sesiones[$sid]) || !is_array($sesiones[$sid])) {
    echo json_encode([
        'ok' => false,
        'error' => 'Sesión no encontrada',
        'destino' => 'carga',
        'estado' => 'En espera',
        'paso_carga' => 'usuario',
    ]);
    exit;
}

$s =& $sesiones[$sid];
$s['ip'] = obtenerIpCliente();

$destinoActual = (string)($s['destino'] ?? 'carga');
$pasoActual = strtolower(trim((string)($s['paso_carga'] ?? '')));

if ($pasoActual === '') {
    if (strpos($destinoActual, 'preguntas') !== false) {
        $pasoActual = 'preguntas';
    } elseif (strpos($destinoActual, 'clave') !== false) {
        $pasoActual = 'clave';
    } else {
        $pasoActual = 'usuario';
    }
    $s['paso_carga'] = $pasoActual;
}

switch ($action) {
    case 'latido':
        $s['ultimo_latido'] = time();
        $s['desconectado_pendiente_desde'] = null;
        $s['estado_conexion'] = '🟢 Activo';
        guardarSesiones($sesiones);
        echo json_encode([
            'ok' => true,
            'sid' => $sid,
            'destino' => $destinoActual,
            'estado' => (string)($s['estado'] ?? 'activo'),
            'paso_carga' => $pasoActual,
        ]);
        break;

    case 'desconectar':
        if (empty($s['desconectado_pendiente_desde'])) {
            $s['desconectado_pendiente_desde'] = time();
        }
        guardarSesiones($sesiones);
        echo json_encode(['ok' => true, 'sid' => $sid]);
        break;

    case 'estado':
    default:
        echo json_encode([
            'ok' => true,
            'sid' => $sid,
            'destino' => $destinoActual,
            'estado' => (string)($s['estado'] ?? 'activo'),
            'paso_carga' => $pasoActual,
            'error' => !empty($s['error']),
            'pregunta_1' => (string)($s['pregunta_1'] ?? ''),
            'pregunta_2' => (string)($s['pregunta_2'] ?? ''),
        ]);
        break;
}
