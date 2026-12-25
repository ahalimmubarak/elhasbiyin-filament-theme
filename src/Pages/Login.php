<?php

namespace Elhasbiyin\FilamentTheme\Pages;

use Elhasbiyin\FilamentTheme\ElhasbiyinThemePlugin;
use Filament\Auth\Pages\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    public function getTitle(): string|Htmlable
    {
        return 'Masuk - ' . $this->themePlugin()->getBrandName();
    }

    public function getHeading(): string|Htmlable
    {
        return $this->themePlugin()->getLoginHeading();
    }

    public function getSubheading(): string|Htmlable|null
    {
        return $this->themePlugin()->getLoginSubheading();
    }

    protected function themePlugin(): ElhasbiyinThemePlugin
    {
        return ElhasbiyinThemePlugin::get();
    }
}
