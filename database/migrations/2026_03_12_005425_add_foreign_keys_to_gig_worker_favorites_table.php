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
        Schema::table('gig_worker_favorites', function (Blueprint $table) {
            $table->foreign(['host_id'])->references(['id'])->on('users_temp')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['worker_id'])->references(['id'])->on('users_temp')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gig_worker_favorites', function (Blueprint $table) {
            $table->dropForeign('gig_worker_favorites_host_id_foreign');
            $table->dropForeign('gig_worker_favorites_worker_id_foreign');
        });
    }
};
