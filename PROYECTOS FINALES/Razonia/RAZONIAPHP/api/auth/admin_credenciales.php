<?php
header('Content-Type: application/json');
require __DIR__ . '/../config/db.php';
/** @var mysqli $conn */

$input = json_decode(file_get_contents('php://input'), true);
$accion = $input['accion'] ?? '';

if ($accion === 'login') {
    $userVal = trim($input['user'] ?? '');
    $passVal = trim($input['pass'] ?? '');

    if (empty($userVal) || empty($passVal)) {
        echo json_encode(['ok' => false, 'msg' => 'Campos incompletos']);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM admin WHERE user=? AND pass=?");
    $stmt->bind_param("ss", $userVal, $passVal);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['ok' => true]);
    } else {
        echo json_encode(['ok' => false, 'msg' => 'Credenciales de administrador incorrectas']);
    }
    $stmt->close();
    exit;
}

if ($accion === 'update') {
    $nuevoUser = trim($input['nuevo_user'] ?? '');
    $nuevoPass = trim($input['nuevo_pass'] ?? '');

    if (empty($nuevoUser) || empty($nuevoPass)) {
        echo json_encode(['ok' => false, 'msg' => 'Los campos no pueden estar vacíos']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE admin SET user=?, pass=? WHERE id=1");
    $stmt->bind_param("ss", $nuevoUser, $nuevoPass);

    if ($stmt->execute()) {
        echo json_encode(['ok' => true]);
    } else {
        echo json_encode(['ok' => false, 'msg' => 'Error al actualizar en la BD']);
    }
    $stmt->close();
    exit;
}

$conn->close();
echo json_encode(['ok' => false, 'msg' => 'Acción no permitida']);
?>