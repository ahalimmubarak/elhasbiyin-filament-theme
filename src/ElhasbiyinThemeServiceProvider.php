<?php

namespace Elhasbiyin\FilamentTheme;

use Filament\Support\Facades\FilamentIcon;
use Illuminate\Support\ServiceProvider;

class ElhasbiyinThemeServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../resources/images' => public_path('vendor/elhasbiyin-theme'),
        ], 'elhasbiyin-theme-assets');

        // Seragamkan seluruh ikon bawaan Filament Panel menggunakan Bootstrap Icons (bi-*)
        FilamentIcon::register([
            'panels::pages.dashboard.navigation-item' => 'bi-house',
            'panels::sidebar.collapse-button' => 'bi-chevron-left',
            'panels::sidebar.expand-button' => 'bi-chevron-right',
            'panels::topbar.open-sidebar-button' => 'bi-list',
            'panels::topbar.close-sidebar-button' => 'bi-x-lg',
            'panels::topbar.open-database-notifications-button' => 'bi-bell',
            'panels::theme-switcher.light-button' => 'bi-sun',
            'panels::theme-switcher.dark-button' => 'bi-moon-stars',
            'panels::theme-switcher.system-button' => 'bi-laptop',
            'panels::user-menu.logout-button' => 'bi-box-arrow-right',
            'panels::breadcrumbs.separator' => 'bi-chevron-right',
            'panels::breadcrumbs.separator.rtl' => 'bi-chevron-left',
            'panels::global-search.field' => 'bi-search',
            'actions::edit-action' => 'bi-pencil-square',
            'actions::delete-action' => 'bi-trash',
            'actions::create-action' => 'bi-plus-lg',
            'actions::modal.close-button' => 'bi-x-lg',
            'tables::search-field' => 'bi-search',
            'tables::actions.filter' => 'bi-funnel',
            'tables::columns.icon-column.true' => 'bi-check-circle',
            'tables::columns.icon-column.false' => 'bi-x-circle',
            'tables::header-cell.sort-asc-button' => 'bi-chevron-up',
            'tables::header-cell.sort-desc-button' => 'bi-chevron-down',
            'tables::header-cell.sort-button' => 'bi-chevron-down',
            'tables::actions.open-bulk-actions' => 'bi-three-dots-vertical',
            'ui::pagination.previous-button' => 'bi-chevron-left',
            'ui::pagination.next-button' => 'bi-chevron-right',
            'ui::modal.close-button' => 'bi-x-lg',
        ]);
    }
}
