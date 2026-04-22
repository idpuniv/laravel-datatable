<?php

namespace Idpuniv\DataTable\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    
    protected $signature = 'datatable:install {--s : Publish services} {--j : Include JS files in publishing}';
    protected $description = 'Install the Base package';

    public function handle()
    {
        $this->info('Starting Base package installation...');

        // Publish application files (app directory)
        $this->publishApp();

        $this->publishResources();

        $this->info('Installation complete.');
    }

    /**
     * Publish application files (app directory)
     */
    private function publishApp()
    {
        $source = __DIR__ . '/../../';
        $destination = app_path();

        $files = File::allFiles($source);

        $withServices = $this->option('s');

        $exclude = [
            'Providers/DataTableServiceProvider.php',
            'Providers/InstallServiceProvider.php',
            'Console/Commands/InstallCommand.php',
        ];

        foreach ($files as $file) {

            $relativePath = $file->getRelativePathname();

            // Exclusions fixes
            if (in_array($relativePath, $exclude)) {
                continue;
            }

            // 👉 SI PAS -s → on ignore les services
            if (!$withServices) {
                if (str_starts_with($relativePath, 'Services/')) {
                    continue;
                }
            }
            // 👉 SI -s → on ne fait rien → les services passent

            $content = $file->getContents();

            $content = str_replace(
                'namespace Idpuniv\\DataTable\\',
                'namespace App\\',
                $content
            );

            $content = str_replace(
                'Idpuniv\\DaTatable\\',
                'App\\',
                $content
            );

            $target = $destination . '/' . $relativePath;

            File::ensureDirectoryExists(dirname($target));
            File::put($target, $content);
        }

        $this->info(
            $withServices
                ? 'App files published WITH services.'
                : 'App files published WITHOUT services.'
        );
    }

    private function publishResources()
    {
        $this->info('Publishing resources...');

        $source = __DIR__ . '/../../../resources';
        $destination = resource_path();

        if (!File::exists($source)) {
            $this->error("Resources source not found: {$source}");
            return;
        }

        $includeJs = $this->option('j');

        $files = File::allFiles($source);

        foreach ($files as $file) {

            $relativePath = $file->getRelativePathname();

            // 👉 sans -j → on ignore JS
            if (!$includeJs && str_starts_with($relativePath, 'js/')) {
                continue;
            }

            // 👉 avec -j → on inclut tout (donc JS aussi)
            // rien à faire ici

            $target = $destination . '/' . $relativePath;

            File::ensureDirectoryExists(dirname($target));
            File::copy($file->getRealPath(), $target);
        }

        $this->info(
            $includeJs
                ? 'All resources published (including JS).'
                : 'Resources published without JS.'
        );
    }
}
