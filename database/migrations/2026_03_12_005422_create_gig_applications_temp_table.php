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
        Schema::create('gig_applications_temp', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('gig_id')->index('gig_applications_temp_gig_id_foreign');
            $table->unsignedBigInteger('user_id')->index('gig_applications_temp_user_id_foreign');
            $table->string('position_applied');
            $table->enum('status', ['pending', 'accepted', 'rejected', 'completed'])->default('pending');
            $table->timestamps();
            $table->string('progress')->default('');
            $table->timestamp('completed_at')->nullable();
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
