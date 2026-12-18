<?php

namespace Gsi\Domain;

use JsonSerializable;

readonly class Score implements JsonSerializable
{
    public function __construct(
        private int $ct,
        private int $t,
        private array $winHistory = []
    ) {
    }

    public function ct(): int
    {
        return $this->ct;
    }

    public function t(): int
    {
        return $this->t;
    }

    public function getWinHistory(): array
    {
        return $this->winHistory;
    }

    public function jsonSerialize(): array
    {
        return [
            'ct' => $this->ct,
            't' => $this->t,
            'winHistory' => $this->winHistory
        ];
    }
}
