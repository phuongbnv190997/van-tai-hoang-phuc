<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('company')->nullable();
            $table->string('service_type'); // 'transport' | 'advertising' | 'combo'
            $table->string('route_or_scope');
            $table->decimal('estimated_cost', 15, 0)->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('new'); // 'new' | 'contacted' | 'quoted' | 'closed'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};