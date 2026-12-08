<?php

namespace Gsi\EventHandler;

use Gsi\Enums\EventTypes;

final readonly class MatchEvent
{
    public function __construct(
        public EventTypes $type
    ) {
    }
}
