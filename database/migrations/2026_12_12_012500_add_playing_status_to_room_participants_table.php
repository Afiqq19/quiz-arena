<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('room_participants', function (Blueprint $table) {
            $table->enum('status', ['joined', 'playing', 'finished'])->default('joined')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('room_participants')
            ->where('status', 'playing')
            ->update(['status' => 'joined']);

        Schema::table('room_participants', function (Blueprint $table) {
            $table->enum('status', ['joined', 'finished'])->default('joined')->change();
        });
    }
};
