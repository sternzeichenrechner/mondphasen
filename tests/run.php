<?php

declare(strict_types=1);

// Prüfungen ohne Zusatzpaket: php tests/run.php

use Sternzeichenrechner\Mondphasen\Mondphasen;
use Sternzeichenrechner\Mondphasen\Phase;

foreach (['Phase', 'Termin', 'Mondphasen'] as $klasse) {
    require_once __DIR__ . '/../src/' . $klasse . '.php';
}

$anzahl = 0;
$fehler = 0;
$pruefe = function (string $was, mixed $ist, mixed $soll) use (&$anzahl, &$fehler): void {
    $anzahl++;
    if ($ist !== $soll) {
        $fehler++;
        fwrite(STDERR, "FEHLER $was: " . var_export($ist, true) . ' statt ' . var_export($soll, true) . "\n");
    }
};
$wirft = function (string $was, string $klasse, callable $f) use ($pruefe): void {
    try {
        $f();
        $pruefe($was, 'keine Ausnahme', $klasse);
    } catch (Throwable $e) {
        $pruefe($was, $e::class, $klasse);
    }
};

$mond = new Mondphasen();

$pruefe('Vollmonde 2027', count($mond->imJahr(2027, Phase::Vollmond)), 12);
$pruefe('Neumonde 2027', count($mond->imJahr(2027, Phase::Neumond)), 13);
$pruefe('erster Vollmond 2027', $mond->imJahr(2027, Phase::Vollmond)[0]->zeitpunkt->format('Y-m-d H:i T'), '2027-01-22 13:17 CET');
$pruefe('Neumond August 2027', $mond->imMonat(2027, 8)[0]->zeitpunkt->format('Y-m-d H:i T'), '2027-08-02 12:05 CEST');
$pruefe('Vollmondtag', $mond->amTag('2027-01-22'), Phase::Vollmond);
$pruefe('Tag danach', $mond->amTag('2027-01-23'), Phase::AbnehmenderMond);
$pruefe('Tag davor', $mond->amTag('2027-01-21'), Phase::ZunehmenderMond);
$pruefe('nach Neumond', $mond->amTag('2027-01-08'), Phase::ZunehmendeSichel);
$pruefe('nach Letztem Viertel', $mond->amTag('2027-01-30'), Phase::AbnehmendeSichel);
$pruefe('erster Tag', $mond->amTag('2020-01-01'), Phase::ZunehmendeSichel);
$pruefe('letzter Tag', $mond->amTag('2035-12-31'), Phase::ZunehmendeSichel);
$pruefe('Uhrzeit als Objekt', $mond->amTag(new DateTimeImmutable('2027-04-20 22:30 UTC')), Phase::Vollmond);
$pruefe('Zeitzone verschiebt den Tag', (new Mondphasen('America/New_York'))->amTag('2027-04-20'), Phase::Vollmond);
$pruefe('gleicher Tag in Berlin', $mond->amTag('2027-04-20'), Phase::ZunehmenderMond);
$naechster = $mond->naechster(Phase::Vollmond, new DateTimeImmutable('2027-12-01'));
$pruefe('nächster Vollmond', $naechster?->zeitpunkt->format('Y-m-d H:i'), '2027-12-13 17:08');
$pruefe('Ende der Tabelle', $mond->naechster(Phase::Vollmond, new DateTimeImmutable('2035-12-31')), null);
$pruefe('Name', Phase::Vollmond->deutsch(), 'Vollmond');

// Jede Hauptphase folgt auf die vorige, der Abstand liegt zwischen 6 und 9 Tagen.
$reihe = [];
for ($jahr = Mondphasen::ERSTES_JAHR; $jahr <= Mondphasen::LETZTES_JAHR; $jahr++) {
    $reihe = array_merge($reihe, (new Mondphasen('UTC'))->imJahr($jahr));
}
$pruefe('Zahl der Termine', count($reihe), 792);
$folge = [Phase::Neumond, Phase::ErstesViertel, Phase::Vollmond, Phase::LetztesViertel];
$stimmt = true;
for ($i = 1; $i < count($reihe); $i++) {
    $tage = ($reihe[$i]->zeitpunkt->getTimestamp() - $reihe[$i - 1]->zeitpunkt->getTimestamp()) / 86400;
    $soll = $folge[(array_search($reihe[$i - 1]->phase, $folge, true) + 1) % 4];
    $stimmt = $stimmt && $reihe[$i]->phase === $soll && $tage > 6 && $tage < 9;
}
$pruefe('Reihenfolge und Abstand', $stimmt, true);

$wirft('Jahr vor der Tabelle', OutOfRangeException::class, fn () => $mond->imJahr(2019));
$wirft('falsches Datum', InvalidArgumentException::class, fn () => $mond->amTag('2027-02-30'));
$wirft('kein Termin für Sichel', InvalidArgumentException::class, fn () => $mond->naechster(Phase::ZunehmendeSichel));

echo $fehler === 0 ? "$anzahl Prüfungen bestanden\n" : "$fehler von $anzahl Prüfungen fehlgeschlagen\n";
exit($fehler === 0 ? 0 : 1);
