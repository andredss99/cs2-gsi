<?php

namespace Gsi\EventHandler\Detectors;

use Gsi\Domain\{GameState, Bomb};
use Gsi\Enums\{BombState, EventTypes};
use Gsi\EventHandler\MatchEvent;

class BombDetector implements EventDetectorInterface {
    public function detect(GameState $new, ?GameState $current): ?MatchEvent
    {
        if (
            $new?->getRound()?->getBomb()?->getState() !== $current?->getRound()?->getBomb()?->getState() &&
            $new->getRound()->getBomb() instanceof Bomb
        ) {
            return match($new->getRound()->getBomb()->getState()) {
                BombState::PLANTING => new MatchEvent(EventTypes::BOMB_PLANTING, $new, $current),
                BombState::PLANTED => new MatchEvent(EventTypes::BOMB_PLANTED, $new, $current),
                BombState::DEFUSING => new MatchEvent(EventTypes::BOMB_DEFUSING, $new, $current),
                BombState::DEFUSED => new MatchEvent(EventTypes::BOMB_DEFUSED, $new, $current),
                default => null
            };
        }

        return null;
    }
}