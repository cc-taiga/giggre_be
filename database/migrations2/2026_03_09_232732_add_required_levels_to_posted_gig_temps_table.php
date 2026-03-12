<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posted_gig_temps', function (Blueprint $table) {
            $table->integer('required_level_min')->nullable();
            $table->integer('required_level_max')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('posted_gig_temps', function (Blueprint $table) {
            $table->dropColumn(['required_level_min', 'required_level_max']);
        });
    }
};