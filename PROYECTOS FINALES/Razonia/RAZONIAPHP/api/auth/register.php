<?php
header('Content-Type: application/json');
require __DIR__ . '/../config/db.php';

/** @var mysqli $conn */

$input = json_decode(file_get_contents('php://input'), true);

$carnee = trim($input['carnee'] ?? '');
$email = trim($input['email'] ?? '');
$nombre = trim($input['nombre'] ?? '');
$user = trim($input['user'] ?? '');
$pass = trim($input['pass'] ?? '');

if (empty($carnee) || empty($email) || empty($nombre) || empty($user) || empty($pass)) {
    echo json_encode([
        'ok' => false,
        'msg' => 'Campos vacíos'
    ]);
    exit;
}
if (!preg_match('/^202[0-9]0[0-9]{4}$/', $carnee)) {

    echo json_encode([

        'ok' => false,

        'msg' => 'El carneé debe ser institucional'

    ]);

    exit;

}

if (!preg_match('/^[a-zA-Z0-9._%+-]+@umes\.edu\.gt$/', $email)) {
    echo json_encode([
        'ok' => false,
        'msg' => 'Debe utilizar un correo institucional'
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM usuarios WHERE user = ?");
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        'ok' => false,
        'msg' => 'Usuario ya existe'
    ]);
    $stmt->close();
    exit;
}
$stmt->close();

$stmt = $conn->prepare("
    INSERT INTO usuarios (nombre, user, pass)
    VALUES (?, ?, ?)
");

$stmt->bind_param("sss", $nombre, $user, $pass);

if ($stmt->execute()) {
    echo json_encode([
        'ok' => true,
        'msg' => 'Registro exitoso'
    ]);
} else {
    echo json_encode([
        'ok' => false,
        'msg' => 'Error al registrar: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
