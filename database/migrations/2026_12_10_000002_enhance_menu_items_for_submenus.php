<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $table->string('menu_type', 20)->default('link');
            $table->string('footer_column', 80)->default('Explore');
            $table->unsignedSmallInteger('column_order')->default(0);
            $table->index(['location', 'parent_id', 'is_active', 'column_order', 'sort_order'], 'menu_items_navigation_order_index');
        });

        DB::table('menu_items')
            ->where('location', 'footer')
            ->whereIn('label', ['Privacy Policy', 'Terms & Conditions'])
            ->update(['footer_column' => 'Information', 'column_order' => 2]);

        DB::table('menu_items')
            ->where('location', 'footer')
            ->whereNotIn('label', ['Privacy Policy', 'Terms & Conditions'])
            ->update(['footer_column' => 'Explore', 'column_order' => 0]);

        $destinations = DB::table('menu_items')
            ->where('location', 'header')
            ->where('label', 'Destinations')
            ->first();

        if ($destinations) {
            DB::table('menu_items')->where('id', $destinations->id)->update(['menu_type' => 'mega']);

            $now = now();
            $headerChildren = [
                ['East India', '/yatras?region=east'],
                ['West India', '/yatras?region=west'],
                ['North India', '/yatras?region=north'],
                ['South India', '/yatras?region=south'],
                ['International', '/yatras?type=international'],
            ];
            DB::table('menu_items')->insert(array_map(
                fn ($item, $index) => [
                    'parent_id' => $destinations->id,
                    'label' => $item[0],
                    'url' => $item[1],
                    'location' => 'header',
                    'menu_type' => 'link',
                    'footer_column' => 'Explore',
                    'column_order' => 0,
                    'sort_order' => $index,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                $headerChildren,
                array_keys($headerChildren)
            ));
        }

        $now = now();
        $footerDestinations = [
            ['East India', '/yatras?region=east'],
            ['West India', '/yatras?region=west'],
            ['North India', '/yatras?region=north'],
            ['South India', '/yatras?region=south'],
            ['International', '/yatras?type=international'],
        ];
        DB::table('menu_items')->insert(array_map(
            fn ($item, $index) => [
                'label' => $item[0],
                'url' => $item[1],
                'location' => 'footer',
                'menu_type' => 'link',
                'footer_column' => 'Destinations',
                'column_order' => 1,
                'sort_order' => $index,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            $footerDestinations,
            array_keys($footerDestinations)
        ));
    }

    public function down(): void
    {
        DB::table('menu_items')
            ->where('location', 'header')
            ->whereIn('url', ['/yatras?region=east', '/yatras?region=west', '/yatras?region=north', '/yatras?region=south', '/yatras?type=international'])
            ->delete();
        DB::table('menu_items')
            ->where('location', 'footer')
            ->where('footer_column', 'Destinations')
            ->whereIn('url', ['/yatras?region=east', '/yatras?region=west', '/yatras?region=north', '/yatras?region=south', '/yatras?type=international'])
            ->delete();
        DB::table('menu_items')->where('location', 'header')->where('label', 'Destinations')->update(['menu_type' => 'link']);

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropIndex('menu_items_navigation_order_index');
            $table->dropColumn(['parent_id', 'menu_type', 'footer_column', 'column_order']);
        });
    }
};
