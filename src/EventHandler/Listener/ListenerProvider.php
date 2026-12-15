<?php

namespace Gsi\EventHandler\Listener;

use Gsi\Enums\EventTypes;
use Gsi\EventHandler\MatchEvent;
use Psr\EventDispatcher\ListenerProviderInterface;

class ListenerProvider implements ListenerProviderInterface
{
    private array $listeners = [];

    public function on(EventTypes $eventType, callable $listener): void
    {
        $this->listeners[$eventType->name][] = $listener;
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
