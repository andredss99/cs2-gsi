<?php

namespace Gsi\Enums;

enum EventTypes
{
    case FREEZETIME_STARTED;
    case ROUND_STARTED;
    case ROUND_OVER;

    case BOMB_PLANTING;
    case BOMB_PLANTED;
    case BOMB_DEFUSING;
    case BOMB_DEFUSED;
    case BOMB_EXPLODED;

    case GAME_OVER;

    public function nameForPayload(): string
    {
        return $this->subject() . '.' . $this->action();
    }

    public function subject(): string
    {
        return strtolower(
            explode('_', $this->name)[0]
        );
    }

    public function action(): string
    {
        return strtolower(
            explode('_', $this->name)[1]
        );
    }
}
