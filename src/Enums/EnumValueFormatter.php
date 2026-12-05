<?php

namespace Gsi\Enums;

trait EnumValueFormatter
{
    public function formatted(): string
    {
        return ucfirst($this->value);
    }
}
