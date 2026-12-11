<?php

use Gsi\Enums\BombState;
use Gsi\Enums\EventTypes;
use Gsi\Enums\RoundPhase;
use Gsi\EventHandler\Detectors\RoundStarted;
use Gsi\EventHandler\EventDispatcher;
use Gsi\EventHandler\Listener\ListenerProvider;
use Gsi\EventHandler\MatchEvent;
use Gsi\GameStateManager;
use Monolog\Logger;

it('dispatches a round started event to the corresponding listeners', function () {
    $listenerProvider = new ListenerProvider();
    $received = [];

    $listenerProvider->on(EventTypes::ROUND_STARTED, function($event) use (&$received) {
        /** @var MatchEvent $event */

        $received = [
            'round' => $event->newState->getRound()->jsonSerialize()
        ];
    });

    $dispatcher = new EventDispatcher($listenerProvider);
    $roundStartedDetector = new RoundStarted();

    $manager = new GameStateManager($dispatcher);
    $manager->addDetector($roundStartedDetector);

    $manager->handlePayload(rawFixture('map_live_round_freezetime'));
    $manager->handlePayload(rawFixture('map_live_round_live'));

    expect($received)->toBe([
        'round' => [
            'current' => 0,
            'phase' => RoundPhase::LIVE->formatted(),
            'countdown' => 134.9,
            'bomb' => [
                'state' => BombState::CARRIED->formatted()
            ]
        ]
    ]);
});
