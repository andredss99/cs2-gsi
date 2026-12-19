<?php

use Gsi\Domain\{Bomb, GameState, Map, Round, Score};
use Gsi\Enums\{BombState, MapPhase, RoundPhase};
use Gsi\EventHandler\Detectors\EventDetectorInterface;
use Gsi\EventHandler\Detectors\RoundDetector;
use Gsi\EventHandler\MatchEvent;
use Gsi\Normalizer\GameStateFactory;

it('detects a ROUND_STARTED event', function () {
    $detector = new RoundDetector();

    $currentState = GameStateFactory::build(fixture('map_warmup'));
    $newState = GameStateFactory::build(fixture('map_live_round_freezetime'));

    expect($detector)->toBeInstanceOf(EventDetectorInterface::class)
        ->and($detector->detect($newState, $currentState))->toBeNull();

    $newState = GameStateFactory::build(fixture('map_live_round_live'));

    expect($detector->detect($newState, $currentState))->toBeInstanceOf(MatchEvent::class);

    $currentState = GameStateFactory::build(fixture('map_live_round_freezetime'));;
    $newState = new GameState(
        new Map('de_dust2', MapPhase::LIVE),
        new Round(1, RoundPhase::LIVE, 84.6, new Bomb(BombState::CARRIED, null)),
        new Score(0, 0),
        previously: ['round' => ['phase' => 'freezetime']]
    );

    expect($detector->detect($newState, $currentState))->toBeInstanceOf(MatchEvent::class)
        ->and($detector->detect($newState, null))->toBeInstanceOf(MatchEvent::class);
});
