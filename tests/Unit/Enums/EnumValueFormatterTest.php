<?php

use Gsi\Enums\{BombState, MapPhase, RoundPhase};

it('formats an enum value first character to uppercase', function($enum) {
    expect($enum::cases())
        ->each(function ($enumCase) {
            $enumCase->formatted()->toBe(ucfirst($enumCase->value->value));
        });
})->with([
    BombState::class,
    MapPhase::class,
    RoundPhase::class
]);
