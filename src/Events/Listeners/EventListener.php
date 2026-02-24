<?php

namespace Gsi\Events\Listeners;
use Gsi\WebsocketServer;
use Swoole\WebSocket\Server;

abstract class EventListener
{
    public function __construct(
//        protected WebsocketServer $server
    ) {}

    public function update(string $eventType, array $data) {
        echo json_encode([$eventType => $data]);
    }
}