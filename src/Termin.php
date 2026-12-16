<?php

declare(strict_types=1);

namespace Sternzeichenrechner\Mondphasen;

use DateTimeImmutable;

/** Eine Hauptphase mit ihrem Zeitpunkt in der gewählten Zeitzone. */
final class Termin
{
    public function __construct(
        public readonly Phase $phase,
        public readonly DateTimeImmutable $zeitpunkt,
    ) {
    }
}
