<?php

use Gsi\Normalizer\GameStateFactory;
use Gsi\Domain\{GameState, Map, Round, Score};
use Gsi\Enums\MapPhase;

describe('in menu', function () {
    $gameState = GameStateFactory::build(fixture('menu'));

    test('test build game state in menu', function () use ($gameState) {
        expect($gameState)->toBeInstanceOf(GameState::class)
            ->and($gameState->getMap())->toBeNull()
            ->and($gameState->getRound())->toBeNull()
            ->and($gameState->getScore())->toBeNull();
    });

    test('test serialize game state in menu', function () use ($gameState) {
        expect($gameState->jsonSerialize())
            ->toBeArray()
            ->and($gameState->jsonSerialize()['map'])->toBeNull()
            ->and($gameState->jsonSerialize()['round'])->toBeNull()
            ->and($gameState->jsonSerialize()['score'])->toBeNull();
    });
});

describe('map warmup', function () {
    $data = fixture('map_warmup');
    $gameState = GameStateFactory::build($data);

    test('test build game state in warmup', function () use ($gameState, $data) {
        $map = $gameState->getMap();
        $score = $gameState->getScore();

        expect($gameState)->toBeInstanceOf(GameState::class)
            ->and($gameState->getMap())->toBeInstanceOf(Map::class)
            ->and($gameState->getRound())->toBeNull()
            ->and($gameState->getScore())->toBeInstanceOf(Score::class)
            ->and($map->getName())->toEqual($data['map']['name'])
            ->and($map->getPhase())->toBeInstanceOf(MapPhase::class)
            ->and($map->getPhase()->value)->toEqual($data['map']['phase'])
            ->and($score->t())->toEqual($data['map']['team_ct']['score'])
            ->and($score->ct())->toEqual($data['map']['team_t']['score']);
    });

    test('test serialize game state in warmup', function () use ($gameState) {
        expect($gameState->jsonSerialize())->toBeArray()
            ->and($gameState->jsonSerialize()['map'])->toBeArray()
            ->and($gameState->jsonSerialize()['round'])->toBeNull()
            ->and($gameState->jsonSerialize()['score'])->toBeArray();
    });
});

describe('round on freezetime', function () {
    $data = fixture('map_live_round_freezetime');
    $gameState = GameStateFactory::build($data);

    test('test build game state in round freezetime', function () use ($gameState, $data) {
        $map = $gameState->getMap();
        $round = $gameState->getRound();
        $score = $gameState->getScore();

        expect($gameState)->toBeInstanceOf(GameState::class)
            ->and($gameState->getMap())->toBeInstanceOf(Map::class)
            ->and($gameState->getRound())->toBeInstanceOf(Round::class)
            ->and($gameState->getScore())->toBeInstanceOf(Score::class)
            ->and($map->getName())->toEqual($data['map']['name'])
            ->and($map->getPhase())->toBeInstanceOf(MapPhase::class)
            ->and($map->getPhase()->value)->toEqual($data['map']['phase'])
            ->and($round->getCurrent())->toEqual($data['map']['round'])
            ->and($round->getPhase()->value)->toEqual($data['round']['phase'])
            ->and($round->getCountdown())->toEqual($data['phase_countdowns']['phase_ends_in'])
            ->and($round->getBomb())->toBeNull()
            ->and($score->t())->toEqual($data['map']['team_ct']['score'])
            ->and($score->ct())->toEqual($data['map']['team_t']['score']);
    });
});