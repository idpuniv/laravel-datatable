<?php

namespace Paulido\Datatable\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    protected $signature = 'datatable:install';
    protected $description = 'Install the Base package';

    public function handle()
    {
        $this->info('Starting Base package installation...');

        // Publish application files (app directory)
        $this->publishApp();

        // Publish seeders (database seeders)
        $this->publishSeeders();

        $this->info('Installation complete.');
    }

    /**
     * Publish application files (app directory)
     */
    private function publishApp()
    {
        $source = __DIR__ . '/../../'; // Source directory
        $destination = app_path(); // Destination application directory

        $files = File::allFiles($source);

        // Files to exclude from publishing
        $exclude = [
            'Providers/DatatableServiceProvider.php',
            'Console/Commands/InstallCommand.php',
        ];

        foreach ($files as $file) {

            $relativePath = $file->getRelativePathname();

            // Skip excluded files
            if (in_array($relativePath, $exclude)) {
                continue;
            }

            $content = $file->getContents();

            // Correct namespace for app files
            $content = str_replace(
                'namespace Paulido\\Datatable\\App\\',
                'namespace App\\',
                $content
            );

            $content = str_replace(
                'Paulido\\Datatable\\App\\',
                'App\\',
                $content
            );

            $target = $destination . '/' . $relativePath;

            // Ensure the directory exists before writing the file
            File::ensureDirectoryExists(dirname($target));
            File::put($target, $content);
        }

        $this->info('App files published (with exclusions).');
    }

    /**
     * Publish database seeders
     */
    private function publishSeeders()
    {
        $source = __DIR__ . '/../../../database/seeders'; // Source seeders directory
        $destination = database_path('seeders'); // Destination seeders directory

        // Copy the seeders directory to the application
        File::copyDirectory($source, $destination);

        $this->info('Seeders published.');
    }
}