<?php

namespace Gsi\Enums;

enum BombState: string
{
    use EnumValueFormatter;

    case PLANTING = 'planting';
    case PLANTED = 'planted';
    case DEFUSING = 'defusing';
    case DEFUSED = 'defused';
    case EXPLODED = 'exploded';
    case CARRIED = 'carried';
    case DROPPED = 'dropped';
}
