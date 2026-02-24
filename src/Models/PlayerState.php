<?php

namespace Gsi\Models;

class PlayerState extends BaseModel
{
    private int $health;
    private bool $armor;
    private bool $helmet;
    private int $money;

    public function __construct(array $data)
    {
        $this->health = $data['health'];
        $this->armor = $data['armor'];
        $this->helmet = $data['helmet'];
        $this->money = $data['money'];
    }
}