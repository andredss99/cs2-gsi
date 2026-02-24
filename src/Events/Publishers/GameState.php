<?php

namespace Gsi\Events\Publishers;

use Gsi\Models\Map;
use Gsi\Models\Player;
use Gsi\Events\EventManager;
use Monolog\Logger;

class GameState
{
    private array $last = [];

    private Map $map;
    private Player $player;

    private readonly ?Logger $logger;

    public function __construct(
        private readonly EventManager $eventManager
    ) {}

    public function createFromJson(string $rawJson): void
    {
        $data = json_decode($rawJson, true);

        if (empty($this->last)) {
            $this->logger->info('Criando objeto Map pela primeira vez', ['map' => $this->last['map']]);
            $this->map = new Map($data['map']);

            $this->logger->info('Criando objeto Player pela primeira vez', ['player' => $this->last['player']]);
            $this->player = new Player($data['player']);
        }

        /*if (!isset($this->map) && isset($data['map'])) {
            $this->logger->info('Criando objeto Map pela primeira vez', ['map' => $this->last['map']]);
            $this->map = new Map($data['map']);

            $this->eventManager->emit('map', $this->map->serialize());
        }

        if ($this->player === null && isset($this->last['player'])) {
            $this->logger->info('Criando objeto Player', [$this->last['player']]);
            $this->player = new Player($this->last['player']);

            $this->eventManager->emit('player', (array) $this->player->serialize());
        }*/
    }

    private function delta(array $data)
    {
        foreach ($data['previously'] as $changedItem => $data) {
            $this->last[$changedItem] = array_replace_recursive($this->last[$changedItem], $data[$changedItem]);
            $this->logger->info("Item alterado: $changedItem");
        }
    }
}