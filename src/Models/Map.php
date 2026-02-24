<?php

namespace Gsi\Models;

class Map extends BaseModel
{
    private readonly string $mode;
    private readonly string $name;
    private string $phase;
    private int $round;
    private int $scoreCt;
    private int $scoreT;

    private Team $teamT;
    private Team $teamCt;

    public function __construct(array $data)
    {
        $this->mode = $data['mode'];
        $this->name = $data['name'];
        $this->phase = $data['phase'];
        $this->round = $data['round'];
        $this->scoreCt = $data['team_ct']['score'];
        $this->scoreT = $data['team_t']['score'];

        $this->teamT = new Team($data['team_t']);
        $this->teamCt = new Team($data['team_ct']);
    }
}