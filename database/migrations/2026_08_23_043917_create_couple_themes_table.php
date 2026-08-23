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
        Schema::create('couple_themes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('couple_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->constrained()->cascadeOnDelete();
            $table->string('primary_color')->default('#c9a87c');
            $table->string('secondary_color')->default('#f5f0ea');
            $table->string('accent_color')->default('#8b6f47');
            $table->string('font_family')->default('Cormorant Garamond');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couple_themes');
    }
};
