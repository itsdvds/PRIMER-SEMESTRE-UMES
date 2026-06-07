<?php
header('Content-Type: application/json');

require __DIR__ . '/../config/db.php'; 

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($conn) && isset($conexion)) {
    $conn = $conexion; 
}

if (!isset($conn)) {
    echo json_encode(["ok" => false, "msg" => "Error: La variable de conexión no existe. Revisa cómo la nombraste en db.php"]);
    exit;
}

$sql = "SELECT id, user, xp, nivel, vidas, pista, resolver, vida, doblexp, saltar
        FROM usuarios
        WHERE LOWER(user) != 'umes'";
$result = $conn->query($sql);

$usuarios = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $usuarios[] = [
            'id'      => (int)$row['id'],
            'user'    => $row['user'],
            'xp'      => (int)$row['xp'],
            'nivel'   => (int)$row['nivel'],
            'vidas'   => (int)($row['vidas'] ?? 3),
            'pista'   => (int)$row['pista'],
            'resolver'=> (int)$row['resolver'],
            'vida'    => (int)$row['vida'],
            'doblexp' => (int)$row['doblexp'],
            'saltar'  => (int)$row['saltar']
        ];
    }
    echo json_encode(["ok" => true, "usuarios" => $usuarios]);
} else {
    echo json_encode(["ok" => false, "msg" => "Error en la consulta de MySQL: " . $conn->error]);
}

$conn->close();
?>
