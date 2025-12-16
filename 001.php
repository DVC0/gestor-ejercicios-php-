<?php
declare(strict_types=1);

$estudiantes = [
    "Ana"    => [8, 7, 9],
    "Luis"   => [5, 6, 4],
    "María"  => [10, 9, 10],
    "Carlos" => [6, 6, 6]
];

function calcularPromedio(array $notas): float {
    if (count($notas) === 0) return 0.0;
    return array_sum($notas) / count($notas);
}

$aprobados = 0;
$suspendidos = 0;

$mejorEstudiante = "";
$mejorPromedio = -INF;

echo "=== Gestor de notas ===\n\n";

foreach ($estudiantes as $nombre => $notas) {
    $promedio = calcularPromedio($notas);
    $estado = ($promedio >= 6.0) ? "Aprobado" : "Suspenso";

    if ($estado === "Aprobado") $aprobados++;
    else $suspendidos++;

    if ($promedio > $mejorPromedio) {
        $mejorPromedio = $promedio;
        $mejorEstudiante = $nombre;
    }

    echo "Estudiante: {$nombre}\n";
    echo "Promedio: " . number_format($promedio, 2, '.', '') . "\n";
    echo "Estado: {$estado}\n";
    echo "------------------------\n";
}

echo "\nResumen:\n";
echo "Aprobados: {$aprobados}\n";
echo "Suspendidos: {$suspendidos}\n";
echo "Mejor promedio: {$mejorEstudiante} (" . number_format($mejorPromedio, 2, '.', '') . ")\n";
