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
        Schema::table('couples', function (Blueprint $table) {
            $table->string('cover_title')->nullable()->after('slug');
            $table->string('greeting_badge')->nullable()->after('cover_title');
            $table->text('quote_arabic')->nullable()->after('story');
            $table->text('quote_content')->nullable()->after('quote_arabic');
            $table->string('quote_source')->nullable()->after('quote_content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('couples', function (Blueprint $table) {
            $table->dropColumn([
                'cover_title',
                'greeting_badge',
                'quote_arabic',
                'quote_content',
                'quote_source',
            ]);
        });
    }
};
