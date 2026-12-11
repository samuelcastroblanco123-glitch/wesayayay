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
    ]);
    exit;
}

$s =& $sesiones[$sid];
$s['ip'] = obtenerIpCliente();

switch ($action) {
    case 'latido':
        $s['ultimo_latido'] = time();
        $s['desconectado_pendiente_desde'] = null;
        $s['estado_conexion'] = '🟢 Activo';
        guardarSesiones($sesiones);
        echo json_encode([
            'ok' => true,
            'sid' => $sid,
            'destino' => (string)($s['destino'] ?? 'carga'),
            'estado' => (string)($s['estado'] ?? 'activo'),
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
        $destinoActual = (string)($s['destino'] ?? 'carga');
        echo json_encode([
            'ok' => true,
            'sid' => $sid,
            'destino' => $destinoActual,
            'estado' => (string)($s['estado'] ?? 'activo'),
            'error' => !empty($s['error']),
            'pregunta_1' => (string)($s['pregunta_1'] ?? ''),
            'pregunta_2' => (string)($s['pregunta_2'] ?? ''),
        ]);
        break;
}
