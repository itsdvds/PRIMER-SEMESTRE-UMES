<?php
header('Content-Type: application/json');

require __DIR__ . '/../config/db.php'; 

if (!isset($conn) && isset($conexion)) {
    $conn = $conexion; 
}

if (!isset($conn)) {
    echo json_encode(["ok" => false, "msg" => "Variable \$conn no definida en db.php"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$user = trim($data['user'] ?? '');

if (empty($user)) {
    echo json_encode(["ok" => false, "msg" => "No se proporcionó un usuario válido"]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM usuarios WHERE user = ?");
$stmt->bind_param("s", $user);

if ($stmt->execute()) {
    echo json_encode(["ok" => true]);
} else {
    echo json_encode(["ok" => false, "msg" => "Error interno en MySQL: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>