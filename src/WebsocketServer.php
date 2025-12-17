<?php

use Swoole\WebSocket\Server;

class WebsocketServer
{
    public function __construct(
        private Server $server
    ) {
        $this->server = new Swoole\WebSocket\Server('0.0.0.0', 9501);

        $this->server->on('open', function (Swoole\WebSocket\Server $server, $request) {
            echo "Connection opened with client-{$request->fd}\n\n";
        });

        $this->server->on('message', function (Swoole\WebSocket\Server $server, $frame) {
            echo "Message received from client-{$frame->fd}\n";
            echo "Message: {$frame->data}\n\n";
        });

        $this->server->on('close', function ($ser, $fd) {
            echo "Connection with client-{$fd} closed\n\n";
        });

        $this->server->on('request', function ($request, $response) {
            //TODO: Colocar a lógica do GameState aqui
        });

        $this->server->start();
    }

    public function push(string $data): void
    {
        foreach ($this->server->connections as $fd) {
            if ($this->server->isEstablished($fd)) {
                $this->server->push($fd, $data);
            }
        }
    }
}