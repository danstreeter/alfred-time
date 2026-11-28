<?php

namespace Godbout\Alfred\Time\Menus\Dstimetracker;

use Godbout\Alfred\Time\Menus\Menu;
use Godbout\Alfred\Time\Workflow;
use Godbout\Alfred\Workflow\Icon;
use Godbout\Alfred\Workflow\Item;
use Godbout\Alfred\Workflow\ScriptFilter;

class Setup extends Menu
{
    public static function scriptFilter()
    {
        ScriptFilter::add(
            self::url(),
            self::apikey(),
            self::state(),
            self::back()
        );
    }

    private static function url()
    {
        $url = Workflow::getConfig()->read('dstimetracker.base_url');

        return Item::create()
            ->title(empty($url) ? 'Set URL' : 'Update URL')
            ->subtitle(empty($url) ? 'No URL found' : "Current URL: $url")
            ->arg('dstimetracker_setup_url')
            ->icon(Icon::create('resources/icons/dstimetracker.png'));
    }

    private static function apikey()
    {
        return Item::create()
            ->title(self::apikeyTitle())
            ->subtitle(self::apikeySubtitle())
            ->arg('dstimetracker_setup_apikey')
            ->icon(Icon::create('resources/icons/dstimetracker.png'));
    }

    private static function apikeyTitle()
    {
        return empty(Workflow::getConfig()->read('dstimetracker.api_token')) ? 'Set API KEY' : 'Update API KEY';
    }

    private static function apikeySubtitle()
    {
        $apikey = Workflow::getConfig()->read('dstimetracker.api_token');

        return empty($apikey) ? 'No API KEY found' : 'Current API KEY: ' . substr($apikey, 0, 11) . '...';
    }

    private static function state()
    {
        return Item::create()
            ->title(self::stateTitle())
            ->subtitle(self::stateSubtitle())
            ->arg('dstimetracker_setup_state')
            ->variable('dstimetracker_enabled', Workflow::getConfig()->read('dstimetracker.is_active') ? 'false' : 'true')
            ->icon(Icon::create('resources/icons/dstimetracker.png'));
    }

    private static function stateTitle()
    {
        return (Workflow::getConfig()->read('dstimetracker.is_active') === true) ? 'Disable' : 'Enable';
    }

    private static function stateSubtitle()
    {
        return (Workflow::getConfig()->read('dstimetracker.is_active') === true) ? 'Currently enabled' : 'Currently disabled';
    }

    private static function back()
    {
        return Item::create()
            ->title('Back')
            ->arg('setup')
            ->icon(Icon::create('resources/icons/icon.png'));
    }
}
