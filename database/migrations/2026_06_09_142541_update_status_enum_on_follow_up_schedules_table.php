<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE follow_up_schedules MODIFY COLUMN status ENUM('Scheduled', 'Viewed', 'Confirmed', 'Completed', 'Cancelled') DEFAULT 'Scheduled'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE follow_up_schedules MODIFY COLUMN status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled'");
    }
};
