<?php

declare(strict_types=1);

use App\Models\Service;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table($this->table(), static function (Blueprint $table) {
            $table->integer('number_of_can_booking')
                ->default(1)
                ->after('total_number_of_times_of_booking');
        });
    }

    public function down(): void
    {
        Schema::dropColumns($this->table(), ['number_of_can_booking']);
    }

    private function table(): string
    {
        return (new Service())->getTable();
    }
};
