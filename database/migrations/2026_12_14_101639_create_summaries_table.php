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
        Schema::create('summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 80);
            $table->text('original_text');
            $table->text('summary_text');
            $table->json('keywords')->nullable();
            $table->string('length_type', 20);
            // Reserved for future Urdu / multi-language support.
            $table->string('language', 10)->default('en');
            $table->unsignedInteger('original_word_count')->default(0);
            $table->unsignedInteger('summary_word_count')->default(0);
            $table->timestamps();

            $table->index('user_id');
            $table->index('created_at');
            $table->index('language');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('summaries');
    }
};
