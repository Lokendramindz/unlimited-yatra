<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Banner;
use App\Models\Fleet;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\MenuItem;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Models\Yatra;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::create(['key' => 'email', 'value' => 'admin@example.com']);
        Mail::fake();
    }

    public function test_homepage_returns_seo_metadata(): void
    {
        Banner::create([
            'title' => 'Travel India in Comfort & Style',
            'image' => 'hero-test.jpg',
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('<meta name="description"', false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('TravelAgency', false)
            ->assertSee('Travel India in Comfort &amp; Style', false)
            ->assertSee('md:text-[3rem] md:leading-none', false);
    }

    public function test_admin_can_reset_password_from_admin_panel(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'password' => Hash::make('OldPass1!'),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.account.password'))
            ->assertOk()
            ->assertSee('Reset Admin Password');

        $this->actingAs($admin)->put(route('admin.account.password.update'), [
            'current_password' => 'OldPass1!',
            'password' => 'NewPass2!',
            'password_confirmation' => 'NewPass2!',
        ])->assertSessionHas('success');

        $this->assertTrue(Hash::check('NewPass2!', $admin->fresh()->password));
    }

    public function test_admin_can_upload_a_rich_text_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.rich-text.upload-image'), [
                'image' => UploadedFile::fake()->image('rich-text.png', 800, 600),
            ])
            ->assertOk()
            ->assertJsonStructure(['url']);
    }

    public function test_admin_can_save_a_yatra_with_daily_itinerary_content(): void
    {
        $category = Category::create(['name' => 'Varanasi', 'slug' => 'varanasi']);
        $secondCategory = Category::create(['name' => 'Sacred Cities', 'slug' => 'sacred-cities']);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.resource.create', 'yatras'))
            ->assertOk()
            ->assertSee('data-add-day', false)
            ->assertSee('itinerary_days[0][title]', false)
            ->assertSee('data-rich-text-editor', false)
            ->assertSee('data-faq-editor', false)
            ->assertSee('data-category-picker', false)
            ->assertSee('data-hotel-editor', false)
            ->assertSee('hotel_options[luxury][0][nights]', false);

        $this->from(route('admin.resource.create', 'yatras'))
            ->post(route('admin.resource.store', 'yatras'), [
                'title' => 'Incomplete hotel test',
                'destination' => 'Kathmandu',
                'duration_days' => 1,
                'hotel_options' => [
                    'luxury' => [['nights' => '', 'description' => 'The Soaltee Kathmandu']],
                ],
            ])
            ->assertSessionHasErrors([
                'hotel_options.luxury.0.nights' => 'Enter the number of nights for this hotel.',
            ]);

        $days = [
            ['title' => 'Day 1 - Arrival', 'content' => 'Arrive and <strong>visit</strong> the temple.'],
            ['title' => 'Day 2 - Darshan', 'content' => 'Attend <strong>morning darshan</strong> and depart.'],
        ];
        $faqs = [
            ['question' => 'Can the trip be customized?', 'answer' => '<p>Yes, the <strong>itinerary</strong> can be tailored.</p><script>alert(3)</script>'],
        ];

        $this->post(route('admin.resource.store', 'yatras'), [
            'title' => 'Test pilgrimage itinerary',
            'destination' => 'Varanasi',
            'duration_days' => 2,
            'duration_nights' => 1,
            'category_ids' => [$category->id, $secondCategory->id],
            'is_active' => '1',
            'description' => '<p>Overview with <strong onclick="alert(2)">important details</strong>.</p><script>alert(1)</script>',
            'itinerary_days' => $days,
            'hotel_options' => [
                'luxury' => [
                    ['nights' => 4, 'description' => 'The Soaltee Kathmandu or similar in Kathmandu'],
                ],
                'comfort' => [
                    ['nights' => 1, 'description' => 'Sarangkot Mountain Lodge or similar in Pokhara'],
                ],
            ],
            'faqs' => $faqs,
        ])->assertRedirect(route('admin.resource.index', 'yatras'));

        $this->assertDatabaseHas('yatras', [
            'slug' => 'test-pilgrimage-itinerary',
            'description' => '<p>Overview with <strong>important details</strong>.</p>',
            'itinerary' => json_encode($days, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'faqs' => json_encode([
                ['question' => 'Can the trip be customized?', 'answer' => '<p>Yes, the <strong>itinerary</strong> can be tailored.</p>'],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
        $yatra = Yatra::where('slug', 'test-pilgrimage-itinerary')->firstOrFail();
        $this->assertSame([
            'luxury' => [
                ['nights' => 4, 'description' => 'The Soaltee Kathmandu or similar in Kathmandu'],
            ],
            'comfort' => [
                ['nights' => 1, 'description' => 'Sarangkot Mountain Lodge or similar in Pokhara'],
            ],
        ], $yatra->hotel_options);
        $this->assertSame([$category->id, $secondCategory->id], $yatra->categories->modelKeys());
        $this->assertDatabaseHas('category_yatra', ['category_id' => $category->id, 'yatra_id' => $yatra->id]);
        $this->assertDatabaseHas('category_yatra', ['category_id' => $secondCategory->id, 'yatra_id' => $yatra->id]);
        $editForm = $this->get(route('admin.resource.edit', ['yatras', $yatra->id]))->assertOk();
        foreach ([$category->id, $secondCategory->id] as $selectedCategoryId) {
            $this->assertMatchesRegularExpression(
                '/name="category_ids\[\]" value="'.$selectedCategoryId.'"\s+checked/',
                $editForm->getContent()
            );
        }

        $this->get(route('yatras.show', 'test-pilgrimage-itinerary'))
            ->assertOk()
            ->assertSee('href="#overview"', false)
            ->assertSee('<section id="itinerary"', false)
            ->assertSee('Hotel Categories')
            ->assertSee('Luxury (5 Star)')
            ->assertSee('4 Nights')
            ->assertSee('The Soaltee Kathmandu or similar in Kathmandu')
            ->assertSee('Comfort (4 Star)')
            ->assertSee('<strong>important details</strong>', false)
            ->assertSee('<strong>morning darshan</strong>', false)
            ->assertSee('<strong>itinerary</strong>', false)
            ->assertSee('Can the trip be customized?')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('onclick=', false)
            ->assertDontSee('x-show="tab', false)
            ->assertSee('Share your experience')
            ->assertSee('Day 1 - Arrival')
            ->assertSee('Arrive and <strong>visit</strong> the temple.', false)
            ->assertSee('Day 2 - Darshan')
            ->assertSee('Attend <strong>morning darshan</strong> and depart.', false);
        $this->get(route('yatras.index', ['category' => $secondCategory->slug]))
            ->assertOk()
            ->assertSee('Test pilgrimage itinerary');

        $yatraId = $yatra->id;
        $this->from(route('yatras.show', 'test-pilgrimage-itinerary'))
            ->post(route('reviews.yatras.store', 'test-pilgrimage-itinerary'), [
                'reviewer_name' => 'Yatra Guest',
                'email' => 'guest@example.com',
                'rating' => 4,
                'body' => 'The itinerary and group support were very helpful.',
            ])->assertRedirect(route('yatras.show', 'test-pilgrimage-itinerary'));
        $this->assertDatabaseHas('reviews', ['yatra_id' => $yatraId, 'rating' => 4, 'is_approved' => false]);

        $this->get(route('yatras.index', ['view' => 'list']))
            ->assertOk()
            ->assertSee('aria-label="List view"', false)
            ->assertSee('flex flex-col gap-4', false);
    }

    public function test_admin_can_save_and_publicly_render_rich_text_faq_answers(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->get(route('admin.resource.create', 'faqs'))
            ->assertOk()
            ->assertSee('data-rich-text-editor', false);

        $this->from(route('admin.resource.create', 'faqs'))
            ->post(route('admin.resource.store', 'faqs'), [
                'question' => 'Can I book by phone?',
                'answer' => '',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('answer');

        $this->post(route('admin.resource.store', 'faqs'), [
            'question' => 'Can I book by phone?',
            'answer' => '<p>Yes, <strong>call us</strong>.</p><script>alert(1)</script>',
            'is_active' => '1',
        ])->assertRedirect(route('admin.resource.index', 'faqs'));

        $this->assertDatabaseHas('faqs', [
            'question' => 'Can I book by phone?',
            'answer' => '<p>Yes, <strong>call us</strong>.</p>',
        ]);
        $this->get(route('faqs'))
            ->assertOk()
            ->assertSee('<strong>call us</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_yatra_related_section_can_show_six_packages(): void
    {
        $category = Category::create([
            'name' => 'Six package category',
            'slug' => 'six-package-category',
            'type' => 'domestic',
        ]);
        Yatra::create([
            'category_id' => $category->id,
            'title' => 'Current package',
            'slug' => 'current-package',
            'destination' => 'Varanasi',
            'is_active' => true,
        ]);
        for ($index = 1; $index <= 6; $index++) {
            Yatra::create([
                'category_id' => $category->id,
                'title' => 'Related package '.$index,
                'slug' => 'related-package-'.$index,
                'destination' => 'Varanasi',
                'is_active' => true,
            ]);
        }

        $response = $this->get(route('yatras.show', 'current-package'))->assertOk();
        $response->assertSee('lg:grid-cols-4', false);
        $response->assertSee('Hotel details for this category are available on request.');
        for ($index = 1; $index <= 6; $index++) {
            $response->assertSee('Related package '.$index);
        }
    }

    public function test_yatra_detail_shows_featured_yatras_in_a_popular_slider(): void
    {
        $currentCategory = Category::create([
            'name' => 'Current category',
            'slug' => 'current-category',
            'type' => 'domestic',
        ]);
        $popularCategory = Category::create([
            'name' => 'Popular category',
            'slug' => 'popular-category',
            'type' => 'domestic',
        ]);
        Yatra::create([
            'category_id' => $currentCategory->id,
            'title' => 'Current package',
            'slug' => 'current-package',
            'destination' => 'Varanasi',
            'is_active' => true,
        ]);
        Yatra::create([
            'category_id' => $popularCategory->id,
            'title' => 'Featured popular package',
            'slug' => 'featured-popular-package',
            'destination' => 'Kedarnath',
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->get(route('yatras.show', 'current-package'))
            ->assertOk()
            ->assertSee('Popular Yatras')
            ->assertSee('popularYatraSwiper', false)
            ->assertSee('Featured popular package');
    }

    public function test_guide_profiles_can_link_to_facebook_and_instagram(): void
    {
        Guide::create([
            'name' => 'Guide with social profiles',
            'designation' => 'Yatra leader',
            'bio' => 'Experienced guide.',
            'facebook_url' => 'https://facebook.com/example-guide',
            'instagram_url' => 'https://instagram.com/example-guide',
            'is_active' => true,
        ]);

        $this->get(route('guides'))
            ->assertOk()
            ->assertSee('href="https://facebook.com/example-guide"', false)
            ->assertSee('href="https://instagram.com/example-guide"', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('guideSwiper', false)
            ->assertSee('href="https://facebook.com/example-guide"', false)
            ->assertSee('href="https://instagram.com/example-guide"', false);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.resource.create', 'guides'))
            ->assertOk()
            ->assertSee('name="facebook_url"', false)
            ->assertSee('name="instagram_url"', false);
    }

    public function test_admin_can_filter_yatras_by_search_status_type_category_and_featured(): void
    {
        $domestic = Category::create([
            'name' => 'Pilgrimage',
            'slug' => 'filter-pilgrimage',
            'type' => 'domestic',
        ]);
        $international = Category::create([
            'name' => 'International',
            'slug' => 'filter-international',
            'type' => 'international',
        ]);

        Yatra::create([
            'category_id' => $domestic->id,
            'title' => 'Sacred Journey',
            'slug' => 'filter-sacred-journey',
            'destination' => 'Varanasi',
            'is_active' => true,
            'is_featured' => true,
        ]);
        Yatra::create([
            'category_id' => $domestic->id,
            'title' => 'Inactive Varanasi Tour',
            'slug' => 'filter-inactive-varanasi',
            'destination' => 'Varanasi',
            'is_active' => false,
            'is_featured' => true,
        ]);
        Yatra::create([
            'category_id' => $international->id,
            'title' => 'International Sacred Journey',
            'slug' => 'filter-international-journey',
            'destination' => 'Nepal',
            'is_active' => true,
            'is_featured' => false,
        ]);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.resource.index', ['yatras', 'search' => 'Sacred', 'status' => 'active', 'type' => 'domestic', 'category_id' => $domestic->id, 'featured' => 'yes']))
            ->assertOk()
            ->assertSee('Sacred Journey')
            ->assertDontSee('Inactive Varanasi Tour')
            ->assertDontSee('International Sacred Journey')
            ->assertSee('name="search" value="Sacred"', false)
            ->assertSee('for="filter-status"', false);

        $this->get(route('admin.resource.index', ['yatras', 'search' => 'Varanasi']))
            ->assertOk()
            ->assertSee('Sacred Journey')
            ->assertSee('Inactive Varanasi Tour')
            ->assertDontSee('International Sacred Journey');
    }

    public function test_admin_listing_search_works_for_non_yatra_resources(): void
    {
        Fleet::create(['name' => 'Searchable Coach']);
        Fleet::create(['name' => 'Different Vehicle']);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.resource.index', ['resource' => 'fleets', 'search' => 'Searchable']))
            ->assertOk()
            ->assertSee('name="search"', false)
            ->assertSee('Searchable Coach')
            ->assertDontSee('Different Vehicle');
    }

    public function test_admin_manages_dynamic_header_and_footer_navigation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->get(route('admin.resource.create', 'header-menus'))
            ->assertOk()
            ->assertSee('Header Menu')
            ->assertSee('Footer Menu')
            ->assertSee('placeholder="/about-us or https://example.com"', false);

        $this->post(route('admin.resource.store', 'header-menus'), [
            'label' => 'Header custom link',
            'url' => '/custom-header',
            'menu_type' => 'dropdown',
            'sort_order' => 100,
            'is_active' => '1',
        ])->assertRedirect(route('admin.resource.index', 'header-menus'));

        $parent = MenuItem::where('label', 'Header custom link')->firstOrFail();
        $this->post(route('admin.resource.store', 'header-menus'), [
            'label' => 'Header child link',
            'url' => '/custom-header-child',
            'parent_id' => $parent->id,
            'menu_type' => 'link',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.resource.index', 'header-menus'));

        $this->post(route('admin.resource.store', 'footer-menus'), [
            'label' => 'Footer custom link',
            'url' => '/custom-footer',
            'footer_column' => 'Destinations',
            'column_order' => 1,
            'sort_order' => 100,
            'is_active' => '1',
        ])->assertRedirect(route('admin.resource.index', 'footer-menus'));

        $this->assertDatabaseHas('menu_items', ['label' => 'Header custom link', 'location' => 'header']);
        $this->assertDatabaseHas('menu_items', ['label' => 'Header child link', 'parent_id' => $parent->id]);
        $this->assertDatabaseHas('menu_items', ['label' => 'Footer custom link', 'location' => 'footer']);

        $this->get(route('admin.resource.index', 'header-menus'))
            ->assertOk()
            ->assertSee('Header custom link')
            ->assertDontSee('Footer custom link');
        $this->get(route('admin.resource.index', 'footer-menus'))
            ->assertOk()
            ->assertSee('Footer custom link')
            ->assertDontSee('Header custom link');
        $this->get(route('admin.resource.edit', ['footer-menus', $parent->id]))->assertNotFound();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-menu-type="mega"', false)
            ->assertSee('href="/yatras?region=east"', false)
            ->assertSee('Header custom link')
            ->assertSee('href="/custom-header"', false)
            ->assertSee('Header child link')
            ->assertSee('data-menu-type="dropdown"', false)
            ->assertSee('Footer custom link')
            ->assertSee('href="/custom-footer"', false)
            ->assertSee('Destinations');

        $this->from(route('admin.resource.create', 'header-menus'))
            ->post(route('admin.resource.store', 'header-menus'), [
                'label' => 'Unsafe link',
                'url' => 'javascript:alert(1)',
                'menu_type' => 'link',
                'sort_order' => 101,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('url');

        $this->assertDatabaseMissing('menu_items', ['label' => 'Unsafe link']);
        $this->assertTrue(MenuItem::where('label', 'Header custom link')->exists());
    }

    public function test_transport_listing_detail_and_booking_enquiry_work(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->get(route('admin.resource.create', 'fleets'))
            ->assertOk()
            ->assertSee('name="baggage_capacity"', false)
            ->assertSee('name="seat_count"', false)
            ->assertSee('name="features"', false)
            ->assertSee('name="is_popular"', false)
            ->assertSee('data-faq-editor', false);

        $this->post(route('admin.resource.store', 'fleets'), [
            'name' => 'Admin Fleet Vehicle',
            'vehicle_class' => 'MPV',
            'seat_count' => 6,
            'capacity' => '6 Guests',
            'baggage_capacity' => '4 Bags',
            'air_conditioning' => '1',
            'driver_included' => '1',
            'description' => 'A comfortable vehicle.',
            'features' => "Air conditioned\nGPS enabled",
            'details' => 'Detailed admin vehicle description.',
            'is_popular' => '1',
            'is_active' => '1',
            'faqs' => [['question' => 'Can I book a multi-day route?', 'answer' => 'Yes, request a route-specific quote.']],
        ])->assertRedirect(route('admin.resource.index', 'fleets'));

        $this->assertDatabaseHas('fleets', [
            'slug' => 'admin-fleet-vehicle',
            'vehicle_class' => 'MPV',
            'seat_count' => 6,
            'baggage_capacity' => '4 Bags',
            'is_popular' => true,
        ]);

        $this->assertDatabaseHas('fleets', [
            'slug' => 'admin-fleet-vehicle',
            'faqs' => json_encode([['question' => 'Can I book a multi-day route?', 'answer' => 'Yes, request a route-specific quote.']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Admin Fleet Vehicle')
            ->assertSee(route('fleet.show', 'admin-fleet-vehicle'))
            ->assertSee('h-full w-full object-cover object-center', false);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('fleet.show', 'admin-fleet-vehicle'));

        $this->get(route('fleet', ['vehicle_class' => 'MPV']))
            ->assertOk()
            ->assertSee('Admin Fleet Vehicle')
            ->assertDontSee('Test Pilgrimage Van');

        $this->get(route('fleet', ['passengers' => 10]))
            ->assertOk()
            ->assertDontSee('Admin Fleet Vehicle')
            ->assertDontSee('Test Pilgrimage Van');

        $this->get(route('fleet', ['popular' => 1]))
            ->assertOk()
            ->assertSee('Admin Fleet Vehicle');

        $this->get('/our-fleet')->assertStatus(301)->assertRedirect(route('fleet'));

        $fleet = Fleet::create([
            'name' => 'Test Pilgrimage Van',
            'slug' => 'test-pilgrimage-van',
            'vehicle_class' => 'Tempo Traveller',
            'seat_count' => 8,
            'capacity' => '8 Guests',
            'baggage_capacity' => '6 Bags',
            'description' => 'Comfortable vehicle for pilgrimage routes.',
            'details' => 'Air-conditioned vehicle with an experienced driver.',
            'features' => "Air conditioned\nGPS enabled",
            'is_active' => true,
            'is_popular' => true,
        ]);

        $this->get(route('fleet'))
            ->assertOk()
            ->assertSee('6 seats')
            ->assertDontSee('6 Guests')
            ->assertSee('Test Pilgrimage Van')
            ->assertSee(route('fleet.show', $fleet->slug));

        $this->get(route('fleet', ['view' => 'list']))
            ->assertOk()
            ->assertSee('aria-label="List view"', false)
            ->assertSee('flex flex-col gap-4', false);

        $this->get('/our-fleet/'.$fleet->slug)
            ->assertStatus(301)
            ->assertRedirect(route('fleet.show', $fleet->slug));

        $this->get(route('fleet.show', $fleet->slug))
            ->assertOk()
            ->assertSee('Request a vehicle booking')
            ->assertSee('Air conditioned')
            ->assertSee('Vehicle rental FAQs')
            ->assertSee('How is the rental price calculated?')
            ->assertSee('FAQPage', false)
            ->assertSee('Share your experience')
            ->assertSee('name="fleet_id" value="'.$fleet->id.'"', false);

        $reviewData = [
            'reviewer_name' => 'Asha Sharma',
            'email' => 'asha@example.com',
            'rating' => 5,
            'title' => 'Comfortable pilgrimage ride',
            'body' => 'The vehicle was clean and the driver handled our pilgrimage route very well.',
        ];
        $this->from(route('fleet.show', $fleet->slug))
            ->post(route('reviews.fleet.store', $fleet->slug), $reviewData)
            ->assertRedirect(route('fleet.show', $fleet->slug));

        $review = Review::where('fleet_id', $fleet->id)->firstOrFail();
        $this->assertFalse($review->is_approved);
        $this->get(route('fleet.show', $fleet->slug))->assertDontSee('Comfortable pilgrimage ride');

        $this->put(route('admin.resource.update', ['reviews', $review->id]), $reviewData + [
            'yatra_id' => '',
            'fleet_id' => $fleet->id,
            'is_approved' => '1',
            'is_featured' => '1',
        ])->assertRedirect(route('admin.resource.index', 'reviews'));

        $this->get(route('fleet.show', $fleet->slug))
            ->assertOk()
            ->assertSee('Comfortable pilgrimage ride')
            ->assertSee('Featured review')
            ->assertSee('1 approved review(s)');

        $this->from(route('fleet.show', $fleet->slug))->post(route('enquiry.store'), [
            'fleet_id' => $fleet->id,
            'name' => 'Pilgrim Test',
            'phone' => '+919876543210',
            'email' => 'pilgrim@example.com',
            'travel_date' => '2026-12-01',
            'travellers' => 6,
            'pickup_location' => 'Jaipur Airport',
            'dropoff_location' => 'Varanasi Hotel',
            'message' => 'One-way pilgrimage transport booking.',
        ])->assertRedirect(route('fleet.show', $fleet->slug));

        $this->assertDatabaseHas('enquiries', [
            'fleet_id' => $fleet->id,
            'pickup_location' => 'Jaipur Airport',
            'dropoff_location' => 'Varanasi Hotel',
            'name' => 'Pilgrim Test',
        ]);

        $this->get(route('admin.resource.index', 'enquiries'))
            ->assertOk()
            ->assertSee('Test Pilgrimage Van')
            ->assertSee('Jaipur Airport')
            ->assertSee('Varanasi Hotel');
    }

    public function test_vehicle_gallery_allows_up_to_five_images_and_shows_them_publicly(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->get(route('admin.resource.create', 'fleets'))
            ->assertOk()
            ->assertSee('Additional vehicle photos (up to 5)')
            ->assertSee('data-max-images="5"', false);

        $photos = [];
        for ($index = 1; $index <= 5; $index++) {
            $photos[] = UploadedFile::fake()->image('vehicle-'.$index.'.jpg');
        }

        $this->post(route('admin.resource.store', 'fleets'), [
            'name' => 'Gallery Vehicle',
            'slug' => 'gallery-vehicle',
            'is_active' => '1',
            'gallery' => $photos,
        ])->assertRedirect(route('admin.resource.index', 'fleets'));

        $fleet = Fleet::where('slug', 'gallery-vehicle')->firstOrFail();
        $this->assertCount(5, $fleet->gallery);

        $this->get(route('fleet.show', $fleet->slug))
            ->assertOk()
            ->assertSee('More photos of this vehicle')
            ->assertSee('Gallery Vehicle additional photo 5');

        $this->put(route('admin.resource.update', ['resource' => 'fleets', 'id' => $fleet->id]), [
            'name' => $fleet->name,
            'is_active' => '1',
            'remove_gallery' => [$fleet->gallery[0]],
            'gallery' => [UploadedFile::fake()->image('replacement.jpg')],
        ])->assertRedirect(route('admin.resource.index', 'fleets'));

        $fleet->refresh();
        $this->assertCount(5, $fleet->gallery);

        $this->from(route('admin.resource.edit', ['resource' => 'fleets', 'id' => $fleet->id]))
            ->put(route('admin.resource.update', ['resource' => 'fleets', 'id' => $fleet->id]), [
                'name' => $fleet->name,
                'gallery' => [UploadedFile::fake()->image('sixth.jpg')],
            ])
            ->assertSessionHasErrors('gallery');

        $this->get(route('fleet'))
            ->assertOk()
            ->assertSee('h-full w-full object-cover object-center', false);
    }
}
