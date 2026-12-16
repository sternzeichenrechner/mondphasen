<?php

declare(strict_types=1);

namespace Sternzeichenrechner\Mondphasen;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use InvalidArgumentException;
use OutOfRangeException;

/**
 * Mondphasen von 2020 bis 2035 aus einer festen Tabelle, ohne Netzzugriff.
 *
 * Die Zeitzone entscheidet, auf welchen Kalendertag ein Termin fällt.
 */
final class Mondphasen
{
    public const ERSTES_JAHR = 2020;
    public const LETZTES_JAHR = 2035;

    private const KUERZEL = [
        'N' => Phase::Neumond,
        'E' => Phase::ErstesViertel,
        'V' => Phase::Vollmond,
        'L' => Phase::LetztesViertel,
    ];

    private readonly DateTimeZone $zone;

    /** @var list<Termin>|null */
    private ?array $termine = null;

    public function __construct(DateTimeZone|string $zone = 'Europe/Berlin')
    {
        $this->zone = is_string($zone) ? new DateTimeZone($zone) : $zone;
    }

    /**
     * Alle Hauptphasen eines Kalenderjahres.
     *
     * @return list<Termin>
     */
    public function imJahr(int $jahr, ?Phase $nur = null): array
    {
        $this->pruefeJahr($jahr);

        return $this->filtere(
            fn (Termin $t): bool => (int) $t->zeitpunkt->format('Y') === $jahr && ($nur === null || $t->phase === $nur)
        );
    }

    /**
     * Alle Hauptphasen eines Monats.
     *
     * @return list<Termin>
     */
    public function imMonat(int $jahr, int $monat): array
    {
        $this->pruefeJahr($jahr);
        if ($monat < 1 || $monat > 12) {
            throw new InvalidArgumentException('Der Monat liegt zwischen 1 und 12.');
        }
        $schluessel = sprintf('%04d-%02d', $jahr, $monat);

        return $this->filtere(fn (Termin $t): bool => $t->zeitpunkt->format('Y-m') === $schluessel);
    }

    /**
     * Phase eines Kalendertags. Fällt eine Hauptphase auf den Tag, gibt die Methode sie zurück,
     * sonst den Abschnitt dazwischen.
     */
    public function amTag(DateTimeInterface|string $tag): Phase
    {
        $datum = $this->alsDatum($tag);
        $davor = null;
        foreach ($this->alle() as $termin) {
            $terminDatum = $termin->zeitpunkt->format('Y-m-d');
            if ($terminDatum === $datum) {
                return $termin->phase;
            }
            if ($terminDatum > $datum) {
                break;
            }
            $davor = $termin;
        }

        // Vor dem ersten Termin der Tabelle (Erstes Viertel am 3. Januar 2020) nimmt der Mond als Sichel zu.
        return $davor === null ? Phase::ZunehmendeSichel : $davor->phase->danach();
    }

    /** Nächster Termin einer Hauptphase ab einem Zeitpunkt, null nach dem Ende der Tabelle. */
    public function naechster(Phase $phase, ?DateTimeInterface $ab = null): ?Termin
    {
        if (!$phase->istHauptphase()) {
            throw new InvalidArgumentException('Termine gibt es für Neumond, Erstes Viertel, Vollmond und Letztes Viertel.');
        }
        $ab = $ab ?? new DateTimeImmutable('now');
        $this->pruefeJahr((int) $ab->format('Y'));
        foreach ($this->alle() as $termin) {
            if ($termin->phase === $phase && $termin->zeitpunkt >= $ab) {
                return $termin;
            }
        }

        return null;
    }

    /** @return list<Termin> */
    private function alle(): array
    {
        if ($this->termine === null) {
            $utc = new DateTimeZone('UTC');
            $this->termine = [];
            foreach (require __DIR__ . '/../data/phasen.php' as $jahr => $eintraege) {
                foreach ($eintraege as [$kuerzel, $zeit]) {
                    $zeitpunkt = new DateTimeImmutable($jahr . '-' . $zeit . ':00', $utc);
                    $this->termine[] = new Termin(self::KUERZEL[$kuerzel], $zeitpunkt->setTimezone($this->zone));
                }
            }
        }

        return $this->termine;
    }

    /**
     * @param callable(Termin): bool $bedingung
     * @return list<Termin>
     */
    private function filtere(callable $bedingung): array
    {
        return array_values(array_filter($this->alle(), $bedingung));
    }

    private function alsDatum(DateTimeInterface|string $tag): string
    {
        if (is_string($tag)) {
            $geprueft = DateTimeImmutable::createFromFormat('!Y-m-d', $tag, $this->zone);
            if ($geprueft === false || $geprueft->format('Y-m-d') !== $tag) {
                throw new InvalidArgumentException('Erwartet wird ein Datum im Format JJJJ-MM-TT.');
            }
            $datum = $tag;
        } else {
            $datum = DateTimeImmutable::createFromInterface($tag)->setTimezone($this->zone)->format('Y-m-d');
        }
        $this->pruefeJahr((int) substr($datum, 0, 4));

        return $datum;
    }

    private function pruefeJahr(int $jahr): void
    {
        if ($jahr < self::ERSTES_JAHR || $jahr > self::LETZTES_JAHR) {
            throw new OutOfRangeException(sprintf(
                'Die Tabelle reicht von %d bis %d.',
                self::ERSTES_JAHR,
                self::LETZTES_JAHR
            ));
        }
    }
}
