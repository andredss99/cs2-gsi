<?php

namespace Gsi;

use Gsi\Domain\GameState;
use Gsi\EventHandler\{Detectors\EventDetectorInterface, MatchEvent};
use Gsi\Normalizer\GameStateFactory;
use JsonException;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;
use SplObjectStorage;

class GameStateManager
{
    private ?GameState $currentState = null;
    private SplObjectStorage $detectors;

    public function __construct(
        private readonly EventDispatcherInterface $dispatcher,
        private readonly ?LoggerInterface $logger = null
    ) {
        $this->detectors = new SplObjectStorage();
    }

    public function handlePayload(string $rawJson): void
    {
        try {
            $data = json_decode($rawJson, true, flags: JSON_THROW_ON_ERROR);

            if (!is_array($data)) {
                throw new JsonException('Payload is not a JSON object');
            }

            //Awaiting match start
            if (!isset($data['map'])) {
                return;
            }
        } catch (JsonException $e) {
            $this->logger?->error('Error decoding payload: ' . $e->getMessage());
            return;
        }

        $newState = GameStateFactory::build($data);
        $events = [];

        /** @var EventDetectorInterface $detector */
        foreach ($this->detectors as $detector) {
            $event = $detector->detect($newState, $this->currentState);

            if ($event instanceof MatchEvent) {
                $events[] = $event;
            }
        }

        /**
         * @var MatchEvent $event
         */
        foreach ($events as $event) {
            $event = $this->dispatcher->dispatch($event);
        }

        $this->currentState = $newState;
    }

    public function getCurrentState(): ?GameState
    {
        return $this->currentState;
    }

    public function addDetector(EventDetectorInterface $detector): self
    {
        $this->detectors->offsetSet($detector);
        return $this;
    }

    public function removeDetector(EventDetectorInterface $detector): self
    {
        $this->detectors->offsetUnset($detector);
        return $this;
    }

    /**
     * @param array<EventDetectorInterface> $detectors
     */
    public function setDetectors(array $detectors): self
    {
        $this->clearDetectors();
        array_walk($detectors, function ($detector) {
            $this->addDetector($detector);
        });

        return $this;
    }

    public function clearDetectors(): self
    {
        $this->detectors = new SplObjectStorage();

        return $this;
    }
}
