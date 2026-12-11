<?php

use Gsi\Domain\GameState;
use Gsi\Enums\EventTypes;
use Gsi\EventHandler\Detectors\EventDetectorInterface;
use Gsi\EventHandler\MatchEvent;
use Gsi\GameStateManager;
use Gsi\Normalizer\GameStateFactory;
use Monolog\Handler\TestHandler;
use Monolog\Logger;
use Psr\EventDispatcher\EventDispatcherInterface;

final class SpyDispatcher implements EventDispatcherInterface {
    public array $events = [];

    public function dispatch(object $event)
    {
        $this->events[] = $event;
        return $event;
    }
}

final class FakeDetector implements EventDetectorInterface {
    public array $calls = [];

    public function __construct(
        private ?MatchEvent $eventToReturn = null
    ) {
    }

    public function detect(GameState $new, ?GameState $current): MatchEvent|null
    {
        $this->calls[] = [$current, $new];
        return $this->eventToReturn;
    }
}

beforeEach(function () {
    $this->dispatcher = new SpyDispatcher();
    $this->logs = new TestHandler();
    $this->manager = new GameStateManager(
        $this->dispatcher,
        new Logger('test', [$this->logs])
    );
});

it('stops processing when receiving invalid JSON', function() {
    $gameState = GameStateFactory::build(fixture('map_warmup'));
    $detector = new FakeDetector(new MatchEvent(EventTypes::ROUND_STARTED, $gameState, null));

    $this->manager->addDetector($detector);
    $this->manager->handlePayload('"{"provider": {"');

    expect($detector->calls)->toBeEmpty()
        ->and($this->dispatcher->events)->toBeEmpty()
        ->and($this->logs->hasErrorThatContains('Error decoding payload'))->toBeTrue();
});

it('ignores valid JSON that is not an object', function() {
    $gameState = GameStateFactory::build(fixture('map_warmup'));
    $detector = new FakeDetector(new MatchEvent(EventTypes::ROUND_STARTED, $gameState, null));

    $this->manager->addDetector($detector);
    $this->manager->handlePayload('"provider"');

    expect($detector->calls)->toBeEmpty()
        ->and($this->dispatcher->events)->toBeEmpty()
        ->and($this->logs->hasErrorThatContains('Payload is not a JSON object'))->toBeTrue();
});

it('passes null for the current state when receiving the first valid payload', function() {
    $gameState = GameStateFactory::build(fixture('map_warmup'));
    $detector = new FakeDetector(new MatchEvent(EventTypes::ROUND_STARTED, $gameState, null));

    $this->manager->addDetector($detector);
    $this->manager->handlePayload(rawFixture('map_warmup'));

    expect($detector->calls)->toBeArray()
        ->and($detector->calls)->toHaveLength(1)
        ->and($detector->calls[0])->toHaveLength(2)
        ->and($detector->calls[0][0])->toBeNull()
        ->and($detector->calls[0][1])->toBeInstanceOf(GameState::class);
});

it('passes the previous state on subsequent payloads', function () {
    $gameState = GameStateFactory::build(fixture('map_warmup'));
    $detector = new FakeDetector(new MatchEvent(EventTypes::ROUND_STARTED, $gameState, null));

    $this->manager->addDetector($detector);
    $this->manager->handlePayload(rawFixture('map_warmup'));
    $this->manager->handlePayload(rawFixture('map_live_round_freezetime'));

    expect($detector->calls)->toBeArray()
        ->and($detector->calls)->toHaveLength(2)
        ->and($detector->calls[0][1])->toEqual($detector->calls[1][0]);
});

it('maintains last valid state as current when receiving an invalid payload', function () {
    $gameState = GameStateFactory::build(fixture('map_warmup'));
    $detector = new FakeDetector(new MatchEvent(EventTypes::ROUND_STARTED, $gameState, null));

    $this->manager->addDetector($detector);
    $this->manager->handlePayload(rawFixture('map_warmup'));
    $this->manager->handlePayload('"invalid: {"payload", "');
    $this->manager->handlePayload(rawFixture('map_live_round_freezetime'));

    expect($detector->calls)->toBeArray()
        ->and($detector->calls)->toHaveLength(2)
        ->and($detector->calls[0][1])->toEqual($detector->calls[1][0]);
});

it('dispatches detected events in the order their detectors were set an skips nulls', function () {
    $gameState = GameStateFactory::build(fixture('map_warmup'));
    $roundStartedEvent = new MatchEvent(EventTypes::ROUND_STARTED, $gameState, null);
    $bombPlantedEvent = new MatchEvent(EventTypes::BOMB_PLANTED, $gameState, null);

    $detectors = [
        new FakeDetector($roundStartedEvent),
        new FakeDetector(null),
        new FakeDetector($bombPlantedEvent)
    ];

    $this->manager->setDetectors($detectors);
    $this->manager->handlePayload(rawFixture('map_warmup'));

    expect($this->dispatcher->events)->toBeArray()
        ->and($this->dispatcher->events)->toHaveLength(2)
        ->and($this->dispatcher->events[0])->toEqual($roundStartedEvent)
        ->and($this->dispatcher->events[1])->toEqual($bombPlantedEvent);
});

it('does not register the same detector twice', function () {
    $gameState = GameStateFactory::build(fixture('map_warmup'));
    $detector = new FakeDetector(new MatchEvent(EventTypes::ROUND_STARTED, $gameState, null));

    $this->manager->addDetector($detector);
    $this->manager->addDetector($detector);

    $this->manager->handlePayload(rawFixture('map_warmup'));

    expect($detector->calls)->toBeArray()
        ->and($detector->calls)->toHaveLength(1);
});

it('stops calling a removed detector', function () {
    $gameState = GameStateFactory::build(fixture('map_warmup'));
    $roundStartedDetector = new FakeDetector(new MatchEvent(EventTypes::ROUND_STARTED, $gameState, null));
    $bombPlantedDetector = new FakeDetector(new MatchEvent(EventTypes::BOMB_PLANTED, $gameState, null));

    $this->manager->setDetectors([
        $roundStartedDetector,
        $bombPlantedDetector
    ]);

    $this->manager->handlePayload(rawFixture('map_live_round_live'));

    expect($roundStartedDetector->calls)->toBeArray()
        ->and($roundStartedDetector->calls[0])->toHaveLength(2)
        ->and($bombPlantedDetector->calls)->toBeArray()
        ->and($bombPlantedDetector->calls[0])->toHaveLength(2);

    $this->manager->removeDetector($roundStartedDetector);

    $this->manager->handlePayload(rawFixture('map_live_round_live'));

    expect($roundStartedDetector->calls)->toBeArray()
        ->and($roundStartedDetector->calls)->toHaveLength(1)
        ->and($roundStartedDetector->calls[0])->toHaveLength(2)
        ->and($bombPlantedDetector->calls)->toBeArray()
        ->and($bombPlantedDetector->calls)->toHaveLength(2)
        ->and($bombPlantedDetector->calls[0])->toHaveLength(2)
        ->and($bombPlantedDetector->calls[1])->toHaveLength(2);
});
