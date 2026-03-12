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
        Schema::create('posted_gigs_temp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users_temp')
                ->onDelete('cascade');

            $table->string('post_title');
            $table->text('post_message');
            $table->string('position_needed');
            $table->integer('slots')->default(1);

            $table->decimal('payment_amount', 10, 2)->nullable(); //
            $table->string('location')->nullable(); // e.g., "New York, USA"
            $table->string('category')->nullable(); // e.g., "Plumbing"
            // $table->enum('urgency', ['low', 'medium', 'high'])->default('medium'); // urgency level
            $table->dateTime('scheduled_date')->nullable(); // if gig is scheduled for a specific date
            $table->timestamps();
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
