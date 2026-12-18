<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', fn (Blueprint $table) => $table->longText('description')->nullable()->change());
        Schema::table('yatras', function (Blueprint $table) {
            $table->longText('short_description')->nullable()->change();
            $table->longText('highlights')->nullable()->change();
            $table->longText('itinerary')->nullable()->change();
            $table->longText('inclusions')->nullable()->change();
            $table->longText('exclusions')->nullable()->change();
        });
        Schema::table('guides', fn (Blueprint $table) => $table->longText('bio')->nullable()->change());
        Schema::table('posts', fn (Blueprint $table) => $table->longText('excerpt')->nullable()->change());
        Schema::table('faqs', fn (Blueprint $table) => $table->longText('answer')->change());
        Schema::table('features', fn (Blueprint $table) => $table->longText('description')->nullable()->change());
        Schema::table('fleets', fn (Blueprint $table) => $table->longText('description')->nullable()->change());
        Schema::table('fleets', fn (Blueprint $table) => $table->longText('features')->nullable()->change());
        Schema::table('reviews', fn (Blueprint $table) => $table->longText('body')->change());
        Schema::table('settings', fn (Blueprint $table) => $table->longText('value')->nullable()->change());
    }

    public function down(): void
    {
        // Rich-text columns remain LONGTEXT so existing unlimited content is not truncated.
    }
};
