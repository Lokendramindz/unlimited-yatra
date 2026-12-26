<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->nullable()->after('is_admin');
            $table->string('avatar')->nullable()->after('role');
            $table->string('cover_image')->nullable()->after('avatar');
            $table->text('bio')->nullable()->after('avatar');
        });

        DB::table('users')->where('is_admin', true)->update(['role' => 'superadmin']);
        DB::table('users')->where('is_admin', false)->update(['role' => 'editor']);

        Schema::table('posts', function (Blueprint $table) {
            $table->foreignId('author_id')->nullable()->after('body')->constrained('users')->nullOnDelete();
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->json('faqs')->nullable()->after('content');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('author_id');
        });
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('faqs');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'avatar', 'cover_image', 'bio']);
        });
    }
};
