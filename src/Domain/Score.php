<?php

namespace Gsi\Domain;

use JsonSerializable;

readonly class Score implements JsonSerializable
{
    public function __construct(
        private int $ct,
        private int $t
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

    public function jsonSerialize(): array
    {
        return [
            'ct' => $this->ct,
            't' => $this->t
        ];
    }
}
