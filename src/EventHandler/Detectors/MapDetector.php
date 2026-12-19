<?php

namespace Gsi\EventHandler\Detectors;

use Gsi\Domain\GameState;
use Gsi\Enums\EventTypes;
use Gsi\Enums\MapPhase;
use Gsi\EventHandler\MatchEvent;

class MapDetector implements EventDetectorInterface
{
    public function detect(GameState $new, ?GameState $current): MatchEvent|null
    {
        if (isset($new->getPreviously()['map']['phase']) && $new->getMap()->getPhase() === MapPhase::GAMEOVER) {
            return new MatchEvent(EventTypes::GAME_OVER, $new, $current);
        }

        return null;
    }
}
