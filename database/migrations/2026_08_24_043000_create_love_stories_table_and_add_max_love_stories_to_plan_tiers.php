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
        // 1. Add max_love_stories to plan_tiers
        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->unsignedSmallInteger('max_love_stories')->nullable()->after('max_gift_accounts');
        });

        // 2. Create love_stories table
        Schema::create('love_stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('couple_id')->constrained()->cascadeOnDelete();
            $table->string('date_label', 100)->nullable(); // e.g. "2020", "14 Februari 2022", "Pertemuan Pertama"
            $table->string('title', 255); // e.g. "Pertama Kali Bertemu di Kampus"
            $table->text('story'); // Story description
            $table->string('photo_path', 500)->nullable(); // Optional photo upload for this milestone
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();

            $table->index(['couple_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('love_stories');

        Schema::table('plan_tiers', function (Blueprint $table) {
            $table->dropColumn('max_love_stories');
        });
    }
};
