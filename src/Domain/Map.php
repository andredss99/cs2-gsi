<?php

namespace Gsi\Domain;

use Gsi\Enums\MapPhase;
use JsonSerializable;

readonly class Map implements JsonSerializable
{
    public function __construct(
        private string $name,
        private MapPhase $phase,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPhase(): MapPhase
    {
        return $this->phase;
    }

    public function jsonSerialize(): array
    {
        return [
            'name' => $this->name,
            'phase' => $this->phase->formatted()
        ];
    }
}
