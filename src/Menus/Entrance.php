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
            ScriptFilter::add(
                self::startTimer(),
                self::stopCurrentTimer($runningTimer),
            );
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
        $minutes = self::elapsedMinutes($runningTimer);

        return Item::create()
            ->uid('stop_timer')
            ->title($description !== '' ? 'Stop "' . $description . '"' : 'Stop current timer')
            ->subtitle($minutes === null ? 'That timer is currently running!' : "$minutes mins")
            ->arg('do')
            ->variable('action', 'stop');
    }

    private static function elapsedMinutes($runningTimer)
    {
        if (! is_object($runningTimer)) {
            return null;
        }

        // Clockify-style timers (DS Time Tracker): ISO start time.
        if (isset($runningTimer->timeInterval->start)) {
            $start = strtotime($runningTimer->timeInterval->start);

            return $start ? (int) floor((time() - $start) / 60) : null;
        }

        // Toggl: duration of a running timer is negative (minus its start timestamp).
        if (isset($runningTimer->duration) && $runningTimer->duration < 0) {
            return (int) floor((time() + $runningTimer->duration) / 60);
        }

        return null;
    }

    private static function startTimer()
    {
        if (! empty(Workflow::serviceEnabled())) {
            return Item::create()
                ->uid('start_timer')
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
