<?php

namespace Gsi\EventHandler;

use Gsi\Domain\GameState;
use Gsi\Enums\EventTypes;

final readonly class MatchEvent
{
    public function __construct(
        public EventTypes $type,
        public GameState $newState,
        public ?GameState $currentState = null
    ) {
    }
}
