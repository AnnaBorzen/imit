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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title_ru');
            $table->string('title_en');
            $table->string('keywords_ru');
            $table->string('keywords_en');
            $table->string('annotation_ru');
            $table->string('annotation_en');
            $table->string('udc');
            $table->unsignedBigInteger('types_of_publication_id')->nullable();
            $table->string('scientific_specialty');
            $table->unsignedBigInteger('author_id')->nullable()->index();
            $table->unsignedBigInteger('status_id')->nullable()->index();
            $table->unsignedInteger('views_count')->default(0);
            $table->string('path_file')->nullable();
            $table->unsignedBigInteger('redactor_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
