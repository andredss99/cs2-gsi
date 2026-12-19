<?php

namespace Gsi\EventHandler;

use Gsi\Domain\GameState;
use Gsi\Enums\EventTypes;
use JsonSerializable;

final readonly class MatchEvent implements JsonSerializable
{
    public function __construct(
        public EventTypes $type,
        public GameState $newState,
        public ?GameState $currentState = null
    ) {
    }

    public function jsonSerialize(): array
    {
        return [
            'type' => 'event',
            'name' => $this->type->nameForPayload(),
            'data' => $this->newState->jsonSerialize()
        ];
    }
}
