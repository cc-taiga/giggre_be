<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gig_applications_temp', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gig_id')
                ->constrained('posted_gigs_temp')
                ->onDelete('cascade');

            $table->foreignId('user_id')
                ->constrained('users_temp')
                ->onDelete('cascade');

            $table->string('position_applied');

            $table->enum('status', [
                'pending',
                'accepted',
                'rejected'
            ])->default('pending');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gig_applications_temp');
    }
};
