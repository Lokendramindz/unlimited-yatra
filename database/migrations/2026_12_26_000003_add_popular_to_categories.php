<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('categories', 'is_popular')) {
            Schema::table('categories', fn (Blueprint $table) => $table->boolean('is_popular')->default(false)->after('description'));
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('categories', 'is_popular')) {
            Schema::table('categories', fn (Blueprint $table) => $table->dropColumn('is_popular'));
        }
    }
};
