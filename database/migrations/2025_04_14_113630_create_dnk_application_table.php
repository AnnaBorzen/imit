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
        Schema::create('dnk_application', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('full_name_parent');
            $table->string('phone');
            $table->string('email');
            $table->string('certificate');
            $table->string('class_number');
            $table->string('school');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dnk_application');
    }
};
