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
        Schema::create('seos', function (Blueprint $table) {
            $table->id();
            $table->text('adsense_code')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('pinterest_url')->nullable();
            $table->string('admin_email')->nullable();
            $table->text('welcome_text')->nullable();
            $table->string('comment_setting')->nullable();
            $table->string('send_approve_email')->nullable();
            $table->string('recent_shows')->nullable();
            $table->string('recent_comments')->nullable();
            $table->string('total_sample_images')->nullable();
            $table->string('cover_per_row')->nullable();
            $table->string('site_name')->nullable();
            $table->string('site_slogan')->nullable();
            $table->text('site_footer')->nullable();
            $table->string('title_format')->nullable();
            $table->string('custom_title')->nullable();
            $table->string('title_separator')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('meta_author')->nullable();
            $table->string('meta_copyright')->nullable();
            $table->string('default_cover_image')->nullable();
            $table->string('advert_image_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_s_e_o');
    }
};
