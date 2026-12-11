<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category'); // 'transport' | 'advertising'
            $table->string('category_label');
            $table->string('client');
            $table->string('location');
            $table->string('duration');
            $table->string('image_url')->nullable();
            $table->string('image_path')->nullable();
            $table->text('summary');
            $table->text('scope');
            $table->string('result');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};