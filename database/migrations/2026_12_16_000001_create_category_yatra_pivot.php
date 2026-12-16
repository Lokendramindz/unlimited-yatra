<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_yatra', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('yatra_id')->constrained()->cascadeOnDelete();
            $table->primary(['category_id', 'yatra_id']);
        });

        DB::table('yatras')->whereNotNull('category_id')->orderBy('id')->get(['id', 'category_id'])->each(
            fn ($yatra) => DB::table('category_yatra')->insertOrIgnore([
                'category_id' => $yatra->category_id,
                'yatra_id' => $yatra->id,
            ])
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('category_yatra');
    }
};
