<?php

namespace Godbout\Alfred\Time\Menus;

use Godbout\Alfred\Time\Workflow;
use Godbout\Alfred\Workflow\Icon;
use Godbout\Alfred\Workflow\Item;
use Godbout\Alfred\Workflow\Mods\Cmd;
use Godbout\Alfred\Workflow\ScriptFilter;

class Entrance extends Menu
{
    public static function scriptFilter()
    {
        $serviceEnabled = Workflow::serviceEnabled();
        if (! $serviceEnabled) {
            return;
        }
        if ($runningTimer = $serviceEnabled->runningTimer()) {
            // Re-run the script every second so the elapsed time ticks live.
            ScriptFilter::rerun(1);

            // Typing "stop" puts the stop action first so it's the quickest to hit.
            $items = [self::startTimer(), self::stopCurrentTimer($runningTimer)];
            if (strcasecmp(trim(self::userInput()), 'stop') === 0) {
                $items = array_reverse($items);
            }

            ScriptFilter::add(...$items);
        } else {
            ScriptFilter::add(
                self::startTimer()
            );
        }
    }

    private static function stopCurrentTimer($runningTimer)
    {
        // Services that only return a timer ID (not a timer object) get a generic label.
        $description = is_object($runningTimer) ? (string) ($runningTimer->description ?? '') : '';
        $seconds = self::elapsedSeconds($runningTimer);

        return Item::create()
            ->title($description !== '' ? 'Stop "' . $description . '"' : 'Stop current timer')
            ->subtitle($seconds === null ? 'That timer is currently running!' : self::formatElapsed($seconds))
            ->arg('do')
            ->variable('action', 'stop');
    }

    private static function formatElapsed($seconds)
    {
        return sprintf('%02d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
    }

    private static function elapsedSeconds($runningTimer)
    {
        if (! is_object($runningTimer)) {
            return null;
        }

        // Clockify-style timers (DS Time Tracker): ISO start time.
        if (isset($runningTimer->timeInterval->start)) {
            $start = strtotime($runningTimer->timeInterval->start);

            return $start ? max(0, time() - $start) : null;
        }

        // Toggl: duration of a running timer is negative (minus its start timestamp).
        if (isset($runningTimer->duration) && $runningTimer->duration < 0) {
            return max(0, time() + (int) $runningTimer->duration);
        }

        return null;
    }

    private static function startTimer()
    {
        if (! empty(Workflow::serviceEnabled())) {
            return Item::create()
                ->title('Start "' . self::userInput() . '"')
                ->mod(
                    Cmd::create()
                        ->subtitle('Continue a timer')
                        ->arg('choose_timer')
                )
				->arg('choose_project')
                ->variable('timer_description', self::userInput());
        }
    }

    private static function setupWorkflow()
    {
        if (empty(Workflow::serviceEnabled()) || (empty(self::userInput()))) {
            return Item::create()
                ->uid('setup_timers')
                ->title('Setup the workflow')
                ->arg('setup')
                ->icon(Icon::create('resources/icons/icon.png'));
        }
    }
}
