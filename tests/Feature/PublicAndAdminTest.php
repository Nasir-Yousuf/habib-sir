<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Booking;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Gallery;
use App\Models\SiteSetting;
use App\Models\Tour;
use App\Models\TourItinerary;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PublicAndAdminTest extends TestCase
{
    public function test_homepage_loads_successfully_with_brand_content(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Bongo Tanbo Travels');
        $response->assertSee('The Sundarbans');
        $response->assertSee('Bangladesh Tourism Board');
        $response->assertSee('application/ld+json', false);
    }

    public function test_about_page_loads_with_joint_venture_details(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('About Bongo Tanbo Travels');
        $response->assertSee('Bangladesh–Japan');
        $response->assertSee('Bangladesh Tourism Board');
    }

    public function test_tours_catalog_loads_with_filters_and_sorting(): void
    {
        $response = $this->get('/tours?sort=price_asc');
        $response->assertStatus(200);
        $response->assertSee('Our Tour Packages');
        $response->assertSee('Japan Standard Tour Itinerary');
        $response->assertSee('Price: Low to High');
    }

    public function test_single_tour_details_page_loads_with_itinerary_and_gallery(): void
    {
        $tour = Tour::first();
        $this->assertNotNull($tour);

        $response = $this->get('/tours/' . $tour->slug);
        $response->assertStatus(200);
        $response->assertSee($tour->title);
        $response->assertSee('Day-by-Day Itinerary');
        $response->assertSee('Inclusions');
        $response->assertSee('Tour Photo Gallery');
        $response->assertSee('TouristTrip');
    }

    public function test_destinations_catalog_and_single_destination_load(): void
    {
        $response = $this->get('/destinations');
        $response->assertStatus(200);
        $response->assertSee('Featured Destinations');

        $dest = Destination::first();
        $this->assertNotNull($dest);

        $showResponse = $this->get('/destinations/' . $dest->slug);
        $showResponse->assertStatus(200);
        $showResponse->assertSee($dest->name);
        $showResponse->assertSee('TouristDestination');
    }

    public function test_contact_page_loads(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
        $response->assertSee('Contact Bongo Tanbo Travels');
        $response->assertSee('Bangladesh Liaison Office');
        $response->assertSee('Japan Headquarters');
    }

    public function test_contact_form_submission(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Test Traveler',
            'email' => 'traveler@example.com',
            'phone' => '+8801700000000',
            'subject' => 'Sundarbans Tour Inquiry',
            'message' => 'Hello, I would like to book a 5-person tour next month.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'traveler@example.com',
            'name' => 'Test Traveler',
        ]);
    }

    public function test_booking_inquiry_submission_and_nullable_defaults(): void
    {
        $tour = Tour::first();

        // Standard submission
        $response = $this->post('/bookings', [
            'tour_id' => $tour->id,
            'customer_name' => 'John Smith',
            'customer_email' => 'john@example.com',
            'customer_phone' => '+8801800000000',
            'departure_date' => now()->addDays(14)->format('Y-m-d'),
            'adults_count' => 2,
            'children_count' => 1,
            'special_requests' => 'Vegetarian meals required',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('bookings', [
            'customer_email' => 'john@example.com',
            'customer_name' => 'John Smith',
            'tour_id' => $tour->id,
            'time_slot' => 'Flexible Schedule',
        ]);

        // Nullable counts/slot fallback without SQL NOT NULL crash
        $fallbackResponse = $this->post('/bookings', [
            'tour_id' => $tour->id,
            'customer_name' => 'Jane Doe',
            'customer_email' => 'jane@example.com',
            'customer_phone' => '+8801711111111',
            'adults_count' => null,
            'children_count' => null,
            'time_slot' => '',
        ]);

        $fallbackResponse->assertRedirect();
        $fallbackResponse->assertSessionHas('success');
        $this->assertDatabaseHas('bookings', [
            'customer_email' => 'jane@example.com',
            'adults_count' => 1,
            'children_count' => 0,
            'time_slot' => 'Flexible Schedule',
        ]);
    }

    public function test_unauthenticated_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $loginResponse = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Executive Analytics');

        $this->actingAs($admin)->get('/admin/tours')
            ->assertStatus(200)
            ->assertSee('Tour Packages Catalog');

        $this->actingAs($admin)->get('/admin/bookings')
            ->assertStatus(200)
            ->assertSee('Customer Booking Inquiries');
    }

    public function test_logged_in_customer_visiting_login_redirects_home_without_403(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($customer)->get('/login');
        $response->assertRedirect('/');
    }

    public function test_sitemap_and_dynamic_robots_txt(): void
    {
        $sitemapResponse = $this->get('/sitemap.xml');
        $sitemapResponse->assertStatus(200);
        $sitemapResponse->assertHeader('Content-Type', 'text/xml; charset=UTF-8');

        $robotsResponse = $this->get('/robots.txt');
        $robotsResponse->assertStatus(200);
        $robotsResponse->assertSee('Disallow: /admin/');
        $robotsResponse->assertSee('Disallow: /my-bookings');
        $robotsResponse->assertSee('Sitemap:');
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_input_sanitization_strips_malicious_xss(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Security Tester',
            'email' => 'security@example.com',
            'phone' => '+8801900000000',
            'subject' => '<script>alert("hack")</script>Inquiry',
            'message' => 'Hello <script>alert("xss")</script>world.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'security@example.com',
            'subject' => 'Inquiry',
            'message' => 'Hello world.',
        ]);
    }

    public function test_non_admin_user_is_forbidden_from_admin_dashboard(): void
    {
        $regularUser = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($regularUser)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_user_can_register_with_bcrypt_hashed_password(): void
    {
        $uniqueEmail = 'traveler_' . time() . '@example.com';
        $response = $this->post('/register', [
            'name' => 'John Traveler',
            'email' => $uniqueEmail,
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();

        $user = User::where('email', $uniqueEmail)->first();
        $this->assertNotNull($user);
        $this->assertEquals('customer', $user->role);
        $this->assertTrue(Hash::check('secret12345', $user->password));
    }

    public function test_guest_is_redirected_from_my_bookings_dashboard(): void
    {
        $this->get('/my-bookings')->assertRedirect('/login');
    }

    public function test_authenticated_traveler_can_view_my_bookings_cancel_pending_and_download_voucher(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $tour = Tour::first();

        $booking = Booking::create([
            'user_id' => $user->id,
            'tour_id' => $tour?->id,
            'booking_reference' => 'BTB-TEST-' . rand(1000, 9999),
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => '+8801700112233',
            'departure_date' => now()->addDays(20)->format('Y-m-d'),
            'adults_count' => 2,
            'children_count' => 0,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get('/my-bookings');
        $response->assertStatus(200);
        $response->assertSee($booking->booking_reference);
        $response->assertSee('My Bookings');
        $response->assertSee('footer-section', false);
        $response->assertDontSee('<!-- @endsection -->', false);

        $voucherResponse = $this->actingAs($user)->get('/bookings/' . $booking->booking_reference . '/voucher');
        $voucherResponse->assertStatus(200);
        $voucherResponse->assertSee($booking->booking_reference);
        $voucherResponse->assertSee('Tour Voucher');

        $cancelResponse = $this->actingAs($user)->post('/bookings/' . $booking->booking_reference . '/cancel');
        $cancelResponse->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_whatsapp_floating_pill_is_rendered_on_pages(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('floating-whatsapp-btn');
        $response->assertSee('wa.me');
        $response->assertSee('+8801577509112');
    }

    public function test_admin_responsive_pages_and_new_cms_pages_load_properly(): void
    {
        $admin = User::where('role', 'admin')->first();

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200)->assertSee('Executive Analytics');
        $this->actingAs($admin)->get('/admin/bookings')->assertStatus(200)->assertSee('bookingDetailModal');
        $this->actingAs($admin)->get('/admin/tours')->assertStatus(200)->assertSee('Tour Packages Catalog');
        $this->actingAs($admin)->get('/admin/destinations')->assertStatus(200)->assertSee('editDestModal');
        $this->actingAs($admin)->get('/admin/categories')->assertStatus(200)->assertSee('editCatModal');
        $this->actingAs($admin)->get('/admin/messages')->assertStatus(200)->assertSee('Contact Inquiries Inbox');
        $this->actingAs($admin)->get('/admin/blogs')->assertStatus(200)->assertSee('Travel Blog Articles');
        $this->actingAs($admin)->get('/admin/galleries')->assertStatus(200)->assertSee('Photo Gallery Manager');
        $this->actingAs($admin)->get('/admin/settings')->assertStatus(200)->assertSee('Website & Office Settings');
    }

    public function test_admin_can_export_bookings_csv(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/admin/bookings/export');
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
    }

    public function test_admin_duplicate_slug_and_tour_inclusions_clearing(): void
    {
        $admin = User::where('role', 'admin')->first();
        $existingTour = Tour::first();

        // Duplicate title should safely generate a unique slug instead of 500 error
        $createRes = $this->actingAs($admin)->post('/admin/tours', [
            'title' => $existingTour->title,
            'duration_days' => 5,
            'places_count' => 3,
            'difficulty' => 'Easy',
            'inclusions_text' => "Item A\nItem B",
            'is_active' => '1',
        ]);
        $createRes->assertRedirect('/admin/tours');

        $created = Tour::where('title', $existingTour->title)->where('id', '!=', $existingTour->id)->first();
        $this->assertNotNull($created);
        $this->assertNotEquals($existingTour->slug, $created->slug);

        // Clearing inclusions_text should persist as empty array []
        $updateRes = $this->actingAs($admin)->put('/admin/tours/' . $created->id, [
            'title' => $created->title,
            'duration_days' => 5,
            'places_count' => 3,
            'difficulty' => 'Moderate',
            'inclusions_text' => '',
            'exclusions_text' => '',
            'is_active' => '1',
        ]);
        $updateRes->assertRedirect('/admin/tours');
        $created->refresh();
        $this->assertEquals([], $created->inclusions);
    }

    public function test_admin_blog_gallery_and_settings_crud_reflect_publicly(): void
    {
        $admin = User::where('role', 'admin')->first();

        // Blog create
        $this->actingAs($admin)->post('/admin/blogs', [
            'title' => 'Test Dynamic Blog Article',
            'category' => 'Guides',
            'excerpt' => 'Short summary',
            'content' => 'Full dynamic blog body content.',
            'featured_image' => 'assets/images/blog-1.webp',
            'is_published' => '1',
        ])->assertRedirect('/admin/blogs');
        $this->get('/blog')->assertStatus(200)->assertSee('Test Dynamic Blog Article');

        // Gallery create
        $this->actingAs($admin)->post('/admin/galleries', [
            'title' => 'Dynamic Gallery Shot',
            'tag' => 'Nature',
            'image_path' => 'assets/images/sundorbon.webp',
            'sort_order' => 1,
        ])->assertRedirect();
        $this->get('/gallery')->assertStatus(200)->assertSee('Dynamic Gallery Shot');

        // Site Settings update reflects in footer/contact
        $this->actingAs($admin)->put('/admin/settings', [
            'company_name' => 'Bongo Tanbo Travels',
            'bd_office_address' => 'Updated Dhaka Office 123',
            'bd_phone' => '+88029999999',
            'bd_whatsapp_number' => '+8801577509112',
            'bd_email' => 'bongotanbo@gmail.com',
            'jp_office_address' => 'Fukuoka Japan HQ',
        ])->assertRedirect();

        $this->assertEquals('Updated Dhaka Office 123', SiteSetting::get('bd_office_address'));
        $this->get('/contact')->assertStatus(200)->assertSee('Updated Dhaka Office 123');
    }

    public function test_public_cached_routes_and_blog_load_cleanly(): void
    {
        $this->get('/gallery')->assertStatus(200)->assertSee('Sundarbans Tiger Habitat');
        $this->get('/blog')->assertStatus(200);
        $blog = Blog::first();
        $this->get('/blog/' . $blog->slug)->assertStatus(200)->assertSee('BlogPosting');
    }

    public function test_input_sanitization_neutralizes_xss_bypasses_and_preserves_plain_text(): void
    {
        $this->post('/contact', [
            'name' => 'Plain Text User',
            'email' => 'plain@example.com',
            'subject' => 'Budget 5 < 10 days & 10 > 5',
            'message' => 'Nested <scr<script>alert(1)</script>ipt> and <p onmouseover = "alert(1)">Hi</p> and <p/onmouseover=alert(1)>Yo</p> and <a href="javajavascript:script:alert(1)">Link</a> and <a href="data:text/html;base64,PHNjcmlwdD4=">Data</a>',
        ])->assertRedirect();

        $saved = ContactMessage::where('email', 'plain@example.com')->firstOrFail();

        $this->assertSame('Budget 5 < 10 days & 10 > 5', $saved->subject);
        $this->assertStringNotContainsString('<script', strtolower($saved->message));
        $this->assertStringNotContainsString('onmouseover', strtolower($saved->message));
        $this->assertStringNotContainsString('javascript:', strtolower($saved->message));
        $this->assertStringNotContainsString('data:text/html', strtolower($saved->message));
    }

    public function test_unverified_account_cannot_access_guest_bookings_until_email_verified(): void
    {
        $tour = Tour::first();

        // Guest creates a booking using victim@example.com
        $this->post('/bookings', [
            'tour_id' => $tour?->id,
            'customer_name' => 'Guest Victim',
            'customer_email' => 'victim@example.com',
            'customer_phone' => '+8801712345678',
            'adults_count' => 2,
        ])->assertRedirect();

        $guestBooking = Booking::where('customer_email', 'victim@example.com')->firstOrFail();
        $this->assertNull($guestBooking->user_id);

        // Attacker registers an unverified account with victim@example.com (and attempts role injection)
        $this->post('/register', [
            'name' => 'Unverified Account',
            'email' => 'victim@example.com',
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
            'role' => 'admin',
        ])->assertRedirect('/');

        $user = User::where('email', 'victim@example.com')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertFalse($user->hasVerifiedEmail());

        // Unverified account must not see, view voucher for, or cancel the guest booking
        $this->actingAs($user)->get('/my-bookings')
            ->assertStatus(200)
            ->assertDontSee($guestBooking->booking_reference)
            ->assertSee('Email Verification Required');

        $this->actingAs($user)->get('/bookings/' . $guestBooking->booking_reference . '/voucher')
            ->assertStatus(404);

        $this->actingAs($user)->post('/bookings/' . $guestBooking->booking_reference . '/cancel')
            ->assertStatus(404);

        // Verify email via signed Laravel verification URL
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())]
        );

        $this->actingAs($user)->get($verificationUrl)
            ->assertRedirect(route('my-bookings'));

        $user->refresh();
        $this->assertTrue($user->hasVerifiedEmail());

        // Verified owner can now view booking, download voucher, and cancel pending inquiry
        $this->actingAs($user)->get('/my-bookings')
            ->assertStatus(200)
            ->assertSee($guestBooking->booking_reference);

        $this->actingAs($user)->get('/bookings/' . $guestBooking->booking_reference . '/voucher')
            ->assertStatus(200)
            ->assertSee($guestBooking->booking_reference);

        $this->actingAs($user)->post('/bookings/' . $guestBooking->booking_reference . '/cancel')
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $guestBooking->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_user_role_cannot_be_mass_assigned(): void
    {
        $user = new User();
        $user->fill([
            'name' => 'Regular User',
            'email' => 'massassign@example.com',
            'password' => 'secret12345',
            'role' => 'admin',
        ]);

        $this->assertNull($user->role);
    }

    public function test_admin_can_create_draft_blog_inactive_category_and_clear_all_tour_itineraries(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        // 1. Draft blog (is_published omitted/unchecked)
        $this->actingAs($admin)->post('/admin/blogs', [
            'title' => 'Unpublished Draft Article',
            'category' => 'Guides',
            'content' => 'Internal draft content.',
            'featured_image' => 'assets/images/blog-1.webp',
        ])->assertRedirect('/admin/blogs');

        $draftBlog = Blog::where('title', 'Unpublished Draft Article')->firstOrFail();
        $this->assertFalse($draftBlog->is_published);
        $this->assertNull($draftBlog->published_at);
        $this->get('/blog')->assertDontSee('Unpublished Draft Article');

        // 2. Inactive category (is_active omitted/unchecked)
        $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Hidden Seasonal Category',
            'sort_order' => 99,
            'icon' => 'assets/images/cat-specialized.webp',
        ])->assertRedirect();

        $inactiveCat = Category::where('name', 'Hidden Seasonal Category')->firstOrFail();
        $this->assertFalse($inactiveCat->is_active);

        // 3. Tour itinerary clearing when all itinerary days are removed on update
        $tour = Tour::firstOrFail();
        $this->assertGreaterThan(0, $tour->itineraries()->count());

        $this->actingAs($admin)->put('/admin/tours/' . $tour->id, [
            'title' => $tour->title,
            'duration_days' => $tour->duration_days,
            'places_count' => $tour->places_count,
            'difficulty' => $tour->difficulty,
            'featured_image' => $tour->featured_image,
            'is_active' => '1',
            // itineraries intentionally omitted (all days removed)
        ])->assertRedirect('/admin/tours');

        $this->assertSame(0, TourItinerary::where('tour_id', $tour->id)->count());
    }

    public function test_media_upload_uses_configured_disk_and_rejects_arbitrary_image_paths(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        // Reject arbitrary external / traversal / javascript image path inputs
        $this->actingAs($admin)->post('/admin/galleries', [
            'title' => 'Bad External Image',
            'image_path' => 'https://evil.example.com/payload.jpg',
        ])->assertSessionHasErrors('image_path');

        $this->actingAs($admin)->post('/admin/galleries', [
            'title' => 'Traversal Image',
            'image_path' => '../.env',
        ])->assertSessionHasErrors('image_path');

        $onePxPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');

        // Test public disk upload
        Storage::fake('public');
        config(['filesystems.media_disk' => 'public']);

        $this->actingAs($admin)->post('/admin/galleries', [
            'title' => 'Public Disk Photo',
            'image_file' => UploadedFile::fake()->createWithContent('public-photo.png', $onePxPng),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $publicGallery = Gallery::where('title', 'Public Disk Photo')->firstOrFail();
        $this->assertStringStartsWith('storage/galleries/', $publicGallery->image_path);
        Storage::disk('public')->assertExists(substr($publicGallery->image_path, strlen('storage/')));

        // Test S3 persistent disk upload
        Storage::fake('s3');
        config(['filesystems.media_disk' => 's3']);

        $this->actingAs($admin)->post('/admin/galleries', [
            'title' => 'S3 Persistent Photo',
            'image_file' => UploadedFile::fake()->createWithContent('s3-photo.png', $onePxPng),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $s3Gallery = Gallery::where('title', 'S3 Persistent Photo')->firstOrFail();
        $s3Filename = basename($s3Gallery->image_path);
        $this->assertSame(Storage::disk('s3')->url('galleries/' . $s3Filename), $s3Gallery->image_path);
        Storage::disk('s3')->assertExists('galleries/' . $s3Filename);
        Storage::disk('public')->assertMissing('galleries/' . $s3Filename);

        // Verify real S3 driver URL generation when AWS_URL is configured
        $realS3Disk = Storage::build([
            'driver' => 's3',
            'key' => 'test-key',
            'secret' => 'test-secret',
            'region' => 'auto',
            'bucket' => 'test-bucket',
            'url' => 'https://cdn.example.test',
        ]);
        $this->assertSame('https://cdn.example.test/galleries/example.png', $realS3Disk->url('galleries/example.png'));
    }

    public function test_security_headers_middleware_handles_streamed_export_without_crashing(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin/bookings/export');
        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
