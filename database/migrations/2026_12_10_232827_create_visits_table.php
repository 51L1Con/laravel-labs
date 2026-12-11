<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracker', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->nullable();
            $table->string('url');
            $table->string('method', 10)->default('GET');
            $table->text('user_agent')->nullable();
            $table->string('route_name')->nullable();
            $table->unsignedBigInteger('part_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracker');
    }
};
