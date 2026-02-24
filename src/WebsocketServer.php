<?php

namespace Gsi;

use Gsi\Events\Publishers\GameState;
use Swoole\Http\Request;
use Swoole\Http\Response;
use Swoole\WebSocket\Frame;
use Swoole\WebSocket\Server;

class WebsocketServer
{
    private Server $server;

    public function __construct(
        private string $host,
        private int $port
    ) {}

    public function initialize()
    {
        $this->server = new Server($this->host, $this->port);

        $this->server->on('open', function (Server $server, Request $request) {
            echo "Connection opened with client-{$request->fd}\n\n";
        });

        $this->server->on('message', function (Server $server, Frame $frame) {
            echo "Message received from client-{$frame->fd}\n";
            echo "Message: {$frame->data}\n\n";
        });

        $this->server->on('close', function (Server $server, int $fd) {
            echo "Connection with client-{$fd} closed\n\n";
        });

        $this->server->on('request', function (Request $request, Response $response) {
//            GameState::process($request->getContent());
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