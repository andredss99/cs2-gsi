<?php

namespace Gsi\Enums;

enum RoundPhase: string
{
    use EnumValueFormatter;

    case LIVE = 'live';
    case FREEZETIME = 'freezetime';
    case BOMB = 'bomb';
    case OVER = 'over';
}
