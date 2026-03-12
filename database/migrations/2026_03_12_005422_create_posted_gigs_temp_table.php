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
        Schema::create('posted_gigs_temp', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->index('posted_gigs_temp_user_id_foreign');
            $table->string('post_title');
            $table->text('post_message');
            $table->string('position_needed');
            $table->integer('slots')->default(1);
            $table->decimal('payment_amount', 10)->nullable();
            $table->string('location')->nullable();
            $table->string('category')->nullable();
            $table->dateTime('scheduled_date')->nullable();
            $table->timestamps();
            $table->string('type')->default('quick');
            $table->unsignedBigInteger('offered_to_user_id')->nullable();
            $table->string('required_position')->nullable();
            $table->integer('required_level')->default(0);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('required_level_min')->default(0);
            $table->integer('required_level_max')->default(5);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posted_gigs_temp');
    }
};
