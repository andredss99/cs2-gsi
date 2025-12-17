<?php

namespace Gsi\Events\Listeners;
use Swoole\WebSocket\Server;

abstract class EventListener
{
    public function __construct(
        private Server $server
    ) {}

    public abstract function update(string $eventType, object $data);
}