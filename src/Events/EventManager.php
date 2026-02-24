<?php

namespace Gsi\Events;

use ArrayObject;
use Gsi\Events\Listeners\EventListener;
use Gsi\Events\Listeners\HurtEvent;
use Gsi\Events\Listeners\MapEvent;

class EventManager
{
    private array $listeners;

    public function __construct()
    {
        $this->listeners = [];
    }

    public function addListener(string $eventType, EventListener $listener): void
    {
        $listenerSearch = false;

        if (!empty($this->listeners[$eventType])) {
            $listenerSearch = array_search($listener, $this->listeners[$eventType], true);
        }

        if ($listenerSearch === false) {
            $this->listeners[$eventType][] = $listener;
        }
    }

    public function removeListener(string $eventType, EventListener $listener): void
    {
        $listenerIndex = array_search($listener, $this->listeners[$eventType], true);

        if ($listenerIndex !== false) {
            unset($this->listeners[$eventType][$listenerIndex]);
        }
    }

    public function emit(string $eventType, array $data): void
    {
        if (!isset($this->listeners[$eventType])) {
            return;
        }

        foreach ($this->listeners[$eventType] as $listener) {
            $listener->update($eventType, $data);
        }
    }
}