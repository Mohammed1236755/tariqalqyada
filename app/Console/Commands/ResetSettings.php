<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Spatie\LaravelSettings\Migrations\SettingsMigration;
use Symfony\Component\Finder\Finder;

class ResetSettings extends Command
{
    protected $signature = 'settings:reset';
    protected $description = 'Reset all settings to their default values';

    public function handle()
    {
        // Get all classes extending SettingsMigration
        $migrationClasses = $this->getSettingsMigrationClasses();

        if (empty($migrationClasses)) {
            $this->warn('No settings migration classes found.');
            return;
        }

        // Process each migration class
        foreach ($migrationClasses as $class) {
            $this->processMigrationClass($class);
        }

        $this->info('Settings reset successfully!');
    }

    /**
     * Get all classes extending SettingsMigration.
     *
     * @return array
     */
    protected function getSettingsMigrationClasses()
    {
        $migrationFiles = [];

        // Use Symfony Finder to scan the codebase
        $finder = new Finder();
        $finder->files()
            ->in(database_path('settings')) // Scan the database/settings directory
            ->name('*.php'); // Look for PHP files

        foreach ($finder as $file) {

            $migrationFiles[] = $file->getRealPath();
        }
        return $migrationFiles;
    }



    /**
     * Process a migration class and reset its settings.
     *
     * @param string $className
     */
    protected function processMigrationClass(string $filePath)
    {
        if (!file_exists($filePath)) {
            $this->warn("Skipping: File $filePath does not exist.");
            return;
        }

        $upContent = $this->getUpMethodFromMigration($filePath);
        if ($upContent) {

            // استخراج أسماء الإعدادات وقيمها من محتوى دالة up
            preg_match_all('/\$this->migrator->add\(\'(.*?)\',\s*(.*?)\);/', $upContent, $matches);

            if (!empty($matches[1])) {

                $settings = [];
                foreach ($matches[1] as $index => $key) {
                    $value = $matches[2][$index];

                    $settings[$key] = eval("return $value;"); // تحويل القيمة إلى نوعها الصحيح

                    if (!DB::table('settings')->where([
                        'group' => explode('.',$key)[0],
                        'name' => explode('.',$key)[1],
                    ])->exists()) {

                        $this->info(" Migration row ".explode('.',$key)[1]." .");

                        DB::table('settings')->insert([
                            'group' => explode('.',$key)[0],
                            'name' => explode('.',$key)[1],
                            'payload' => json_encode($settings[$key])
                        ]);
                    }

                }
            }


        }
    }



    protected function getUpMethodFromMigration(string $migrationFile)
    {
        $migrationPath = $migrationFile;
        $content = File::get($migrationPath);

        // استخراج دالة up باستخدام regex
        preg_match('/public\s+function\s+up\(.*?\)\s*:\s*void\s*\{(.*?)\}/s', $content, $matches);

        if (isset($matches[1])) {
            return $matches[1];
        }

        return null;
    }
}
