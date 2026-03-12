<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gig_worker_favorites', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('host_id');
            $table->unsignedBigInteger('worker_id');
            $table->timestamps();

            // Foreign keys (adjust table names)
            $table->foreign('host_id')->references('id')->on('users_temp')->onDelete('cascade');
            $table->foreign('worker_id')->references('id')->on('users_temp')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gig_worker_favorites');
    }
};