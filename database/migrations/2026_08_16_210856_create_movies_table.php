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
        Schema::create('movies', function (Blueprint $table) {
            $table->id();

            // Basic Information
            $table->string('title');
            $table->string('original_title')->nullable();
            $table->date('release_date');
            $table->text('description');

            // Movie Details
            $table->string('genre');
            $table->integer('duration');
            $table->string('language')->nullable();
            $table->decimal('rating', 3, 1)->nullable();
            $table->string('age_rating')->nullable();
            $table->string('country')->nullable();
            $table->string('director')->nullable();
            $table->text('cast')->nullable();

            // Media
            $table->string('trailer_url')->nullable();
            $table->string('poster')->nullable();

            // Visibility & Status
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['showing', 'coming_soon', 'ended'])->default('showing');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
