<?php

use Gsi\Domain\GameState;
use Gsi\Enums\EventTypes;
use Gsi\EventHandler\EventDispatcher;
use Gsi\EventHandler\Listener\ListenerProvider;
use Gsi\EventHandler\MatchEvent;
use Gsi\Normalizer\GameStateFactory;

test('the event is returned when dispatched', function () {
    $gameState = GameStateFactory::build(fixture('map_warmup'));
    $listenerProvider = new ListenerProvider();
    $listenerProvider->on([EventTypes::BOMB_EXPLODED], fn() => true);

    $dispatcher = new EventDispatcher($listenerProvider);
    $event = new MatchEvent(EventTypes::BOMB_EXPLODED, $gameState, null);

    expect($dispatcher->dispatch($event))->toBeObject()
        ->and($dispatcher->dispatch($event))->toEqual($event);
});

test('executes listeners when their related event is dispatched', function () {
    $gameState = GameStateFactory::build(fixture('map_warmup'));

    $listenerSpy = new class {
        public ?MatchEvent $receivedEvent = null;

        public function __invoke(MatchEvent $event): void
        {
            $this->receivedEvent = $event;
        }
    };

    $listenerProvider = new ListenerProvider();
    $listenerProvider->on([EventTypes::BOMB_EXPLODED], $listenerSpy);

    $dispatcher = new EventDispatcher($listenerProvider);
    $event = new MatchEvent(EventTypes::BOMB_EXPLODED, $gameState, null);

    expect($listenerSpy->receivedEvent)->toBeNull()
        ->and($dispatcher->dispatch($event))->toEqual($event)
        ->and($listenerSpy->receivedEvent)->toEqual($event);
});
