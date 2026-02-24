<?php

namespace Gsi\Events\Listeners;

use Gsi\Events\Listeners\EventListener;

class KillEvent extends EventListener
{
    public function update(string $eventType, array $data)
    {
        $this->server->push(json_encode($data));
    }
}