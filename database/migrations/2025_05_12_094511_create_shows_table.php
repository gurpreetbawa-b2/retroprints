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
        Schema::create('archives', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('coverImage')->nullable();
            $table->string('sampleImage')->nullable(); 
            $table->string('category')->nullable();
            $table->string('show')->nullable(); 
            $table->string('publisher')->nullable();
            $table->year('year')->nullable();
            $table->string('status')->nullable();
            $table->integer('pages')->nullable();
            $table->string('written_by')->nullable();
            $table->string('drawn_by')->nullable();
            $table->string('country')->nullable();
            $table->string('product_code')->nullable();
            $table->string('amazon_link')->nullable();
            $table->string('ebay_link')->nullable();
            $table->string('etsy_link')->nullable();
            $table->string('mandarake_link')->nullable();
            $table->string('opt1')->nullable();
            $table->string('opt2')->nullable();
            $table->string('opt3')->nullable();
            $table->string('state')->nullable();
            $table->boolean('owned')->default(false); 
            $table->boolean('replace_pages')->default(false); 
            $table->date('date')->nullable(); 
            $table->text('footer')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archives');
    }
};
