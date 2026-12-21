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
        Schema::create('info_block', function (Blueprint $table) {
            $table->id();
            // 1 — student, 2 — school student, 3 — applicant
            $table->unsignedTinyInteger('type');
            $table->text('text');
            // 1 — red, 2 — yellow, 3 — light blue
            $table->unsignedTinyInteger('color')->nullable();
            $table->boolean('active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('info_block');
    }
};
