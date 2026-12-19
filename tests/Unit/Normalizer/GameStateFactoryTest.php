<?php

use Gsi\Enums\{BombState, RoundPhase, MapPhase};
use Gsi\Normalizer\GameStateFactory;
use Gsi\Domain\{Bomb, GameState, Map, Round, Score};

describe('in menu', function () {
    $gameState = GameStateFactory::build(fixture('menu'));

    test('test build game state in menu', function () use ($gameState) {
        expect($gameState)->toBeInstanceOf(GameState::class)
            ->and($gameState->getMap())->toBeNull()
            ->and($gameState->getRound())->toBeNull()
            ->and($gameState->getScore())->toBeNull()
            ->and($gameState->getPreviously())->toBeNull()
            ->and($gameState->getAdded())->toBeNull();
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
        $previously = $data['previously'];

        expect($gameState)->toBeInstanceOf(GameState::class)
            ->and($gameState->getMap())->toBeInstanceOf(Map::class)
            ->and($gameState->getRound())->toBeNull()
            ->and($gameState->getScore())->toBeInstanceOf(Score::class)
            ->and($map->getName())->toEqual($data['map']['name'])
            ->and($map->getPhase())->toBeInstanceOf(MapPhase::class)
            ->and($map->getPhase()->value)->toEqual($data['map']['phase'])
            ->and($score->t())->toEqual($data['map']['team_ct']['score'])
            ->and($score->t())->toBeInt()
            ->and($score->ct())->toEqual($data['map']['team_t']['score'])
            ->and($score->ct())->toBeInt()
            ->and($gameState->getPreviously())->toBe($previously)
            ->and($gameState->getAdded())->toBeNull();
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
        $previously = $data['previously'];

        expect($gameState)->toBeInstanceOf(GameState::class)
            ->and($gameState->getMap())->toBeInstanceOf(Map::class)
            ->and($gameState->getRound())->toBeInstanceOf(Round::class)
            ->and($gameState->getScore())->toBeInstanceOf(Score::class)
            ->and($map->getName())->toEqual($data['map']['name'])
            ->and($map->getPhase())->toBeInstanceOf(MapPhase::class)
            ->and($map->getPhase()->value)->toEqual($data['map']['phase'])
            ->and($round->getCurrent())->toEqual((int) $data['map']['round'] + 1)
            ->and($round->getCurrent())->toBeInt()
            ->and($round->getPhase())->toBeInstanceOf(RoundPhase::class)
            ->and($round->getPhase()->value)->toEqual($data['round']['phase'])
            ->and($round->getCountdown())->toEqual($data['phase_countdowns']['phase_ends_in'])
            ->and($round->getCountdown())->toBeFloat()
            ->and($round->getBomb())->toBeInstanceOf(Bomb::class)
            ->and($round->getBomb()->getState())->toBeInstanceOf(BombState::class)
            ->and($round->getBomb()->getState()->value)->toEqual($data['bomb']['state'])
            ->and($round->getBomb()->getState()->value)->toBeIn([BombState::CARRIED->value, BombState::DROPPED->value])
            ->and($score->t())->toEqual($data['map']['team_ct']['score'])
            ->and($score->t())->toBeInt()
            ->and($score->ct())->toEqual($data['map']['team_t']['score'])
            ->and($score->ct())->toBeInt()
            ->and($gameState->getPreviously())->toBe($previously)
            ->and($gameState->getAdded())->toBeNull();
    });

    test('test serialize game state in round freezetime', function () use ($gameState) {
        expect($gameState->jsonSerialize())->toBeArray()
            ->and($gameState->jsonSerialize()['map'])->toBeArray()
            ->and($gameState->jsonSerialize()['map'])->not->toBeEmpty()
            ->and($gameState->jsonSerialize()['round'])->toBeArray()
            ->and($gameState->jsonSerialize()['round'])->not->toBeEmpty()
            ->and($gameState->jsonSerialize()['score'])->toBeArray()
            ->and($gameState->jsonSerialize()['score'])->not->toBeEmpty();
    });
});

describe('round live', function () {
    $data = fixture('map_live_round_live');
    $gameState = GameStateFactory::build($data);

    test('test build game state in round live', function () use ($gameState, $data) {
        $map = $gameState->getMap();
        $round = $gameState->getRound();
        $score = $gameState->getScore();
        $previously = $data['previously'];

        expect($gameState)->toBeInstanceOf(GameState::class)
            ->and($gameState->getMap())->toBeInstanceOf(Map::class)
            ->and($gameState->getRound())->toBeInstanceOf(Round::class)
            ->and($gameState->getScore())->toBeInstanceOf(Score::class)
            ->and($map->getName())->toEqual($data['map']['name'])
            ->and($map->getPhase())->toBeInstanceOf(MapPhase::class)
            ->and($map->getPhase()->value)->toEqual($data['map']['phase'])
            ->and($round->getCurrent())->toEqual((int) $data['map']['round'] + 1)
            ->and($round->getPhase())->toBeInstanceOf(RoundPhase::class)
            ->and($round->getPhase()->value)->toEqual($data['round']['phase'])
            ->and($round->getCountdown())->toEqual($data['phase_countdowns']['phase_ends_in'])
            ->and($round->getBomb())->toBeInstanceOf(Bomb::class)
            ->and($round->getBomb()->getState())->toBeInstanceOf(BombState::class)
            ->and($round->getBomb()->getState()->value)->toEqual($data['bomb']['state'])
            ->and($round->getBomb()->getState()->value)->toBeIn([BombState::CARRIED->value, BombState::DROPPED->value])
            ->and($score->t())->toEqual($data['map']['team_ct']['score'])
            ->and($score->t())->toBeInt()
            ->and($score->ct())->toEqual($data['map']['team_t']['score'])
            ->and($score->ct())->toBeInt()
            ->and($gameState->getPreviously())->toBe($previously)
            ->and($gameState->getAdded())->toBeNull();
    });

    test('test serialize game state in round freezetime', function () use ($gameState) {
        expect($gameState->jsonSerialize())->toBeArray()
            ->and($gameState->jsonSerialize()['map'])->toBeArray()
            ->and($gameState->jsonSerialize()['map'])->not->toBeEmpty()
            ->and($gameState->jsonSerialize()['round'])->toBeArray()
            ->and($gameState->jsonSerialize()['round'])->not->toBeEmpty()
            ->and($gameState->jsonSerialize()['score'])->toBeArray()
            ->and($gameState->jsonSerialize()['score'])->not->toBeEmpty();
    });
});

describe('round live bomb planted', function() {
    $data = fixture('map_live_round_bomb');
    $gameState = GameStateFactory::build($data);

    test('test build game state with correct bomb state', function () use ($gameState, $data) {
        $round = $gameState->getRound();
        $previously = $data['previously'];
        $added = $data['added'];

        expect($gameState)->toBeInstanceOf(GameState::class)
            ->and($round->getBomb()->getState())->toBeInstanceOf(BombState::class)
            ->and($round->getBomb()->getState()->value)->toEqual($data['bomb']['state'])
            ->and($round->getBomb()->getState()->value)->toEqual(BombState::PLANTED->value)
            ->and($gameState->getPreviously())->toBe($previously)
            ->and($gameState->getAdded())->toBe($added);
    });

    test('test serialize game state in round freezetime', function () use ($gameState) {
        expect($gameState->jsonSerialize())->toBeArray()
            ->and($gameState->jsonSerialize()['round'])->toBeArray()
            ->and($gameState->jsonSerialize()['round'])->not->toBeEmpty();
    });
});