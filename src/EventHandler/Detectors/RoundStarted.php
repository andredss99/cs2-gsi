<?php

namespace Gsi\EventHandler\Detectors;

use Gsi\Domain\GameState;
use Gsi\Domain\Round;
use Gsi\Enums\EventTypes;
use Gsi\Enums\RoundPhase;
use Gsi\EventHandler\Detectors\EventDetectorInterface;
use Gsi\EventHandler\MatchEvent;

class RoundStarted implements EventDetectorInterface
{
    public function detect(GameState $new, ?GameState $current): MatchEvent|null
    {
        if (is_null($current)) {
            if ($new->getRound() instanceof Round && $new->getRound()->getPhase() === RoundPhase::LIVE) {
                return new MatchEvent(EventTypes::ROUND_STARTED, $new, $current);
            }
        }

        if (
            isset($new->getPreviously()['round']['phase']) &&
            $new->getRound()?->getPhase() === RoundPhase::LIVE
        ) {
            return new MatchEvent(EventTypes::ROUND_STARTED, $new, $current);
        }

        return null;
    }
}
