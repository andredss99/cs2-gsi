<?php

namespace Gsi\Normalizer;

use Gsi\Domain\Bomb;
use Gsi\Domain\GameState;
use Gsi\Domain\Map;
use Gsi\Domain\Round;
use Gsi\Domain\Score;
use Gsi\Enums\BombState;
use Gsi\Enums\MapPhase;
use Gsi\Enums\RoundPhase;

class GameStateFactory
{
    public static function build(array $data): GameState
    {
        $map = null;
        $score = null;
        $round = null;
        $bomb = null;

        if (isset($data['map'])) {
            $roundWins = self::normalizeRoundWins($data['map']['round_wins'] ?? []);

            $map = new Map($data['map']['name'], MapPhase::from($data['map']['phase']));
            $score = new Score(
                $data['map']['team_ct']['score'],
                $data['map']['team_t']['score'],
                $roundWins
            );
        }

        if (isset($data['bomb'])) {
            $bomb = new Bomb(
                BombState::from($data['bomb']['state']),
                $data['bomb']['countdown'] ?? null
            );
        }

        if (isset($data['round'])) {
            $round = new Round(
                (int) $data['map']['round'] + 1,
                RoundPhase::from($data['round']['phase']),
                (float) $data['phase_countdowns']['phase_ends_in'],
                $bomb
            );
        }

        return new GameState($map, $round, $score, $data['previously'] ?? null, $data['added'] ?? null);
    }

    private static function normalizeRoundWins(array $roundWins): array
    {
        array_walk($roundWins, function (string &$winnerInformation) {
            $winnerInformation = explode('_', $winnerInformation);

            $winnerInformation = [
                'winner' => $winnerInformation[0],
                'by' => $winnerInformation[2]
            ];
        });

        return $roundWins;
    }
}
