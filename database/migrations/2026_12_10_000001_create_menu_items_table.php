<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('url', 1024);
            $table->string('location', 20);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['location', 'is_active', 'sort_order']);
        });

        $now = now();
        $items = [
            ['Home', '/', 'header'],
            ['About Us', '/about-us', 'header'],
            ['Destinations', '/yatras', 'header'],
            ['Special Yatras', '/yatras?special=1', 'header'],
            ['Transport Rental', '/transport-rental', 'header'],
            ['Blog', '/blog', 'header'],
            ['Contact Us', '/contact', 'header'],
            ['Home', '/', 'footer'],
            ['All Yatras', '/yatras', 'footer'],
            ['Special Yatras', '/yatras?special=1', 'footer'],
            ['About Us', '/about-us', 'footer'],
            ['Our Guides', '/our-guides', 'footer'],
            ['Transport Rental', '/transport-rental', 'footer'],
            ['FAQs', '/faqs', 'footer'],
            ['News & Blog', '/blog', 'footer'],
            ['Contact Us', '/contact', 'footer'],
            ['Privacy Policy', '/page/privacy-policy', 'footer'],
            ['Terms & Conditions', '/page/terms-and-conditions', 'footer'],
        ];

        DB::table('menu_items')->insert(array_map(
            fn ($item, $index) => [
                'label' => $item[0],
                'url' => $item[1],
                'location' => $item[2],
                'sort_order' => $index,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            $items,
            array_keys($items)
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
