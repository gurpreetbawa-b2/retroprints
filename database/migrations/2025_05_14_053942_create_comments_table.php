<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('archive_id');
            $table->string('name');
            $table->string('email');
            $table->string('site')->nullable();
            $table->tinyInteger('rating')->unsigned(); 
            $table->text('comment');
            $table->text('poster_ip');
            $table->tinyInteger('status')->default(0); 
            $table->timestamps(); 
            $table->foreign('archive_id')->references('id')->on('archives')->onDelete('cascade');
        });
        
    } 
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
