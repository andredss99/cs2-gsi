<?php

namespace Gsi\Enums;

enum EventTypes
{
    case ROUND_STARTED;
    case ROUND_OVER;
    case BOMB_PLANTING;
    case BOMB_PLANTED;
    case BOMB_DEFUSING;
    case BOMB_DEFUSED;
    case BOMB_EXPLODED;
}
