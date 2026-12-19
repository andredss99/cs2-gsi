<?php

namespace Gsi\EventHandler\Dispatcher;

use Gsi\Enums\EventTypes;
use Gsi\EventHandler\MatchEvent;
use Psr\EventDispatcher\ListenerProviderInterface;

class ListenerProvider implements ListenerProviderInterface
{
    private array $listeners = [];

    /**
     * @param array<EventTypes> $eventTypes
     */
    public function on(array $eventTypes, callable $listener): void
    {
        foreach (array_unique($eventTypes, SORT_REGULAR) as $key => $eventType) {
            if (!($eventType instanceof EventTypes)) {
                continue;
            }
            $this->listeners[$eventType->name][] = $listener;
        }
    }

    /**
     * @param MatchEvent $event
     * @return array<callable>
     */
    public function getListenersForEvent(object $event): iterable
    {
        return $this->listeners[$event->type->name] ?? [];
    }
}
