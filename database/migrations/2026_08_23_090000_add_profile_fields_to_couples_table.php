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
            $table->string('bride_nickname')->nullable()->after('bride_name');
            $table->string('bride_parents')->nullable()->after('bride_nickname');
            $table->string('bride_instagram')->nullable()->after('bride_parents');
            $table->string('bride_photo')->nullable()->after('bride_instagram');

            $table->string('groom_nickname')->nullable()->after('groom_name');
            $table->string('groom_parents')->nullable()->after('groom_nickname');
            $table->string('groom_instagram')->nullable()->after('groom_parents');
            $table->string('groom_photo')->nullable()->after('groom_instagram');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('couples', function (Blueprint $table) {
            $table->dropColumn([
                'bride_nickname',
                'bride_parents',
                'bride_instagram',
                'bride_photo',
                'groom_nickname',
                'groom_parents',
                'groom_instagram',
                'groom_photo',
            ]);
        });
    }
};
