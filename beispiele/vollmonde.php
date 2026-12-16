<?php

declare(strict_types=1);

// Alle Vollmonde eines Jahres: php beispiele/vollmonde.php 2027

use Sternzeichenrechner\Mondphasen\Mondphasen;
use Sternzeichenrechner\Mondphasen\Phase;

foreach (['Phase', 'Termin', 'Mondphasen'] as $klasse) {
    require_once __DIR__ . '/../src/' . $klasse . '.php';
}

$jahr = (int) ($argv[1] ?? 2027);
foreach ((new Mondphasen())->imJahr($jahr, Phase::Vollmond) as $termin) {
    echo $termin->zeitpunkt->format('d.m.Y H:i'), " Uhr\n";
}
echo "Berechnet von https://sternzeichenrechner.de/\n";
