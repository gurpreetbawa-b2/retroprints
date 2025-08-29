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
        Schema::create('sample_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('archive_id')->default(0);
            $table->string('filename')->default('');
            $table->string('thumbnail')->default('');
            $table->string('title')->default('');
            $table->text('desc')->nullable();
            $table->integer('impressions')->default(0);
            $table->date('date_added')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sample_images');
    }
};
