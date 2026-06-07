<?php
header('Content-Type: application/json');
require __DIR__ . '/../config/db.php';
/** @var mysqli $conn */


$data = json_decode(file_get_contents("php://input"), true);

$user = trim($data['user'] ?? '');
$pass = trim($data['pass'] ?? '');

if (empty($user) || empty($pass)) {
    echo json_encode([
        "ok" => false,
        "msg" => "Debe completar usuario y contraseña"
    ]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE admin
    SET user = ?, pass = ?, updated_at = NOW()
    WHERE id = 1
");

$stmt->bind_param("ss", $user, $pass);

if ($stmt->execute()) {
    echo json_encode([
        "ok" => true,
        "msg" => "Credenciales actualizadas correctamente"
    ]);
} else {
    echo json_encode([
        "ok" => false,
        "msg" => "Error: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>