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
        Schema::table('general_schedule', function (Blueprint $table) {
            $table->string('file_path')->nullable();
            $table->boolean('isFile')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('general_schedule', function (Blueprint $table) {
            $table->dropColumn('file_path');
            $table->dropColumn('isFile');
        });
    }
};
