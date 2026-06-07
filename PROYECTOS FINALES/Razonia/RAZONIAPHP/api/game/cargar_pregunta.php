<?php
session_start();
header('Content-Type: application/json');

$nivel = intval($_GET['nivel'] ?? $_POST['nivel'] ?? 0);

if($nivel < 1 || $nivel > 120) {
    echo json_encode(['ok'=>false, 'error'=>'Nivel inválido']);
    exit;
}

$nivelesFile = __DIR__ . '/../../data/niveles.json';
if(!file_exists($nivelesFile)) {
    echo json_encode(['ok'=>false, 'error'=>'Archivo de niveles no encontrado']);
    exit;
}

$niveles = json_decode(file_get_contents($nivelesFile), true);

$niveEncontrado = null;
foreach($niveles as $n) {
    if($n['nivel'] == $nivel) {
        $niveEncontrado = $n;
        break;
    }
}

if(!$niveEncontrado) {
    echo json_encode(['ok'=>false, 'error'=>'Nivel no encontrado']);
    exit;
}

$preguntas = $niveEncontrado['preguntas'];
$pregunta = $preguntas[array_rand($preguntas)];

$_SESSION['pregunta_actual'] = $pregunta['p'];
$_SESSION['respuesta_actual'] = $pregunta['r'];
$_SESSION['nivel_actual'] = $nivel;

echo json_encode([
    'ok' => true,
    'pregunta' => $pregunta['p'],
    'respuesta' => $pregunta['r'],
    'explicacion' => $pregunta['exp'] ?? '',
    'pista' => $pregunta['pista'] ?? ''
]);

?>
