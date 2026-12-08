<?php

namespace Gsi;

use ArrayObject;
use Gsi\Domain\GameState;
use Gsi\EventHandler\{Detectors\EventDetectorInterface, EventDispatcher, MatchEvent};
use Gsi\Normalizer\GameStateFactory;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;

class GameStateManager
{
    private GameState $currentState;
    private ArrayObject $detectors;
    private EventDispatcherInterface $dispatcher;
    private LoggerInterface $logger;

    public function __construct(EventDispatcherInterface $dispatcher)
    {
        $this->dispatcher = $dispatcher;

        $logPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'gsi-lib.log';
        $this->logger = new Logger('gsi-lib')
            ->pushHandler(new StreamHandler($logPath))
            ->pushHandler(new StreamHandler('php://stdout'));
    }

    public function handlePayload(string $rawJson): void
    {
        $data = json_decode($rawJson, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->logger->error('Error decoding payload: ' . json_last_error_msg());
        }

        $newState = GameStateFactory::build($data);
        $events = new ArrayObject();

        /**
         * @var EventDetectorInterface $detector
         */
        foreach ($this->detectors as $detector) {
            $event = $detector->detect($this->currentState, $newState);

            if ($event instanceof MatchEvent) {
                $this->logger->info('Event detected: ' . $event->type->name);
                $events->append($event);
            }
        }

        /**
         * @var MatchEvent $event
         */
        foreach ($events as $event) {
            $event = $this->dispatcher->dispatch($event);
            $this->logger->info('Event dispatched: ' . $event->type->name);
        }

        $this->currentState = $newState;
        $this->logger->info('Updated current state');
    }

    public function addDetector(EventDetectorInterface $detector)
    {
        if (!$this->detectors->offsetExists($detector)) {
            $this->detectors->append($detector);
        }
    }

    public function removeDetector(EventDetectorInterface $detector)
    {
        if ($this->detectors->offsetExists($detector)) {
            $this->detectors->offsetUnset($detector);
        }
    }

    public function setDetectors(array $detectors)
    {
        $this->detectors = new ArrayObject($detectors);
    }

    public function clearDetectors()
    {
        $this->detectors = new ArrayObject();
    }
}
