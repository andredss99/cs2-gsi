<?php

use Gsi\Events\EventManager;
use Gsi\Events\Listeners\MapEvent;

it('attach listeners to a subject', function() {
    $eventManager = new EventManager();
    $mapEvent = new MapEvent();

    $eventManager->addListener('map', $mapEvent);

    expect($mapEvent)->toBeInstanceOf(MapEvent::class);
});