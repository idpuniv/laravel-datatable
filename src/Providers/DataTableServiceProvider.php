<?php

namespace Idpuniv\Datatable\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Blade;


class DatatableServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Load package views
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'datatable');

        $this->registerRoutes();
        $this->registerBladeDirectives();
    }

    private function registerRoutes()
    {
        Route::get('/datatable/datatable-manager.js', function () {

            $path = dirname(__DIR__, 2) . '/resources/js/datatable-manager.js';

            return response(File::get($path), 200)
                ->header('Content-Type', 'application/javascript');
        })->name('datatable.script');
    }

    private function registerBladeDirectives()
    {
        Blade::directive('datatableScripts', function () {
            return "<?php echo view('datatable::scripts')->render(); ?>";
        });
    }
}
