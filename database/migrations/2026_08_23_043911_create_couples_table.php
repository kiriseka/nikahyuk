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
        Schema::create('couples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('bride_name');
            $table->string('groom_name');
            $table->date('wedding_date')->nullable();
            $table->string('venue_name')->nullable();
            $table->text('venue_address')->nullable();
            $table->decimal('venue_lat', 10, 8)->nullable();
            $table->decimal('venue_lng', 11, 8)->nullable();
            $table->longText('story')->nullable();
            $table->string('music_url')->nullable();
            $table->enum('plan', ['free', 'premium'])->default('free');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couples');
    }
};
