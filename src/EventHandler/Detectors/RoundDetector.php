<?php

namespace Gsi\EventHandler\Detectors;

use Gsi\Domain\GameState;
use Gsi\Domain\Round;
use Gsi\Enums\EventTypes;
use Gsi\Enums\RoundPhase;
use Gsi\EventHandler\Detectors\EventDetectorInterface;
use Gsi\EventHandler\MatchEvent;

class RoundDetector implements EventDetectorInterface
{
    public function detect(GameState $new, ?GameState $current): MatchEvent|null
    {
        if (
            (is_null($current) && $new->getRound() instanceof Round) ||
            (isset($new->getPreviously()['round']['phase']))
        ) {
            return match ($new->getRound()->getPhase()) {
                RoundPhase::LIVE => new MatchEvent(EventTypes::ROUND_STARTED, $new, $current),
                RoundPhase::OVER => new MatchEvent(EventTypes::ROUND_OVER, $new, $current),
                RoundPhase::FREEZETIME => new MatchEvent(EventTypes::FREEZETIME_STARTED, $new, $current),
                default => null
            };
        }

        return null;
    }
}
