<?php

namespace Godbout\Alfred\Time\Menus\Dstimetracker;

use Godbout\Alfred\Time\Menus\Menu;
use Godbout\Alfred\Time\Workflow;
use Godbout\Alfred\Workflow\Icon;
use Godbout\Alfred\Workflow\Item;
use Godbout\Alfred\Workflow\ScriptFilter;

class SetupUrlSave extends Menu
{
    public static function scriptFilter()
    {
        self::saveUrl();

        ScriptFilter::add(
            self::urlSaved(),
            self::back()
        );
    }

    private static function saveUrl()
    {
        Workflow::getConfig()->write('dstimetracker.base_url', getenv('dstimetracker_url'));
    }

    private static function urlSaved()
    {
        return Item::create()
            ->title('URL SAVED!')
            ->subtitle('You can just press Enter.')
            ->icon(Icon::create('resources/icons/dstimetracker.png'))
            ->arg('do')
            ->variable('action', 'exit');
    }

    private static function back()
    {
        return Item::create()
            ->title('Back')
            ->subtitle('Go back to DSTimeTracker Setup')
            ->arg('dstimetracker_setup')
            ->icon(Icon::create('resources/icons/dstimetracker.png'));
    }
}
