<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Drop old jobs table if exists from laravel jobs queue migration
        Schema::dropIfExists('jobs');
        
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('talent_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('image')->nullable();
            $table->decimal('compensation', 15, 2);
            $table->date('deadline');
            $table->string('platform')->default('Instagram'); // Instagram, TikTok, YouTube
            $table->enum('status', ['open', 'closed', 'completed'])->default('open');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('jobs'); }
};
