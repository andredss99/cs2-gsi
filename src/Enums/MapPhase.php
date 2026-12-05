<?php

namespace Gsi\Enums;

enum MapPhase: string
{
    use EnumValueFormatter;

    case Live = 'live';
    case Warmup = 'warmup';
}
