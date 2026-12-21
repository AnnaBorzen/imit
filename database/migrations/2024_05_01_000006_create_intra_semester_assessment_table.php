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
        Schema::create('intra_semester_assessment', function (Blueprint $table) {
            $table->id();
            $table->string('groups');
            $table->date('one_certification_date_start')->nullable();
            $table->date('one_certification_date_end')->nullable();
            $table->date('two_certification_date_start')->nullable();
            $table->date('two_certification_date_end')->nullable();
            $table->date('three_certification_date_start')->nullable();
            $table->date('three_certification_date_end')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intra_semester_assessment');
    }
};
