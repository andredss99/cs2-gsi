<?php

namespace Gsi\Enums;

enum MapPhase: string
{
    use EnumValueFormatter;

    case LIVE = 'live';
    case WARMUP = 'warmup';
    case INTERMISSION = 'intermission';
    case GAMEOVER = 'gameover';
}
