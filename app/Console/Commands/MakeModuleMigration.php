<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class MakeModuleMigration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:module-migration 
                            {name : The name of the migration} 
                            {--source= : The target module name (e.g. MasterData)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new migration file inside a target module';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $module = $this->option('source');

        if (!$module) {
            $this->error('Please specify the target module using the --source option (e.g., --source=MasterData).');
            return Command::FAILURE;
        }

        // Standardize module folder casing (e.g., MasterData)
        $modulePath = base_path("modules/{$module}/impl");

        if (!File::exists($modulePath)) {
            $this->error("Module '{$module}' does not exist at path: {$modulePath}");
            return Command::FAILURE;
        }

        // Define migrations directory path under the target module
        // We support 'database/migrations' (singular) as standard
        $migrationsPath = "modules/{$module}/impl/database/migrations";
        $absoluteMigrationsPath = base_path($migrationsPath);

        // Ensure the migrations directory exists
        if (!File::exists($absoluteMigrationsPath)) {
            File::makeDirectory($absoluteMigrationsPath, 0755, true);
            $this->info("Created migrations directory at: {$migrationsPath}");
        }

        $this->info("Generating migration '{$name}' inside module '{$module}'...");

        // Call Laravel's default make:migration command with the custom path
        $exitCode = Artisan::call('make:migration', [
            'name' => $name,
            '--path' => $migrationsPath,
        ]);

        if ($exitCode === 0) {
            $this->info(Artisan::output());
            $this->info("Migration generated successfully!");
            return Command::SUCCESS;
        }

        $this->error("Failed to generate migration: " . Artisan::output());
        return Command::FAILURE;
    }
}
