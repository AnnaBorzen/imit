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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('academic_degress', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('discipline', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('type_schedule', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('journal_status', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
        });

        Schema::create('types_of_publications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('types_of_publications');
        Schema::dropIfExists('journal_status');
        Schema::dropIfExists('type_schedule');
        Schema::dropIfExists('discipline');
        Schema::dropIfExists('academic_degress');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('departments');
    }
};
