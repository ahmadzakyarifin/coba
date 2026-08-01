<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name', 150)->default('Company Profile');
            $table->string('tagline', 255)->nullable();
            $table->string('logo_url', 500)->nullable();
            $table->string('favicon_url', 500)->nullable();
            $table->string('contact_email', 150)->nullable();
            $table->string('contact_phone', 50)->nullable();
            $table->string('contact_whatsapp', 50)->nullable();
            $table->text('address')->nullable();
            $table->text('maps_embed')->nullable();
            $table->string('facebook_url', 500)->nullable();
            $table->string('instagram_url', 500)->nullable();
            $table->string('youtube_url', 500)->nullable();
            $table->string('twitter_url', 500)->nullable();
            $table->string('video_profile_url', 500)->nullable();
            $table->text('sejarah')->nullable();
            $table->date('tanggal_berdiri')->nullable();
            $table->string('nomor_sk', 150)->nullable();
            $table->text('visi')->nullable();
            $table->longText('misi')->nullable();
            $table->string('greeting_title', 255)->nullable();
            $table->string('greeting_subtitle', 500)->nullable();
            $table->date('greeting_date')->nullable();
            $table->longText('greeting_content')->nullable();
            $table->string('greeting_image', 500)->nullable();
            $table->text('meta_description')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
