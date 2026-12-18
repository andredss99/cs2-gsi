<?php

namespace Gsi\Domain;

use Gsi\Enums\BombState;
use JsonSerializable;

readonly class Bomb implements JsonSerializable
{
    public function __construct(
        private BombState $state,
        private ?float $countdown
    ) {
    }

    public function getState(): BombState
    {
        return $this->state;
    }

    public function getCountdown(): ?float
    {
        return $this->countdown;
    }

    public function jsonSerialize(): array
    {
        return [
            'state' => $this->state->value
        ];
    }
}
