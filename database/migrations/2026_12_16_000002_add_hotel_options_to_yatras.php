<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('yatras', function (Blueprint $table) {
            $table->json('hotel_options')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('yatras', function (Blueprint $table) {
            $table->dropColumn('hotel_options');
        });
    }
};
