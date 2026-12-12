# Counter-Strike 2 Game State Integration

**A PHP library for gathering real-time data from CS2 matches**

## What is this project?

This library receives the data that Counter-Strike 2 sends through **Game State Integration** (GSI), normalizes it into immutable domain objects and emits events such as "round started" or "bomb planted" that your code can listen to.

GSI is a CS2 feature that sends live match data to a server over HTTP, from the current round to how many bullets are left in each player's magazine. It is what allows tournament productions to make an entire arena react to the match in real time, with custom HUDs, lights and even pyrotechnics.

There are GSI implementations in other languages (see the [Valve Developer Community list](https://developer.valvesoftware.com/wiki/Counter-Strike:_Global_Offensive_Game_State_Integration#Third-party_libraries)), but I couldn't find one in PHP. Runtimes like Swoole and FrankenPHP keep the process alive between requests, which makes PHP a good fit for tracking a match as it happens, and that is what this library is built for.

> **Status:** early development. See [Events](#events) for what is currently supported.

## Architecture

The library is designed for long-running, asynchronous runtimes such as **Swoole** and **FrankenPHP**. It works in conventional servers too, but its purpose is to follow the flow of data in real time.

The flow is a pipeline:

1. `GameStateManager` receives the raw JSON sent by the game.
2. `GameStateFactory` normalizes the payload into the library's immutable domain objects (`GameState`, `Map`, `Round`, `Bomb`, `Score`). It is the only place that knows the CS2 payload format.
3. The manager keeps the previous `GameState`. With the new and the previous state in hand, it delegates the comparison to its **detectors**. Each detector is responsible for a single game event and returns a `MatchEvent` when that transition happened, or `null` otherwise.
4. Detected events are dispatched through a [PSR-14](https://www.php-fig.org/psr/psr-14/) event dispatcher. The library ships its own implementation (`EventDispatcher` and `ListenerProvider`), but any `Psr\EventDispatcher\EventDispatcherInterface` can be used.
5. **Listeners** react to the events. A listener can be any `callable`: a closure (inline or stored in a variable), an invokable class (`__invoke`), an `[$object, 'method']` pair or a first-class callable.

Each `MatchEvent` carries the new state (and the previous one), so listeners never need to query the manager.

```mermaid
flowchart LR
    A[CS2 game] -- "POST (JSON)" --> B[GameStateManager]
    B --> C[GameStateFactory]
    C --> D[(GameState previous / new)]
    D --> E[Event detectors]
    E -- MatchEvent --> F[PSR-14 EventDispatcher]
    F --> G[ListenerProvider]
    G --> H[Your listeners]
```

### Design notes

- **Immutable domain.** Previous and new states can be compared safely, and no listener can alter them.
- **One detector per event.** If a single payload carries both the end of a round and a bomb explosion, two detectors each emit one event. Detectors run in registration order, and so do the dispatched events.
- **First payload.** There is no previous state on the first payload, so detectors receive `null` as the previous state.
- **Listeners are registered per event type.** `ListenerProvider::on()` takes an `EventTypes` case (for example `EventTypes::ROUND_STARTED`).
- **Stateful by design.** The manager holds the last known state in memory. In PHP-FPM, where every request starts from scratch, that state is lost between requests. Run the manager inside a long-lived process.

## Events

Each event is identified by a case of the `EventTypes` enum and is produced by a detector.

| Event | Detector | Status |
| --- | --- | --- |
| `ROUND_STARTED` | `RoundStarted` | Available |
| `ROUND_OVER` | - | Planned |
| `BOMB_PLANTING` | - | Planned |
| `BOMB_PLANTED` | - | Planned |
| `BOMB_DEFUSING` | - | Planned |
| `BOMB_DEFUSED` | - | Planned |
| `BOMB_EXPLODED` | - | Planned |

The planned cases already exist in the enum, so listeners can be registered for them, but nothing emits them until their detectors are implemented. See [Custom detectors](#custom-detectors) if you want to write one.

## Requirements

- PHP 8.2 or higher
- `psr/event-dispatcher`
- `psr/log`

## Installation

```bash
composer require andredss99/cs2-gsi
```

## Usage

### 1. Tell CS2 where to send the data

Create `gamestate_integration_myhud.cfg` in `<CS2 install dir>/game/csgo/cfg/`:

```
"My HUD"
{
    "uri"       "http://127.0.0.1:3000/gsi"
    "timeout"   "5.0"
    "buffer"    "0.1"
    "throttle"  "0.1"
    "heartbeat" "10.0"
    "data"
    {
        "provider"          "1"
        "map"               "1"
        "round"             "1"
        "phase_countdowns"  "1"
        "player_id"         "1"
    }
}
```

### 2. Wire the manager, detectors and listeners

```php
<?php

use Gsi\Enums\EventTypes;
use Gsi\EventHandler\Detectors\RoundStarted;
use Gsi\EventHandler\EventDispatcher;
use Gsi\EventHandler\Listener\ListenerProvider;
use Gsi\EventHandler\MatchEvent;
use Gsi\GameStateManager;

// Listeners are plain callables registered per event type.
$listeners = new ListenerProvider();

// A closure...
$listeners->on(EventTypes::ROUND_STARTED, function (MatchEvent $event): void {
    $round = $event->newState->getRound();

    echo "Round {$round->getCurrent()} started" . PHP_EOL;
});

// ...or an invokable class.
final class LogRoundStarted
{
    public function __invoke(MatchEvent $event): void
    {
        // $event->newState is the new GameState, $event->currentState the previous one
    }
}

$listeners->on(EventTypes::ROUND_STARTED, new LogRoundStarted());

// Detectors decide which state transitions become events.
$manager = new GameStateManager(new EventDispatcher($listeners));
$manager->addDetector(new RoundStarted());

// Feed it the raw JSON body of the POST that CS2 sends.
$manager->handlePayload($rawJson);
```

A complete, runnable version of this flow lives in [`tests/Feature/GameStateIntegrationTest.php`](tests/Feature/GameStateIntegrationTest.php).

### 3. Receive the payloads

Inside any long-running HTTP server, forward the request body to the manager and answer quickly, since CS2 waits for the response:

```php
// Swoole example (HTTP route only)
$server->on('request', function ($request, $response) use ($manager) {
    if ($request->server['request_uri'] === '/gsi' && $request->getMethod() === 'POST') {
        $manager->handlePayload($request->getContent());
    }

    $response->status(200);
    $response->end();
});
```

### Custom detectors

Implement `EventDetectorInterface` and register it with `addDetector()` (or `setDetectors()`). Return a `MatchEvent` when the transition happened and `null` otherwise:

```php
interface EventDetectorInterface
{
    public function detect(GameState $new, ?GameState $current): MatchEvent|null;
}
```

Here `$current` is the last known state (`null` on the first payload) and `$new` is the state that was just received.

### Logging

The manager accepts an optional PSR-3 logger as its second constructor argument. Payloads arrive several times per second, so log them at `debug` level.

## Normalized state

Each `GameState` serializes to the following structure:

```json
{
  "map":   { "name": "de_dust2", "phase": "live" },
  "round": {
    "current": 12,
    "phase": "Bomb",
    "countdown": 38.0,
    "bomb": { "state": "Planted" }
  },
  "score": { "ct": 6, "t": 5 }
}
```

## Development

```bash
composer install
composer test                 # Pest
composer code:review          # PHPStan
composer code:style:analyse   # PHPCS (PSR-12)
composer code:style:fix       # PHPCBF
```

The same checks run on every push and pull request through GitHub Actions.

## License

Apache-2.0