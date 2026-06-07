<?php
header('Content-Type: application/json');

require __DIR__ . '/../config/db.php'; 

if (!isset($conn) && isset($conexion)) {
    $conn = $conexion; 
}

if (!isset($conn)) {
    echo json_encode(["ok" => false, "msg" => "Variable de conexión no definida en db.php"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$user = trim($data['user'] ?? '');
$xp = (int)($data['xp'] ?? 0);
$nivel = (int)($data['nivel'] ?? 1);
$vidas = (int)($data['vidas'] ?? 3);
$pista = (int)($data['pista'] ?? 0);
$resolver = (int)($data['resolver'] ?? 0);
$vida = (int)($data['vida'] ?? 0);
$doblexp = (int)($data['doblexp'] ?? 0);
$saltar = (int)($data['saltar'] ?? 0);

if (empty($user)) {
    echo json_encode(["ok" => false, "msg" => "Usuario no válido para actualización"]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE usuarios 
    SET xp = ?, nivel = ?, vidas = ?, pista = ?, resolver = ?, vida = ?, doblexp = ?, saltar = ? 
    WHERE user = ?
");

$stmt->bind_param("iiiiiiiis", $xp, $nivel, $vidas, $pista, $resolver, $vida, $doblexp, $saltar, $user);

if ($stmt->execute()) {
    echo json_encode(["ok" => true]);
} else {
    echo json_encode(["ok" => false, "msg" => "Error al actualizar en MySQL: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
