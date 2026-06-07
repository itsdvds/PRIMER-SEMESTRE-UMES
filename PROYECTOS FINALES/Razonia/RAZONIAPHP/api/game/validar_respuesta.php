<?php
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

$nivel = intval($input['nivel'] ?? 0);
$respuesta = trim($input['respuesta'] ?? '');

if($nivel < 1) {
    echo json_encode(['ok'=>false, 'msg'=>'Nivel inválido']);
    exit;
}

$nivelesFile = __DIR__ . '/../../data/niveles.json';
if(!file_exists($nivelesFile)) {
    echo json_encode(['ok'=>false, 'msg'=>'Archivo de niveles no encontrado']);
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
    echo json_encode(['ok'=>false, 'msg'=>'Nivel no encontrado']);
    exit;
}

if(!isset($_SESSION)) session_start();
if(!isset($_SESSION['pregunta_actual'])) {
    echo json_encode(['ok'=>false, 'msg'=>'No hay pregunta activa']);
    exit;
}

$preguntaActual = $_SESSION['pregunta_actual'];

$respuestaNormalizada = strtolower(trim($respuesta));

$respuestaCorrecta = false;
$explicacion = '';
foreach($niveEncontrado['preguntas'] as $p) {
    if(strtolower(trim($p['p'])) === $preguntaActual) {
        $respuestaCorrecta = (strtolower(trim($p['r'])) === $respuestaNormalizada);
        $explicacion = $p['exp'];
        break;
    }
}

if($respuestaCorrecta) {
    echo json_encode([
        'ok' => true,
        'correcto' => true,
        'exp' => $explicacion,
        'xpGanado' => 10
    ]);
} else {
    echo json_encode([
        'ok' => true,
        'correcto' => false,
        'msg' => 'Respuesta incorrecta'
    ]);
}
?>
