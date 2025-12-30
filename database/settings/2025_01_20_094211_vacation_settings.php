<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('vacation.structure', []);
        $this->migrator->add('vacation.inputs_count', 5);
    }
};
