<?php

namespace Gsi\Domain;

use Gsi\Enums\RoundPhase;
use JsonSerializable;

readonly class Round implements JsonSerializable
{
    public function __construct(
        private int $current,
        private RoundPhase $phase,
        private float $countdown,
        private ?Bomb $bomb
    ) {
    }

    public function getCurrent(): int
    {
        return $this->current;
    }

    public function getPhase(): RoundPhase
    {
        return $this->phase;
    }

    public function getCountdown(): float
    {
        return $this->countdown;
    }

    public function getBomb(): ?Bomb
    {
        return $this->bomb;
    }

    public function jsonSerialize(): array
    {
        return [
            'current' => $this->current,
            'phase' => $this->phase->value,
            'countdown' => $this->countdown,
            'bomb' => $this->bomb?->jsonSerialize() ?? null
        ];
    }
}
