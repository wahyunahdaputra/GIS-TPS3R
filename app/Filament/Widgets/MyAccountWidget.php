<?php

namespace App\Filament\Widgets;

use Filament\Widgets\AccountWidget as BaseAccountWidget;

class MyAccountWidget extends BaseAccountWidget
{
    /**
     * @var view-string
     */
    protected static string $view = 'filament.widgets.my-account-widget';
}