<?php
header('Content-Type: application/json');
require __DIR__ . '/../config/db.php';

$result = $conn->query("
    SELECT user, xp, nivel
    FROM usuarios
    WHERE LOWER(user) != 'umes'
    ORDER BY xp DESC
    LIMIT 50
");

$ranking = [];

if ($result) {
    while($row = $result->fetch_assoc()){
        $ranking[] = [
            'user'  => $row['user'],
            'xp'    => (int)$row['xp'],
            'nivel' => (int)$row['nivel']
        ];
    }
}

echo json_encode($ranking);

$conn->close();
?>