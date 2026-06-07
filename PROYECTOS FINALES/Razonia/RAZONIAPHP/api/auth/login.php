<?php
header('Content-Type: application/json');
require __DIR__ . '/../config/db.php';
/** @var mysqli $conn */
$input = json_decode(file_get_contents('php://input'), true);

$user = trim($input['user'] ?? '');
$pass = trim($input['pass'] ?? '');

if (empty($user) || empty($pass)) {
    echo json_encode(['ok' => false, 'msg' => 'Campos incompletos']);
    exit();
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
