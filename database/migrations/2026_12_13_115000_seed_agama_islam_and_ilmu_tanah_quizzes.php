<?php

use App\Models\Quiz;
use Database\Seeders\IslamAndSoilQuizzesSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!class_exists(IslamAndSoilQuizzesSeeder::class)) {
            require_once database_path('seeders/IslamAndSoilQuizzesSeeder.php');
        }

        (new IslamAndSoilQuizzesSeeder())->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Quiz::whereIn('title', ['Agama Islam', 'Ilmu Tanah'])->delete();
    }
};
