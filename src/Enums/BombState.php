<?php

namespace Gsi\Enums;

enum BombState: string
{
    use EnumValueFormatter;

    case Planting = 'planting';
    case Planted = 'planted';
    case Defusing = 'defusing';
    case Defused = 'defused';
    case Exploded = 'exploded';
    case Carried = 'carried';
    case Dropped = 'dropped';
}
