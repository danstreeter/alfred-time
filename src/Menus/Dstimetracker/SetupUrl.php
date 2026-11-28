<?php

namespace Godbout\Alfred\Time\Menus\Dstimetracker;

use Godbout\Alfred\Time\Menus\Menu;
use Godbout\Alfred\Workflow\Icon;
use Godbout\Alfred\Workflow\Item;
use Godbout\Alfred\Workflow\ScriptFilter;

class SetupUrl extends Menu
{
    public static function scriptFilter()
    {
        ScriptFilter::add(
            self::url(),
            self::back()
        );
    }

    private static function url()
    {
        global $argv;

        return Item::create()
            ->title('Enter your DSTimeTracker web URL above (e.g. https://time.example.com)')
            ->subtitle('Save ' . self::userInput())
            ->arg('dstimetracker_setup_url_save')
            ->variable('dstimetracker_url', self::userInput())
            ->icon(Icon::create('resources/icons/dstimetracker.png'));
    }

    private static function back()
    {
        return Item::create()
            ->title('Back')
            ->subtitle('Go back to DSTimeTracker options')
            ->arg('dstimetracker_setup')
            ->icon(Icon::create('resources/icons/dstimetracker.png'));
    }
}
