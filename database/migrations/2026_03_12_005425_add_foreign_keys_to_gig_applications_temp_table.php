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
        Schema::table('gig_applications_temp', function (Blueprint $table) {
            $table->foreign(['gig_id'])->references(['id'])->on('posted_gigs_temp')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['user_id'])->references(['id'])->on('users_temp')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gig_applications_temp', function (Blueprint $table) {
            $table->dropForeign('gig_applications_temp_gig_id_foreign');
            $table->dropForeign('gig_applications_temp_user_id_foreign');
        });
    }
};
