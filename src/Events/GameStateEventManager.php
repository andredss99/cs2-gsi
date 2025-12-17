<?php

namespace Gsi\Events;

use ArrayObject;
use Gsi\Events\Listeners\EventListener;

class GameStateEventManager
{
    private array $listeners;
    public function __construct()
    {
        $this->listeners = new ArrayObject();
    }

    public function addListener(string $eventType, EventListener $listener)
    {

    }

    public function removeListener(string $eventType, EventListener $listener)
    {

    }

    public function emite(string $eventType)
    {

    }
}