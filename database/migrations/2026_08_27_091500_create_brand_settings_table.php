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
        Schema::create('brand_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('brand_name')->default('TemanHidup');
            $table->string('tagline')->default('Platform Undangan Pernikahan Digital & Manajemen Resepsi #1 di Indonesia');
            $table->string('company_name')->default('PT Teman Hidup Digital');
            $table->string('email')->default('support@temanhidup.id');
            $table->string('phone')->default('+62 812-3456-7890');
            $table->string('whatsapp_number')->default('6281234567890');
            $table->text('address')->nullable();
            $table->string('operating_hours')->default('Senin – Sabtu: 08.00 – 21.00 WIB');
            $table->string('instagram_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('website_url')->default('https://temanhidup.my.id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brand_settings');
    }
};
