<?php
header('Content-Type: application/json');
require __DIR__ . '/../config/db.php';
/** @var mysqli $conn */

$input = json_decode(file_get_contents('php://input'), true);

$user = trim($input['user'] ?? '');

if (empty($user) || strtolower($user) === 'umes') {
    echo json_encode([
        'ok' => false,
        'msg' => 'Acceso no autorizado'
    ]);
    exit;
}

$xp = (int)($input['xp'] ?? 0);
$nivel = (int)($input['nivel'] ?? 1);
$vidas = (int)($input['vidas'] ?? 3);

$boosters = $input['boosters'] ?? [];

$pista = (int)($boosters['pista'] ?? 0);
$resolver = (int)($boosters['resolver'] ?? 0);
$vida = (int)($boosters['vida'] ?? 0);
$doblexp = (int)($boosters['doblexp'] ?? 0);
$saltar = (int)($boosters['saltar'] ?? 0);

$stmt = $conn->prepare("
    UPDATE usuarios
    SET
    xp=?,
    nivel=?,
    vidas=?,
    pista=?,
    resolver=?,
    vida=?,
    doblexp=?,
    saltar=?
    WHERE user=?
");

$stmt->bind_param(
    "iiiiiiiis",
    $xp,
    $nivel,
    $vidas,
    $pista,
    $resolver,
    $vida,
    $doblexp,
    $saltar,
    $user
);

$ok = $stmt->execute();

echo json_encode([
    'ok' => $ok
]);

$stmt->close();
$conn->close();
?>
