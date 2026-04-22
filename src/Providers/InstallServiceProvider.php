<?php

namespace Idpuniv\DataTable\Providers;

use Illuminate\Support\ServiceProvider;
use Idpuniv\DataTable\Console\Commands\InstallCommand;

class InstallServiceProvider extends ServiceProvider
{
    public function register()
    {
    }

    public function boot()
    {

        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
            ]);
        }
        $this->loadRoutesFrom(__DIR__ . '/../../routes/web.php');
        $this->publishes([
            __DIR__ . '/../../resources/js/datatable-manager.js' => resource_path('js/bootstrap.js'),
        ], 'datatatable-js');

        // Permettre à l’app de publier la config (si tu as un settings.php par ex.)
        $this->publishes([
            __DIR__ . '/../../resources/views/partials/pagination.blade.php' => resource_path('views/components'),
        ], 'datatable-pagination');

        $this->publishes([
            __DIR__ . '/../../resources/views/datatables/table.blade.php' => resource_path('views/datatables/table.blade.php'),
        ], 'datatable-table');

        $this->publishes([
            __DIR__ . '/../../resources/views/datatables/index.blade.php' => resource_path('views/datatables/index.blade.php'),
        ], 'datatable-view');
    }
}
