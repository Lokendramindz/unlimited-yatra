<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'cover_image')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('cover_image')->nullable()->after('avatar'));
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'cover_image')) {
            Schema::table('users', fn (Blueprint $table) => $table->dropColumn('cover_image'));
        }
    }
};
