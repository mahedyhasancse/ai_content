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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('platform_id')->constrained()->onDelete('cascade');
            $table->string('type')->default('post'); // post, seo, google_ads
            $table->text('content')->nullable(); // Generated post content
            $table->string('title')->nullable(); // SEO title or Google Ads short header
            $table->text('long_header')->nullable(); // Google Ads long header
            $table->text('description')->nullable(); // SEO description
            $table->json('keywords')->nullable(); // Array of keywords
            $table->json('tags')->nullable(); // Array of tags
            $table->text('suggestions')->nullable(); // Content suggestions
            $table->text('conversion_suggestions')->nullable(); // Google Ads conversion suggestions
            $table->text('topic_suggestions')->nullable(); // Topic suggestions
            $table->string('language', 10)->default('en'); // Language of the content
            $table->text('user_request')->nullable(); // Original user request
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
