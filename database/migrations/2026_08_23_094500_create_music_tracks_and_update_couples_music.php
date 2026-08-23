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
        Schema::create('music_tracks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('artist')->nullable();
            $table->string('category')->nullable()->default('Pop Romantis');
            $table->string('file_path');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('couples', function (Blueprint $table) {
            $table->string('music_file')->nullable()->after('music_url');
            $table->foreignId('music_track_id')->nullable()->after('music_file')->constrained('music_tracks')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('couples', function (Blueprint $table) {
            $table->dropForeign(['music_track_id']);
            $table->dropColumn(['music_file', 'music_track_id']);
        });

        Schema::dropIfExists('music_tracks');
    }
};
