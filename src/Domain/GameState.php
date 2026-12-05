<?php

namespace Gsi\Domain;

use JsonSerializable;

readonly class GameState implements JsonSerializable
{
    public function __construct(
        private ?Map $map,
        private ?Round $round,
        private ?Score $score
    ) {
    }

    public function getMap(): ?Map
    {
        return $this->map;
    }

    public function getRound(): ?Round
    {
        return $this->round;
    }

    public function getScore(): ?Score
    {
        return $this->score;
    }

    public function jsonSerialize(): array
    {
        return [
            'map' => ($this->map) ? $this->map->jsonSerialize() : null,
            'round' => ($this->round) ? $this->round->jsonSerialize() : null,
            'score' => ($this->score) ? $this->score->jsonSerialize() : null
        ];
    }
}
