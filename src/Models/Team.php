<?php

namespace Gsi\Models;

class Team extends BaseModel
{
    private int $score;

    public function __construct(array $data) {
        $this->score = $data['score'];
    }
}