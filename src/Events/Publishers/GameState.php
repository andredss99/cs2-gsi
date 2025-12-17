<?php

namespace Gsi\Events\Publishers;

use Gsi\Events\GameStateEventManager;

class GameState
{
    public function __construct(
        private GameStateEventManager $eventManager
    ) {}

    public function process(string $rawJson): void
    {

    }
}