<?php

declare(strict_types=1);

namespace Sternzeichenrechner\Mondphasen;

enum Phase: string
{
    case Neumond = 'neumond';
    case ZunehmendeSichel = 'zunehmende-sichel';
    case ErstesViertel = 'erstes-viertel';
    case ZunehmenderMond = 'zunehmender-mond';
    case Vollmond = 'vollmond';
    case AbnehmenderMond = 'abnehmender-mond';
    case LetztesViertel = 'letztes-viertel';
    case AbnehmendeSichel = 'abnehmende-sichel';

    /** Deutscher Name für die Anzeige. */
    public function deutsch(): string
    {
        return match ($this) {
            self::Neumond => 'Neumond',
            self::ZunehmendeSichel => 'Zunehmende Sichel',
            self::ErstesViertel => 'Erstes Viertel',
            self::ZunehmenderMond => 'Zunehmender Mond',
            self::Vollmond => 'Vollmond',
            self::AbnehmenderMond => 'Abnehmender Mond',
            self::LetztesViertel => 'Letztes Viertel',
            self::AbnehmendeSichel => 'Abnehmende Sichel',
        };
    }

    /** Wahr für Neumond, Erstes Viertel, Vollmond und Letztes Viertel. */
    public function istHauptphase(): bool
    {
        return in_array($this, [self::Neumond, self::ErstesViertel, self::Vollmond, self::LetztesViertel], true);
    }

    /** Der Abschnitt, der auf eine Hauptphase folgt. */
    public function danach(): self
    {
        return match ($this) {
            self::Neumond => self::ZunehmendeSichel,
            self::ErstesViertel => self::ZunehmenderMond,
            self::Vollmond => self::AbnehmenderMond,
            self::LetztesViertel => self::AbnehmendeSichel,
            default => $this,
        };
    }
}
