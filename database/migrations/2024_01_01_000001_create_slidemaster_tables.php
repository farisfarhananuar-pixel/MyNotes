<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presentations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('original_filename');
            $table->string('stored_filename');
            $table->string('file_type'); // pdf or pptx
            $table->string('file_path');
            $table->integer('total_slides')->default(0);
            $table->string('status')->default('processing'); // processing, ready, error
            $table->text('thumbnail_path')->nullable();
            $table->timestamps();
        });

        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('presentation_id')->constrained()->onDelete('cascade');
            $table->integer('slide_number');
            $table->string('thumbnail_path')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_bookmarked')->default(false);
            $table->json('tags')->nullable();
            $table->timestamps();
        });

        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('presentation_id')->constrained()->onDelete('cascade');
            $table->foreignId('slide_id')->constrained()->onDelete('cascade');
            $table->integer('slide_number');
            $table->longText('content')->nullable();
            $table->longText('content_plain')->nullable(); // for search
            $table->timestamps();
        });

        Schema::create('slide_labels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slide_id')->constrained()->onDelete('cascade');
            $table->string('label'); // Important, Exam, Review, etc.
            $table->string('color')->default('#6366f1');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slide_labels');
        Schema::dropIfExists('notes');
        Schema::dropIfExists('slides');
        Schema::dropIfExists('presentations');
    }
};
