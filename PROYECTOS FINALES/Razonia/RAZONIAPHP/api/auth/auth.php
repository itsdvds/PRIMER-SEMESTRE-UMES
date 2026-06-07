<?php
header('Content-Type: application/json');
require __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);
$user = trim($input['user'] ?? '');
$pass = trim($input['pass'] ?? '');

if (empty($user) || empty($pass)) {
    echo json_encode(['ok' => false, 'msg' => 'Campos incompletos']);
    exit();
}

$archivo_config = __DIR__ . '/admin_config.json';
if (file_exists($archivo_config)) {
    $adminConfig = json_decode(file_get_contents($archivo_config), true);
    if ($user === $adminConfig['user'] && $pass === $adminConfig['pass']) {
        echo json_encode(['ok' => true, 'rol' => 'admin']);
        exit();
    }
} else {
    if ($user === 'Umes' && $pass === 'razonia2026') {
        echo json_encode(['ok' => true, 'rol' => 'admin']);
        exit();
    }
}

if (strtolower($user) === 'umes') {
    echo json_encode(['ok' => false, 'msg' => 'Acceso denegado']);
    exit();
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE user=? AND pass=?");
$stmt->bind_param("ss", $user, $pass);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'ok' => true,
        'rol' => 'alumno',
        'xp' => (int)$row['xp'],
        'nivel' => (int)$row['nivel'],
        'vidas' => (int)($row['vidas'] ?? 3),
        'boosters' => [
            'pista' => (int)$row['pista'],
            'resolver' => (int)$row['resolver'],
            'vida' => (int)$row['vida'],
            'doblexp' => (int)$row['doblexp'],
            'saltar' => (int)$row['saltar']
        ]
    ]);
} else {
    echo json_encode(['ok' => false, 'msg' => 'Usuario o contraseña incorrectos']);
}

$stmt->close();
$conn->close();
?>
