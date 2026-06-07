<?php
header('Content-Type: application/json');
require __DIR__ . '/../config/db.php';
/** @var mysqli $conn */

$data = json_decode(file_get_contents("php://input"), true);

$id     = (int)($data['id'] ?? 0);
$user   = trim($data['user'] ?? '');
$pass   = trim($data['pass'] ?? '');

if($id <= 0){
    echo json_encode([
        "ok" => false,
        "msg" => "ID inválido"
    ]);
    exit;
}

if($user == ''){
    echo json_encode([
        "ok" => false,
        "msg" => "Completa todos los campos obligatorios"
    ]);
    exit;
}

if($pass != ''){

    $stmt = $conn->prepare("
        UPDATE usuarios
        SET
            user = ?,
            pass = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "ssi",
        $user,
        $pass,
        $id
    );

}else{

    $stmt = $conn->prepare("
        UPDATE usuarios
        SET
            user = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "si",
        $user,
        $id
    );
}

if($stmt->execute()){
    echo json_encode([
        "ok" => true,
        "msg" => "Usuario actualizado"
    ]);
}else{
    echo json_encode([
        "ok" => false,
        "msg" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
