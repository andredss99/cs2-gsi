<?php

namespace Gsi\Enums;

enum RoundPhase: string
{
    use EnumValueFormatter;

    case Live = 'live';
    case Freezetime = 'freezetime';
    case Bomb = 'bomb';
    case Over = 'over';
}
