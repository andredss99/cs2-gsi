<?php

namespace Gsi\Models;

class Player extends BaseModel
{
    private readonly string $steamId;
    private readonly string $name;
    private int $health;
    private bool $armor;
    private bool $helmet;
    private int $money;
    private string $weapon;
    private int $ammoClip;
    private int $ammoReserve;

    private MatchStats $matchStats;
    private PlayerState $state;

    public function __construct(array $data)
    {
        $this->steamId = $data['steamid'];
        $this->name = $data['name'];
        $this->health = $data['state']['health'];
        $this->armor = $data['state']['armor'] ?? false;
        $this->helmet = $data['state']['helmet'] ?? false;
        $this->money = $data['state']['money'];

        $this->matchStats = new MatchStats($data['match_stats']);
        $this->state = new PlayerState($data['state']);

        $data['weapons'] = array_filter(
            $data['weapons'],
            function($array) {
                return $array['state'] == 'active';
            }
        );

        $data['weapons'] = array_values($data['weapons'])[0];

        $this->weapon = $data['weapons']['name'];
        $this->ammoClip = $data['weapons']['ammo_clip'] ?? 0;
        $this->ammoReserve = $data['weapons']['ammo_reserve'] ?? 0;
    }
}