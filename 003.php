<?php
declare(strict_types=1);

$texto = "PHP no está muerto… solo sigue trabajando silenciosamente en el 80% de Internet";

function toLower(string $s): string {
    // mb_strtolower es mejor para acentos/ñ; si no está disponible, usa strtolower.
    return function_exists('mb_strtolower') ? mb_strtolower($s, 'UTF-8') : strtolower($s);
}

function strLen(string $s): int {
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}

echo "=== Analizador de texto ===\n\n";

$textoMinus = toLower($texto);

// Normaliza: deja letras/números/% y convierte el resto en espacios
$normalizado = preg_replace('/[^\p{L}\p{N}%]+/u', ' ', $textoMinus) ?? $textoMinus;

// Separa en palabras y filtra vacíos
$palabras = preg_split('/\s+/u', trim($normalizado)) ?: [];
$palabras = array_values(array_filter($palabras, fn($w) => $w !== ""));

// Ignora palabras de menos de 3 letras
$palabrasFiltradas = array_values(array_filter($palabras, fn($w) => strLen($w) >= 3));

echo "Texto en minúsculas:\n{$textoMinus}\n\n";
echo "Número de palabras (>= 3 letras): " . count($palabrasFiltradas) . "\n\n";

if (count($palabrasFiltradas) === 0) {
    echo "No hay palabras válidas para analizar.\n";
    exit;
}

$conteo = array_count_values($palabrasFiltradas);

// Palabras repetidas (>1)
$repetidas = array_filter($conteo, fn($n) => $n > 1);

echo "Palabras que aparecen más de una vez:\n";
if (count($repetidas) === 0) {
    echo "- (Ninguna)\n";
} else {
    // Orden opcional por frecuencia desc
    arsort($repetidas);
    foreach ($repetidas as $palabra => $veces) {
        echo "- {$palabra}: {$veces}\n";
    }
}

// Palabra más repetida (si hay empate, muestra una de ellas)
arsort($conteo);
$palabraMasRepetida = array_key_first($conteo);
$maxVeces = $conteo[$palabraMasRepetida];

echo "\nPalabra más repetida: {$palabraMasRepetida} ({$maxVeces})\n";
