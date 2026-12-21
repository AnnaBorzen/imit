<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('general_schedule', function (Blueprint $table) {
            $table->id();
            $table->boolean('active')->default(false);
            $table->dateTime('date_start');
            $table->dateTime('date_end');
            $table->string('groups')->nullable();
            $table->unsignedBigInteger('type_schedule_id')->nullable()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_schedule');
    }
};
