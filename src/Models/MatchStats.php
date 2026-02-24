<?php

namespace Gsi\Models;

class MatchStats extends BaseModel
{
    private int $kills;
    private int $deaths;
    private int $assists;

    public function __construct(array $data)
    {
        $this->kills = $data['kills'];
        $this->deaths = $data['deaths'];
        $this->assists = $data['assists'];
    }
}