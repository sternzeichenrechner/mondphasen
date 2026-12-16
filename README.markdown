# Mondphasen für PHP

Neumond, Erstes Viertel, Vollmond und Letztes Viertel von 2020 bis 2035 mit Uhrzeit, dazu die Phase jedes Kalendertags. Das Paket liest eine feste Tabelle mit 792 Terminen. Es fragt keinen Dienst ab und braucht kein weiteres Paket.

Auf Packagist steht das Paket noch nicht. Bis dahin installierst du es direkt aus diesem Repository:

```
composer config repositories.mondphasen vcs https://github.com/sternzeichenrechner/mondphasen
composer require sternzeichenrechner/mondphasen
```

## Phase eines Tages

```php
use Sternzeichenrechner\Mondphasen\Mondphasen;
use Sternzeichenrechner\Mondphasen\Phase;

$mond = new Mondphasen();                       // Europe/Berlin
$phase = $mond->amTag('2027-01-22');            // Phase::Vollmond
echo $phase->deutsch();                         // Vollmond
echo $mond->amTag('2027-01-23')->deutsch();     // Abnehmender Mond
```

Fällt eine Hauptphase auf den Tag, bekommst du sie zurück. An allen anderen Tagen ist es der Abschnitt dazwischen: zunehmende Sichel, zunehmender Mond, abnehmender Mond oder abnehmende Sichel.

## Termine

```php
foreach ($mond->imJahr(2027, Phase::Vollmond) as $termin) {
    echo $termin->zeitpunkt->format('d.m.Y H:i'), "\n";   // 22.01.2027 13:17
}

$mond->imMonat(2027, 8);                // alle Hauptphasen im August 2027
$mond->naechster(Phase::Neumond);       // nächster Neumond ab jetzt
```

`zeitpunkt` ist ein `DateTimeImmutable` in deiner Zeitzone.

## Zeitzone

Der Vollmond vom April 2027 fällt in Deutschland auf den 21., in New York auf den 20. Gib deshalb die Zone an, für die dein Kalender gilt:

```php
$mond = new Mondphasen('America/New_York');
```

## Genauigkeit

Die Zeitpunkte stehen in Weltzeit in `data/phasen.php`, die Sekunden sind abgeschnitten. Im Vergleich mit den Tabellen des US Naval Observatory für dieselben 16 Jahre stimmen 563 der 792 Termine auf die Minute überein, die übrigen 229 liegen eine Minute früher. Vor 2020 und nach 2035 wirft das Paket eine `OutOfRangeException`.

## Prüfen

```
php tests/run.php
```

## Lizenz und Herkunft

Code und Tabelle stehen unter der MIT-Lizenz. Die Termine stammen aus derselben Rechnung wie der [Mondkalender 2027](https://sternzeichenrechner.de/mondkalender-2027) von [Sternzeichenrechner.de](https://sternzeichenrechner.de/). Wie sie funktioniert, steht in der [Methodik](https://sternzeichenrechner.de/methodik).

Fehler gefunden? Öffne ein Issue oder schreib eine Mail an support@sternzeichenrechner.de.

## English

Moon phases from 2020 to 2035 for PHP 8.1 and later: dates and times of the four principal phases in any time zone, and the phase of each calendar day. Fixed table, no network access, no dependencies. Method names are German: `amTag` (phase on a day), `imJahr` (events in a year), `imMonat` (events in a month), `naechster` (next event).
