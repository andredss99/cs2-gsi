<?php

namespace Gsi;

use ArrayObject;
use Gsi\Domain\GameState;
use Gsi\EventHandler\{Detectors\EventDetectorInterface, Dispatcher\EventDispatcher, MatchEvent};
use Gsi\Normalizer\GameStateFactory;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;

class GameStateManager
{
    private GameState $currentState;
    private ArrayObject $detectors;
    private EventDispatcherInterface $dispatcher;
    private LoggerInterface $logger;

    /**
     * @param bool $withLogger Create the GameStateManager with the ability to log important events
     */
    public function __construct(bool $withLogger = false)
    {
        $this->dispatcher = new EventDispatcher();

        if ($withLogger) {
            $logPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'gsi-lib.log';
            $this->logger = new Logger('gsi-lib')
                ->pushHandler(new StreamHandler($logPath))
                ->pushHandler(new StreamHandler('php://stdout'));
        }
    }

    public function handlePayload(string $rawJson): void
    {
        $data = json_decode($rawJson, true);
        $newState = GameStateFactory::build($data);
        $events = new ArrayObject();

        /**
         * @var EventDetectorInterface $detector
         */
        foreach ($this->detectors as $detector) {
            $event = $detector->detect($this->currentState, $newState);

            if ($event instanceof MatchEvent) {
                $events->append($event);
            }
        }

        /**
         * @var MatchEvent $event
         */
        foreach ($events as $event) {
            $this->dispatcher->dispatch($event);
        }

        $this->currentState = $newState;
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
