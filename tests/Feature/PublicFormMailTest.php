<?php

namespace Tests\Feature;

use App\Mail\AdminFormSubmissionMail;
use App\Mail\CustomerThankYouMail;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Fleet;
use App\Models\Setting;
use App\Models\User;
use App\Models\Yatra;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicFormMailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::create(['key' => 'email', 'value' => 'admin@example.com']);
        Mail::fake();
    }

    public function test_enquiry_sends_admin_notification_and_customer_confirmation(): void
    {
        Setting::create(['key' => 'header_logo', 'value' => 'site/header-logo.png']);
        Setting::create(['key' => 'footer_logo', 'value' => 'site/footer-logo.png']);

        $this->post(route('enquiry.store'), [
            'name' => 'Asha Sharma',
            'phone' => '+919876543210',
            'email' => 'asha@example.com',
            'message' => 'Please share yatra details.',
        ])->assertSessionHas('success');

        Mail::assertSent(AdminFormSubmissionMail::class, function ($mail) {
            $mail->assertSeeInText('Asha Sharma');

            return $mail->formName === 'Enquiry'
                && $mail->hasTo('admin@example.com')
                && str_contains($mail->render(), 'New website submission')
                && str_contains($mail->render(), 'storage/site/footer-logo.png')
                && ! str_contains($mail->render(), 'storage/site/header-logo.png');
        });
        Mail::assertSent(CustomerThankYouMail::class, function ($mail) {
            $mail->assertSeeInText('Our yatra expert will contact you shortly.');

            return $mail->hasTo('asha@example.com')
                && str_contains($mail->render(), 'Our yatra expert will contact you shortly.')
                && str_contains($mail->render(), 'storage/site/footer-logo.png')
                && ! str_contains($mail->render(), 'storage/site/header-logo.png');
        });
    }

    public function test_newsletter_subscription_sends_both_emails_and_marks_popup_success(): void
    {
        $this->from(route('home'))->post(route('subscribe'), [
            'name' => 'Asha Sharma',
            'phone' => '9876543210',
            'email' => 'subscriber@example.com',
        ])->assertRedirect(route('home'))
            ->assertSessionHas('popup_subscribed', true);

        $this->assertDatabaseHas('subscribers', [
            'email' => 'subscriber@example.com',
            'name' => 'Asha Sharma',
            'phone' => '+91 9876543210',
        ]);
        Mail::assertSent(AdminFormSubmissionMail::class, fn ($mail) => $mail->formName === 'Newsletter subscription'
            && $mail->hasTo('admin@example.com'));
        Mail::assertSent(CustomerThankYouMail::class, fn ($mail) => $mail->hasTo('subscriber@example.com'));
    }

    public function test_footer_newsletter_signup_still_accepts_email_only(): void
    {
        $this->post(route('subscribe'), [
            'email' => 'footer-subscriber@example.com',
        ])->assertRedirect()
            ->assertSessionHas('popup_subscribed', true);

        $this->assertDatabaseHas('subscribers', [
            'email' => 'footer-subscriber@example.com',
            'name' => null,
            'phone' => null,
        ]);
    }

    public function test_yatra_and_transport_reviews_send_both_emails(): void
    {
        $category = Category::create([
            'name' => 'Email test category',
            'slug' => 'email-test-category',
            'type' => 'domestic',
        ]);
        $yatra = Yatra::create([
            'category_id' => $category->id,
            'title' => 'Email test yatra',
            'slug' => 'email-test-yatra',
            'destination' => 'Varanasi',
            'is_active' => true,
        ]);
        $fleet = Fleet::create([
            'name' => 'Email test vehicle',
            'slug' => 'email-test-vehicle',
            'is_active' => true,
        ]);

        $this->post(route('reviews.yatras.store', $yatra->slug), [
            'reviewer_name' => 'Yatra Guest',
            'email' => 'yatra-guest@example.com',
            'rating' => 5,
            'body' => 'This was a wonderful pilgrimage experience.',
        ])->assertSessionHas('review_submitted');

        $this->post(route('reviews.fleet.store', $fleet->slug), [
            'reviewer_name' => 'Transport Guest',
            'email' => 'transport-guest@example.com',
            'rating' => 4,
            'body' => 'The vehicle was comfortable and on time.',
        ])->assertSessionHas('review_submitted');

        Mail::assertSent(AdminFormSubmissionMail::class, 2);
        Mail::assertSent(CustomerThankYouMail::class, 2);
        Mail::assertSent(CustomerThankYouMail::class, fn ($mail) => $mail->hasTo('yatra-guest@example.com'));
        Mail::assertSent(CustomerThankYouMail::class, fn ($mail) => $mail->hasTo('transport-guest@example.com'));
    }

    public function test_customer_email_is_required_for_enquiry_confirmation(): void
    {
        $this->post(route('enquiry.store'), [
            'name' => 'Guest',
            'phone' => '+919876543210',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('enquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_ajax_enquiry_returns_json_and_combines_country_code(): void
    {
        $this->postJson(route('enquiry.store'), [
            'name' => 'Asha Sharma',
            'phone' => '9876543210',
            'country_code' => '91',
            'email' => 'asha@example.com',
            'source_form' => 'Yatra enquiry modal',
        ])->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('enquiries', [
            'phone' => '+91 9876543210',
            'source_form' => 'Yatra enquiry modal',
        ]);
    }

    public function test_contact_form_validation_does_not_open_entry_popup(): void
    {
        $this->from(route('contact'))->post(route('enquiry.store'), [
            'name' => 'Guest',
            'phone' => '+919876543210',
            'email' => 'invalid-email',
            'source_form' => 'Contact page enquiry form',
        ])->assertRedirect(route('contact'))
            ->assertSessionHasErrors('email');

        $response = $this->get(route('contact'));
        $response->assertOk()
            ->assertSee('const submittedFromPopup = false;', false);
    }

    public function test_enquiry_rejects_malicious_name_and_phone_and_records_source_flags(): void
    {
        $this->from('/yatras/varanasi-yatra')->post(route('enquiry.store'), [
            'name' => '<script>alert(1)</script>',
            'phone' => '+919876543210',
            'email' => 'guest@example.com',
            'source_form' => 'Yatra detail enquiry form',
        ])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('enquiries', 0);

        $this->from('/yatras/varanasi-yatra')->post(route('enquiry.store'), [
            'name' => 'Asha Sharma',
            'phone' => '+919876543210',
            'email' => 'GUEST@example.com',
            'source_form' => 'Yatra detail enquiry form',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('enquiries', [
            'name' => 'Asha Sharma',
            'email' => 'guest@example.com',
            'source_form' => 'Yatra detail enquiry form',
            'source_page' => '/yatras/varanasi-yatra',
        ]);
    }

    public function test_admin_can_configure_entry_and_exit_popup(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('type="email"', false)
            ->assertSee('Site/admin email');

        $this->actingAs($admin)
            ->get(route('admin.website-settings'))
            ->assertOk()
            ->assertSee('Entry / exit popup')
            ->assertSee('name="popup_trigger"', false)
            ->assertSee('name="popup_trust_message"', false)
            ->assertSee('name="popup_privacy_label"', false)
            ->assertSee('name="popup_privacy_link"', false)
            ->assertSee('name="popup_image"', false);

        $this->from(route('admin.website-settings'))->post(route('admin.website-settings.update'), [
            'popup_enabled' => '0',
            'popup_trigger' => 'exit',
            'popup_delay_seconds' => '8',
            'popup_title' => 'Plan your next yatra',
            'popup_message' => 'Leave your email to receive trip updates.',
            'popup_button_text' => 'Send updates',
            'popup_trust_message' => 'Talk to our travel experts.',
            'popup_privacy_label' => 'View privacy details',
            'popup_privacy_link' => 'https://example.com/privacy',
        ])->assertRedirect(route('admin.website-settings'));

        $this->assertDatabaseHas('settings', ['key' => 'popup_enabled', 'value' => '0']);
        $this->assertDatabaseHas('settings', ['key' => 'popup_trigger', 'value' => 'exit']);
        $this->assertDatabaseHas('settings', ['key' => 'popup_delay_seconds', 'value' => '8']);
        $this->assertDatabaseHas('settings', ['key' => 'popup_privacy_link', 'value' => 'https://example.com/privacy']);
        $this->get(route('home'))->assertDontSee('id="site-intent-popup"', false);
    }

    public function test_popup_uses_the_default_illustration_when_no_image_is_uploaded(): void
    {
        Setting::create(['key' => 'popup_trust_message', 'value' => 'A promise from our travel team.']);
        Setting::create(['key' => 'popup_privacy_label', 'value' => 'Read the privacy notice']);
        Setting::create(['key' => 'popup_privacy_link', 'value' => 'https://example.com/privacy']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('images/pilgrimage-popup.svg')
            ->assertSee('Personalized consultation')
            ->assertSee('Get your dream trip planned by experts')
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('A promise from our travel team.')
            ->assertSee('Read the privacy notice')
            ->assertSee('href="https://example.com/privacy"', false);
    }

    public function test_pinterest_url_can_be_saved_and_shown_on_the_site(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Pinterest URL');

        $this->post(route('admin.settings.update'), [
            'email' => 'admin@example.com',
            'pinterest' => 'https://www.pinterest.com/unlimitedyatra',
        ])->assertRedirect(route('admin.settings'));

        $this->assertDatabaseHas('settings', [
            'key' => 'pinterest',
            'value' => 'https://www.pinterest.com/unlimitedyatra',
        ]);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="https://www.pinterest.com/unlimitedyatra"', false)
            ->assertSee('aria-label="Pinterest"', false);
    }
}
