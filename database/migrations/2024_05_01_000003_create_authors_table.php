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
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('first_name_en')->nullable();
            $table->string('last_name_en')->nullable();
            $table->string('patronymic')->nullable();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            // legacy typo kept as-is: the code uses "departament_id"
            $table->unsignedBigInteger('departament_id')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->unsignedBigInteger('position_id')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable()->unique();
            $table->unsignedBigInteger('academic_degree_id')->nullable();
            $table->boolean('is_redactor')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('authors');
    }
};
