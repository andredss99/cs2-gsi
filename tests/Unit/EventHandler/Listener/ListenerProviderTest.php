<?php

use Gsi\Enums\EventTypes;
use Gsi\EventHandler\Dispatcher\ListenerProvider;
use Gsi\EventHandler\MatchEvent;
use Gsi\Normalizer\GameStateFactory;

beforeEach(function() {
    $this->provider = new ListenerProvider();
});

test('get listeners for event', function (EventTypes $eventType) {
    $gameState = GameStateFactory::build(fixture('map_warmup'));
    $event = new MatchEvent($eventType, $gameState, null);

    expect($this->provider->getListenersForEvent($event))->toBeArray()
        ->and($this->provider->getListenersForEvent($event))->toBeEmpty();

    $this->provider->on([$eventType], fn() => true);

    expect($this->provider->getListenersForEvent($event))->toBeArray()
        ->and($this->provider->getListenersForEvent($event))->toHaveLength(1)
        ->and($this->provider->getListenersForEvent($event))->each->toBeCallable();
})->with([
    EventTypes::ROUND_STARTED,
    EventTypes::ROUND_OVER,
    EventTypes::BOMB_PLANTING,
    EventTypes::BOMB_PLANTED,
    EventTypes::BOMB_DEFUSING,
    EventTypes::BOMB_DEFUSED,
    EventTypes::BOMB_EXPLODED,
]);
