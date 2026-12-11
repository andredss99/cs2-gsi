<?php

namespace Gsi\EventHandler\Detectors;

use Gsi\Domain\GameState;
use Gsi\EventHandler\MatchEvent;

interface EventDetectorInterface
{
    public function detect(GameState $new, ?GameState $current): MatchEvent|null;
}
