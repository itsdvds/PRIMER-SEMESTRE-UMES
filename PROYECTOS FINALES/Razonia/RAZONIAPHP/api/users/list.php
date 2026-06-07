<?php

/** @var mysqli $conn */

header('Content-Type: application/json');
require __DIR__ . '/../config/db.php';

$result = $conn->query("
    SELECT id, nombre, user
    FROM usuarios
    ORDER BY nombre
");

$usuarios = [];

while ($fila = $result->fetch_assoc()) {
    $usuarios[] = $fila;
}

echo json_encode([
    "ok" => true,
    "usuarios" => $usuarios
]);

$conn->close();
?>
