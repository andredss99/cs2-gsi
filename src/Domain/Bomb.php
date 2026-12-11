<?php

namespace Gsi\Domain;

use Gsi\Enums\BombState;
use JsonSerializable;

readonly class Bomb implements JsonSerializable
{
    public function __construct(
        private BombState $state
    ) {
    }

    public function getState(): BombState
    {
        return $this->state;
    }

    public function jsonSerialize(): array
    {
        return [
            'state' => $this->state->formatted()
        ];
    }
}
