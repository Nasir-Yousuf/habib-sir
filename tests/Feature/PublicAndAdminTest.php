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
        $response->assertSee('id="preloader"', false);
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
        $response->assertSee('Bangladesh Village Tour Itinerary');
        $response->assertSee('Price: Low to High');

        $descResponse = $this->get('/tours?sort=price_desc');
        $descResponse->assertStatus(200);
        $descResponse->assertSee('Japan Standard Tour Itinerary');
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

        // Standard submission from tour detail page renders exactly one confirmation alert
        $response = $this->from(route('tours.show', $tour->slug))->post('/bookings', [
            'tour_id' => $tour->id,
            'customer_name' => 'John Smith',
            'customer_email' => 'john@example.com',
            'customer_phone' => '+8801800000000',
            'departure_date' => now()->addDays(14)->format('Y-m-d'),
            'adults_count' => 2,
            'children_count' => 1,
            'special_requests' => 'Vegetarian meals required',
        ]);

        $response->assertRedirect(route('tours.show', $tour->slug));
        $response->assertSessionHas('success');
        $tourShowHtml = $this->followRedirects($response)->assertStatus(200)->getContent();
        $this->assertSame(1, substr_count($tourShowHtml, 'has been successfully received!'));
        $this->assertSame(1, substr_count($tourShowHtml, 'role="alert"'));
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

    public function test_about_bangladesh_partners_faq_and_divisions_pages_load(): void
    {
        $this->get('/about-us')->assertStatus(200)->assertSee('About Bongo Tanbo Travels');

        $this->get('/about-bangladesh')
            ->assertStatus(200)
            ->assertSee('Welcome to')
            ->assertSee('Land of Rivers')
            ->assertSee('Somapura Mahavihara')
            ->assertSee('Six Unique Seasons')
            ->assertSee('Chattogram')
            ->assertSee('Mymensingh');

        $this->get('/about-partners')
            ->assertStatus(200)
            ->assertSee('About Our Partners')
            ->assertSee('Kamrul Hasan, PhD')
            ->assertSee('Mr. Rezaul Ekram')
            ->assertSee('Mr. Hyder Lemon');

        $this->get('/faq')
            ->assertStatus(200)
            ->assertSee('Frequently Asked Questions')
            ->assertSee('How do I book a trip?');

        $this->get('/tourist-attractions')
            ->assertStatus(200)
            ->assertSee('Tourist Attractions by Division')
            ->assertSee('Sylhet');

        $this->get('/tourist-attractions/chattogram')
            ->assertStatus(200)
            ->assertSee('Chattogram Division')
            ->assertSee("Cox's Bazar");
    }

    public function test_tailor_made_archive_services_and_legal_pages_work(): void
    {
        $this->get('/tailor-made-package')
            ->assertStatus(200)
            ->assertSee('Request a Tailor-Made Package');

        $this->post('/tailor-made-package', [
            'name' => 'Amina Rahman',
            'email' => 'amina@example.com',
            'mobile' => '+8801712345678',
            'date' => now()->addDays(20)->format('Y-m-d'),
            'adults' => 2,
            'children' => 1,
            'infants' => 0,
            'nights' => 6,
            'hotel_category' => '4 Star Hotel',
            'double_rooms' => 1,
            'single_rooms' => 0,
            'meal_plan' => 'MAP (Modified American Plan) - 2 Meals (B + L/D)',
            'places' => 'Sundarbans, Srimangal',
            'message' => 'Prefer eco resort in Srimangal.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'customer_email' => 'amina@example.com',
            'destination_interest' => 'Sundarbans, Srimangal',
            'time_slot' => 'Tailor-Made (6 Nights)',
        ]);

        $this->get('/archive')
            ->assertStatus(200)
            ->assertSee("Let's Travel to Bhutan");

        $this->get('/archive/lets-travel-to-bhutan')
            ->assertStatus(200)
            ->assertSee("Tiger's Nest Monastery");

        $this->get('/services')
            ->assertStatus(200)
            ->assertSee('Air Ticketing');

        $this->get('/privacy-policies')
            ->assertStatus(200)
            ->assertSee('Privacy Policy');

        $this->get('/terms-and-conditions')
            ->assertStatus(200)
            ->assertSee('Refund Policy');
    }

    public function test_travel_ai_assistant_renders_and_handles_gemini_and_fallback(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('id="chat-window"', false)
            ->assertSee('Travel AI Assistant')
            ->assertSee('Popular Tour Packages');

        // Validation check
        $this->postJson('/travel-ai/ask', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors('message');

        // Fallback mode when GEMINI_API_KEY is empty
        config(['services.gemini.api_key' => '']);
        $this->postJson('/travel-ai/ask', [
            'message' => 'What are your office addresses and WhatsApp?',
        ])->assertStatus(200)
            ->assertJsonPath('configured', false)
            ->assertJsonPath('source', 'fallback')
            ->assertJsonFragment(['configured' => false]);

        // Live Gemini API call with grounded website context
        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-2.5-flash',
        ]);

        \Illuminate\Support\Facades\Http::fake([
            'generativelanguage.googleapis.com/*' => \Illuminate\Support\Facades\Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'We offer the **7 Days Bangladesh Standard Tour** (/tours).'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/travel-ai/ask', [
            'message' => 'Recommend a Bangladesh tour',
            'current_page' => '/tours',
            'history' => [
                ['role' => 'user', 'text' => 'Hi'],
                ['role' => 'model', 'text' => 'Hello! How can I help?'],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('configured', true)
            ->assertJsonPath('source', 'gemini')
            ->assertJsonPath('reply', 'We offer the **7 Days Bangladesh Standard Tour** (/tours).');

        \Illuminate\Support\Facades\Http::assertSent(function ($request) {
            $body = $request->data();
            $systemText = $body['system_instruction']['parts'][0]['text'] ?? '';

            return $request->hasHeader('x-goog-api-key', 'test-gemini-key')
                && str_contains($systemText, 'Bongo Tanbo Travels')
                && str_contains($systemText, "Cox's Bazar")
                && str_contains($systemText, 'Itinerary:')
                && str_contains($systemText, '/tours');
        });
    }

    public function test_travel_ai_fallback_matches_destination_itineraries_and_retries_valid_models(): void
    {
        \Illuminate\Support\Facades\Cache::forget(\App\Services\SiteCacheService::TRAVEL_AI_SITE_CONTEXT);
        config(['services.gemini.api_key' => '']);

        // Fallback search for Cox's Bazar should match Cox's Bazar tours & destination, not unrelated tours
        $coxsResponse = $this->postJson('/travel-ai/ask', [
            'message' => "Do you guys have any tour to Cox's Bazar?",
        ])->assertStatus(200)
            ->assertJsonPath('configured', false)
            ->assertJsonPath('source', 'fallback');

        $coxsReply = (string) $coxsResponse->json('reply');
        $this->assertStringContainsString("10 Days Bangladesh Standard Tour", $coxsReply);
        $this->assertStringContainsString('/destinations/coxs-bazar', $coxsReply);
        $this->assertStringNotContainsString('Japan Standard Tour Itinerary', $coxsReply);

        // Fallback search for unavailable destination should be honest and point to tailor-made
        $unknownResponse = $this->postJson('/travel-ai/ask', [
            'message' => 'Do you have any tour to Antarctica?',
        ])->assertStatus(200)
            ->assertJsonPath('source', 'fallback');

        $this->assertStringContainsString("don't have an exact pre-built package", (string) $unknownResponse->json('reply'));
        $this->assertStringContainsString('/tailor-made-package', (string) $unknownResponse->json('reply'));

        // Primary model 503 should automatically retry valid fallback Gemini model and succeed
        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-flash-latest',
        ]);

        \Illuminate\Support\Facades\Http::fake([
            'generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest*' => \Illuminate\Support\Facades\Http::response([
                'error' => ['code' => 503, 'message' => 'High demand'],
            ], 503),
            'generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview*' => \Illuminate\Support\Facades\Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => "Yes! Our **10 Days Bangladesh Standard Tour** visits Cox's Bazar (/tours/10-days-bangladesh-standard-tour)."],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->postJson('/travel-ai/ask', [
            'message' => "Do you guys have any tour to Cox's Bazar?",
        ])->assertStatus(200)
            ->assertJsonPath('configured', true)
            ->assertJsonPath('source', 'gemini')
            ->assertJsonFragment([
                'reply' => "Yes! Our **10 Days Bangladesh Standard Tour** visits Cox's Bazar (/tours/10-days-bangladesh-standard-tour).",
            ]);
    }

    public function test_travel_ai_returns_warm_greetings_and_rich_cards_across_turns_and_history(): void
    {
        \Illuminate\Support\Facades\Cache::forget(\App\Services\SiteCacheService::TRAVEL_AI_SITE_CONTEXT);
        config(['services.gemini.api_key' => '']);

        // 1. First turn: warm brand welcome + structured tour/destination cards + clean display_text
        $first = $this->postJson('/travel-ai/ask', [
            'message' => "Is there any trip to Cox's Bazar?",
        ])->assertStatus(200);

        $first->assertJsonStructure([
            'reply',
            'display_text',
            'cards',
            'actions',
            'configured',
            'source',
            'persisted',
        ]);

        $firstDisplay = (string) $first->json('display_text');
        $this->assertStringContainsString('Welcome to', $firstDisplay);
        $this->assertStringContainsString('thank you for asking', $firstDisplay);
        $this->assertStringNotContainsString('→ /tours/', $firstDisplay);

        $cards = $first->json('cards');
        $this->assertNotEmpty($cards);
        $tourCard = collect($cards)->firstWhere('type', 'tour');
        $this->assertNotNull($tourCard);
        $this->assertStringContainsString('/tours/', (string) $tourCard['url']);
        $this->assertStringContainsString('#book-tour', (string) $tourCard['book_url']);

        // 2. Follow-up turn in same session: friendly opener without repeating full brand welcome + service card
        $second = $this->postJson('/travel-ai/ask', [
            'message' => 'Do you offer visa assistance?',
        ])->assertStatus(200);

        $secondDisplay = (string) $second->json('display_text');
        $this->assertStringNotContainsString('Welcome to', $secondDisplay);
        $this->assertStringContainsString("Sure, I'd love to help with that!", $secondDisplay);
        $serviceCard = collect($second->json('cards'))->firstWhere('type', 'service');
        $this->assertNotNull($serviceCard);
        $this->assertStringContainsString('/services/', (string) $serviceCard['url']);

        // 3. History endpoint restores cards and actions for model turns
        $history = $this->getJson('/travel-ai/history')->assertStatus(200);
        $historyMessages = $history->json('messages');
        $modelTurn = collect($historyMessages)->firstWhere('role', 'model');
        $this->assertNotNull($modelTurn);
        $this->assertArrayHasKey('cards', $modelTurn);
        $this->assertArrayHasKey('actions', $modelTurn);
        $this->assertNotEmpty($modelTurn['cards']);

        // 4. Casual greeting-only query returns warm welcome + featured tour cards
        $this->deleteJson('/travel-ai/history')->assertStatus(200);
        $greeting = $this->postJson('/travel-ai/ask', [
            'message' => 'Hello',
        ])->assertStatus(200);
        $this->assertStringContainsString('Welcome to', (string) $greeting->json('display_text'));
        $this->assertNotEmpty($greeting->json('cards'));
    }

    public function test_signed_in_user_travel_ai_chat_is_persisted_and_retrievable(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-flash-latest',
        ]);

        \Illuminate\Support\Facades\Http::fake([
            'generativelanguage.googleapis.com/*' => \Illuminate\Support\Facades\Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Sure! Our 7 Days Bangladesh Standard Tour is ideal.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->actingAs($user)
            ->postJson('/travel-ai/ask', [
                'message' => 'Plan a trip to Bangladesh',
                'current_page' => '/tours',
            ])
            ->assertStatus(200)
            ->assertJsonPath('persisted', true);

        $this->assertDatabaseHas('travel_ai_messages', [
            'user_id' => $user->id,
            'role' => 'user',
            'message' => 'Plan a trip to Bangladesh',
        ]);

        $this->assertDatabaseHas('travel_ai_messages', [
            'user_id' => $user->id,
            'role' => 'model',
            'message' => 'Sure! Our 7 Days Bangladesh Standard Tour is ideal.',
        ]);

        // Signed-in user sees their own saved chat history
        $this->actingAs($user)
            ->getJson('/travel-ai/history')
            ->assertStatus(200)
            ->assertJsonPath('authenticated', true)
            ->assertJsonCount(2, 'messages');

        // Another user cannot see the first user's chat history
        $this->actingAs($otherUser)
            ->getJson('/travel-ai/history')
            ->assertStatus(200)
            ->assertJsonPath('authenticated', true)
            ->assertJsonCount(0, 'messages');

        // Signed-in user can clear their own history
        $this->actingAs($user)
            ->deleteJson('/travel-ai/history')
            ->assertStatus(200)
            ->assertJsonPath('cleared', true);

        $this->assertDatabaseCount('travel_ai_messages', 0);
    }

    public function test_travel_ai_gemini3_thinking_config_clean_display_and_fallback_transparency(): void
    {
        \Illuminate\Support\Facades\Cache::forget(\App\Services\SiteCacheService::TRAVEL_AI_SITE_CONTEXT);

        // 1. Gemini 3 request includes minimal thinkingLevel, ignores thought parts, and marks source=gemini
        // 2. Non-transient 401 does not waste retries across fallback models and transparently reports source=fallback
        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-3-flash-preview',
        ]);

        \Illuminate\Support\Facades\Http::fake([
            'generativelanguage.googleapis.com/*' => \Illuminate\Support\Facades\Http::sequence()
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [
                                ['thought' => true, 'text' => 'Internal reasoning step'],
                                ['text' => "Our **10 Days Bangladesh Standard Tour** visits Cox's Bazar."],
                            ],
                        ],
                    ]],
                ], 200)
                ->push([
                    'error' => ['code' => 401, 'message' => 'API key not valid'],
                ], 401),
        ]);

        $this->postJson('/travel-ai/ask', [
            'message' => "Tell me about Cox's Bazar tours",
        ])->assertStatus(200)
            ->assertJsonPath('source', 'gemini')
            ->assertJsonPath('configured', true)
            ->assertJsonPath('reply', "Our **10 Days Bangladesh Standard Tour** visits Cox's Bazar.");

        \Illuminate\Support\Facades\Http::assertSent(function ($request) {
            $body = $request->data();

            return ($body['generationConfig']['thinkingConfig']['thinkingLevel'] ?? null) === 'minimal'
                && ($body['generationConfig']['maxOutputTokens'] ?? null) === 1200;
        });

        Destination::updateOrCreate(
            ['slug' => 'popular-tourist-place'],
            [
                'name' => 'Popular Tourist Place',
                'country' => 'Bangladesh',
                'tagline' => 'Iconic Highlights Across Bangladesh',
                'description' => "Explore Sundarbans, Cox's Bazar, and Srimangal across Bangladesh.",
                'is_featured' => false,
            ]
        );

        $fallbackRes = $this->postJson('/travel-ai/ask', [
            'message' => "Do you have a tour to Cox's Bazar?",
        ])->assertStatus(200)
            ->assertJsonPath('source', 'fallback')
            ->assertJsonPath('fallback_reason', 'unavailable');

        \Illuminate\Support\Facades\Http::assertSentCount(2);

        $displayText = (string) $fallbackRes->json('display_text');
        $this->assertStringNotContainsString('(/tailor-made-package | /tours)', $displayText);
        $this->assertStringNotContainsString('Popular Tourist Place', collect($fallbackRes->json('cards'))->pluck('title')->implode(','));

        // 3. History preserves source distinction between gemini and fallback turns
        $history = $this->getJson('/travel-ai/history')->assertStatus(200);
        $modelSources = collect($history->json('messages'))
            ->where('role', 'model')
            ->pluck('source')
            ->values()
            ->all();
        $this->assertSame(['gemini', 'fallback'], $modelSources);

        // 4. Minified JS/CSS assets include the updated timeout, error recovery, and fallback badge
        $minJs = file_get_contents(public_path('js/main.min.js'));
        $minCss = file_get_contents(public_path('css/style.min.css'));
        $this->assertStringContainsString('AbortController', $minJs);
        $this->assertStringContainsString('Quick Catalog Guide (AI offline)', $minJs);
        $this->assertStringContainsString('.ai-source-badge--fallback', $minCss);
    }

    public function test_admin_changes_reflect_immediately_on_public_pages(): void
    {
        $admin = User::where('email', 'admin@bongotanbo.com')->firstOrFail();

        // Warm public caches first
        $this->get('/')->assertStatus(200);
        $this->get('/destinations')->assertStatus(200);
        $this->get('/tours')->assertStatus(200);
        $this->get('/blog')->assertStatus(200);
        $this->get('/gallery')->assertStatus(200);

        // 1. Category create + update reflects on homepage and /tours
        $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'River Cruise Sync',
            'icon' => 'assets/images/cat-specialized.webp',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect();

        $cat = Category::where('name', 'River Cruise Sync')->firstOrFail();
        $this->get('/')->assertSee('River Cruise Sync');

        $this->actingAs($admin)->put('/admin/categories/' . $cat->id, [
            'name' => 'River Cruise Updated',
            'icon' => 'assets/images/cat-ancestral.webp',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect();

        $this->get('/')->assertSee('River Cruise Updated')->assertSee('assets/images/cat-ancestral.webp');

        // 2. Destination create + update reflects on /destinations and homepage hero
        $this->actingAs($admin)->post('/admin/destinations', [
            'name' => 'Kuakata Sync',
            'country' => 'Bangladesh',
            'tagline' => 'Daughter of the Sea',
            'description' => 'Panoramic sunrise and sunset beach.',
            'banner_image' => 'assets/images/hero-coxs-bazar.jpg',
            'is_featured' => '1',
        ])->assertRedirect();

        $dest = Destination::where('name', 'Kuakata Sync')->firstOrFail();
        $this->get('/destinations')->assertSee('Kuakata Sync');

        $this->actingAs($admin)->put('/admin/destinations/' . $dest->id, [
            'name' => 'Kuakata Updated',
            'country' => 'Bangladesh',
            'tagline' => 'Golden Horizon',
            'description' => 'Updated panoramic beach description.',
            'banner_image' => 'assets/images/kaptai-lake.webp',
            'is_featured' => '1',
        ])->assertRedirect();

        $dest->refresh();
        $this->get('/destinations')->assertSee('Kuakata Updated')->assertSee('assets/images/kaptai-lake.webp');
        $this->get('/destinations/' . $dest->slug)->assertSee('Kuakata Updated')->assertSee('Updated panoramic beach description.');

        // 3. Tour create + update reflects on homepage, /tours, and /tours/{slug}
        $this->actingAs($admin)->post('/admin/tours', [
            'title' => 'Sync Tour Package',
            'category_id' => $cat->id,
            'destination_id' => $dest->id,
            'duration_days' => 4,
            'duration_nights' => 3,
            'places_count' => 5,
            'starting_price' => 18500,
            'difficulty' => 'Easy',
            'featured_image' => 'assets/images/package-1.webp',
            'is_featured' => '1',
            'is_active' => '1',
            'overview' => 'Initial tour overview.',
        ])->assertRedirect('/admin/tours');

        $tour = Tour::where('title', 'Sync Tour Package')->firstOrFail();
        $this->get('/tours/' . $tour->slug)->assertSee('Sync Tour Package')->assertSee('18,500');

        $this->actingAs($admin)->put('/admin/tours/' . $tour->id, [
            'title' => 'Sync Tour Updated',
            'category_id' => $cat->id,
            'destination_id' => $dest->id,
            'duration_days' => 5,
            'duration_nights' => 4,
            'places_count' => 6,
            'starting_price' => 22500,
            'difficulty' => 'Moderate',
            'featured_image' => 'assets/images/package-2.jpg',
            'is_featured' => '1',
            'is_active' => '1',
            'overview' => 'Updated tour overview.',
        ])->assertRedirect('/admin/tours');

        $tour->refresh();
        $this->get('/')->assertSee('Sync Tour Updated');
        $this->get('/tours')->assertSee('Sync Tour Updated')->assertSee('assets/images/package-2.jpg');
        $this->get('/tours/' . $tour->slug)->assertSee('Sync Tour Updated')->assertSee('22,500');

        // 4. Gallery photo tagged for folder reflects on /gallery and /gallery/folder/3
        $this->actingAs($admin)->post('/admin/galleries', [
            'title' => 'Dynamic Folder Guest Photo',
            'image_path' => 'assets/images/tea-garden.webp',
            'tag' => 'Japanese Guest',
            'destination_id' => $dest->id,
            'sort_order' => 1,
        ])->assertRedirect();

        $this->get('/gallery')->assertSee('Dynamic Folder Guest Photo');
        $this->get('/gallery/folder/3')->assertSee('Dynamic Folder Guest Photo');

        // 5. Blog create + update reflects on homepage, /blog, and /blog/{slug}
        $this->actingAs($admin)->post('/admin/blogs', [
            'title' => 'Sync Blog Story',
            'category' => 'Travel Tips',
            'excerpt' => 'Short sync excerpt.',
            'content' => 'Detailed sync blog content.',
            'featured_image' => 'assets/images/blog-1.webp',
            'is_published' => '1',
        ])->assertRedirect('/admin/blogs');

        $blog = Blog::where('title', 'Sync Blog Story')->firstOrFail();
        $this->get('/')->assertSee('Sync Blog Story');
        $this->get('/blog/' . $blog->slug)->assertSee('Sync Blog Story');

        // 6. Site settings update reflects in Riverine intro text as well as stat cards
        $this->actingAs($admin)->put('/admin/settings', [
            'company_name' => 'Bongo Tanbo Travels',
            'bd_office_address' => 'Uttara, Dhaka',
            'bd_phone' => '+88028991482',
            'bd_whatsapp_number' => '+8801577509112',
            'bd_email' => 'bongotanbo@gmail.com',
            'jp_office_address' => 'Fukuoka, Japan',
            'bd_area' => '148,460 km²',
            'bd_population' => '173 Million+',
            'bd_capital' => 'Dhaka City',
        ])->assertRedirect();

        $this->get('/')->assertSee('148,460 km²')->assertSee('173 Million+')->assertSee('Dhaka City');
    }

    public function test_new_dynamic_modules_services_archive_faq_partner_division_and_cms_sync_publicly(): void
    {
        $admin = User::where('email', 'admin@bongotanbo.com')->firstOrFail();

        // Warm caches
        $this->get('/services')->assertStatus(200);
        $this->get('/archive')->assertStatus(200);
        $this->get('/faq')->assertStatus(200);
        $this->get('/about-partners')->assertStatus(200);
        $this->get('/tourist-attractions')->assertStatus(200);

        // 1. Services CRUD reflects in navbar and /services
        $this->actingAs($admin)->post('/admin/services', [
            'title' => 'VIP Airport Lounge',
            'icon' => 'fas fa-plane',
            'tagline' => 'Fast-track lounge access',
            'description' => 'Priority lounge and meet-and-greet.',
            'highlights_text' => "Fast track\nLounge dining",
            'sort_order' => 10,
            'is_active' => '1',
        ])->assertRedirect();
        $this->get('/services')->assertSee('VIP Airport Lounge');
        $this->get('/')->assertSee('VIP Airport Lounge');

        // 2. Archive CRUD reflects on /archive
        $this->actingAs($admin)->post('/admin/archives', [
            'title' => 'Autumn Japan Delegation 2026',
            'badge' => 'Delegation',
            'dates' => 'Oct 2026',
            'duration' => '6 Days',
            'image' => 'assets/images/package-1.webp',
            'excerpt' => 'Autumn foliage cultural exchange.',
            'overview' => 'Full overview of autumn delegation.',
            'is_active' => '1',
        ])->assertRedirect();
        $this->get('/archive')->assertSee('Autumn Japan Delegation 2026');

        // 3. FAQ CRUD reflects on /faq
        $this->actingAs($admin)->post('/admin/faqs', [
            'question' => 'Do you offer corporate group discounts?',
            'answer' => 'Yes, we provide tailored group rates for 10+ travelers.',
            'sort_order' => 20,
            'is_active' => '1',
        ])->assertRedirect();
        $this->get('/faq')->assertSee('Do you offer corporate group discounts?');

        // 4. Partner CRUD reflects on /about-partners
        $this->actingAs($admin)->post('/admin/partners', [
            'name' => 'Dr. Test Partner',
            'role' => 'Advisory Director',
            'experience' => '20+ Years',
            'photo' => 'assets/images/about-img.webp',
            'tags_text' => 'Eco Tourism, Heritage',
            'bios_text' => 'Dedicated to regenerative travel.',
            'roles_text' => 'Director | Eco Board',
            'is_active' => '1',
        ])->assertRedirect();
        $this->get('/about-partners')->assertSee('Dr. Test Partner');

        // 5. Division update reflects on /tourist-attractions
        $dhaka = \App\Models\Division::where('slug', 'dhaka')->firstOrFail();
        $this->actingAs($admin)->put('/admin/divisions/' . $dhaka->id, [
            'name' => 'Dhaka',
            'tagline' => 'Updated Capital Heritage Tagline',
            'icon' => 'fas fa-landmark',
            'image' => 'assets/images/divisions/dhaka.webp',
            'description' => 'Updated Dhaka division description.',
            'districts_text' => 'Dhaka, Narayanganj',
            'highlights_text' => 'Lalbagh Fort | Old Dhaka | Mughal fort',
        ])->assertRedirect();
        $this->get('/tourist-attractions/dhaka')->assertSee('Updated Capital Heritage Tagline');

        // 6. Homepage CMS & Admin pages load and update homepage
        $this->actingAs($admin)->get('/admin/cms')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/divisions')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/services')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/archives')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/faqs')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/partners')->assertStatus(200);

        $this->actingAs($admin)->put('/admin/cms', [
            'riverine_badge' => 'Bangladesh',
            'riverine_title' => 'A Riverine',
            'riverine_subtitle' => 'Country',
            'riverine_description' => 'Dynamic riverine intro {bd_area}.',
            'riverine_tags' => 'Green Landscape, Rivers',
            'home_about_subtitle' => 'About Us',
            'home_about_title' => 'Dynamic About Heading',
            'home_about_description' => 'Dynamic about body.',
            'home_about_quote' => 'Dynamic quote.',
            'home_about_features' => "Feature One\nFeature Two",
            'why_subtitle' => 'Bongo Tanbo Travels',
            'why_title' => 'Why Choose Us?',
            'why_intro' => 'Dynamic why intro.',
            'cta_subtitle' => 'Travel Highlight',
            'cta_title' => 'Dynamic CTA Headline',
            'cta_button_text' => 'Book Now',
            'cta_button_url' => '#heroBookingForm',
            'about_page_title' => 'About Dynamic Title',
            'about_page_subtitle' => 'OUR HERITAGE',
            'about_page_p1' => 'Dynamic about p1.',
            'about_page_quote' => 'Dynamic about quote.',
            'about_page_p2' => 'Dynamic about p2.',
            'privacy_title' => 'Privacy Policy Dynamic',
            'privacy_subtitle' => 'Data Trust',
            'privacy_intro' => 'Dynamic privacy intro.',
            'privacy_collect' => 'Name and Email',
            'privacy_use' => 'Process bookings',
            'privacy_protection' => 'Protected always.',
            'terms_title' => 'Terms Dynamic',
            'terms_subtitle' => 'Booking Rules',
            'terms_notice' => 'Read carefully.',
            'terms_list' => 'Rule 1',
        ])->assertRedirect();

        $this->get('/')->assertSee('Dynamic About Heading')->assertSee('Dynamic CTA Headline');
        $this->get('/about')->assertSee('About Dynamic Title');
        $this->get('/privacy-policies')->assertSee('Privacy Policy Dynamic');
        $this->get('/terms-and-conditions')->assertSee('Terms Dynamic');
    }

    public function test_deep_front_back_sync_fixes_work_end_to_end(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        // 1. Gallery folder create, update, and empty folder fallback
        $this->actingAs($admin)->post('/admin/gallery-folders', [
            'title' => 'Winter Expedition 2026',
            'subtitle' => 'Initial folder subtitle',
            'banner_image' => 'assets/images/gov-bg.webp',
            'sort_order' => 5,
            'is_active' => '1',
        ])->assertRedirect();

        $folder = \App\Models\GalleryFolder::where('title', 'Winter Expedition 2026')->firstOrFail();
        $this->get('/gallery')->assertStatus(200)->assertSee('Winter Expedition 2026');
        $this->get('/gallery/folder/' . $folder->id)->assertStatus(200)->assertSee('No Photos in This Folder Yet');

        $this->actingAs($admin)->put('/admin/gallery-folders/' . $folder->id, [
            'title' => 'Winter Expedition Updated',
            'subtitle' => 'Updated folder subtitle',
            'banner_image' => 'assets/images/tea-garden.webp',
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect();

        $this->get('/gallery')->assertSee('Winter Expedition Updated');
        $this->get('/gallery/folder/' . $folder->id)->assertSee('Updated folder subtitle');

        // 2. Archive cover update replaces stale cover path inside gallery array
        $this->actingAs($admin)->post('/admin/archives', [
            'title' => 'Spring Archive Sync',
            'image' => 'assets/images/sundorbon.webp',
            'is_active' => '1',
        ])->assertRedirect();

        $archive = \App\Models\Archive::where('title', 'Spring Archive Sync')->firstOrFail();
        $this->actingAs($admin)->put('/admin/archives/' . $archive->id, [
            'title' => 'Spring Archive Sync',
            'image' => 'assets/images/kaptai-lake.webp',
            'highlight' => 'Highlighted Trip',
            'is_active' => '1',
        ])->assertRedirect();

        $archive->refresh();
        $this->assertContains('assets/images/kaptai-lake.webp', $archive->gallery);
        $this->assertNotContains('assets/images/sundorbon.webp', $archive->gallery);
        $this->get('/archive/' . $archive->slug)->assertSee('assets/images/kaptai-lake.webp');
        $this->get('/sitemap.xml')->assertSee('/archive/' . $archive->slug);

        // 3. Tour currency & inactive tour exclusion on /destinations
        $dest = Destination::firstOrFail();
        $initialCountRes = $this->get('/destinations');
        $initialCountRes->assertStatus(200);

        $this->actingAs($admin)->post('/admin/tours', [
            'title' => 'Tokyo USD Luxury Tour',
            'destination_id' => $dest->id,
            'duration_days' => 6,
            'places_count' => 4,
            'starting_price' => 2400,
            'currency' => 'USD',
            'difficulty' => 'Easy',
            'featured_image' => 'assets/images/package-1.webp',
            'is_active' => '1',
        ])->assertRedirect('/admin/tours');

        $usdTour = Tour::where('title', 'Tokyo USD Luxury Tour')->firstOrFail();
        $this->get('/tours/' . $usdTour->slug)->assertSee('$2,400');

        // Draft tour must NOT inflate destination active tour count
        $activeCountBeforeDraft = Destination::withCount(['tours' => fn ($q) => $q->where('is_active', true)])
            ->findOrFail($dest->id)->tours_count;
        $this->actingAs($admin)->post('/admin/tours', [
            'title' => 'Hidden Draft Tour',
            'destination_id' => $dest->id,
            'duration_days' => 3,
            'places_count' => 2,
            'difficulty' => 'Easy',
            // is_active omitted => false
        ])->assertRedirect('/admin/tours');
        $this->get('/destinations')->assertSee($activeCountBeforeDraft . ' Tour Packages');

        // 4. Division sync_links updates linked destinations and tours
        $sylhet = \App\Models\Division::where('slug', 'sylhet')->firstOrFail();
        $this->actingAs($admin)->put('/admin/divisions/' . $sylhet->id, [
            'name' => 'Sylhet',
            'tagline' => $sylhet->tagline,
            'sync_links' => '1',
            'destination_slugs' => [$dest->slug],
            'tour_slugs' => [$usdTour->slug],
        ])->assertRedirect();

        $this->get('/tourist-attractions/sylhet')
            ->assertStatus(200)
            ->assertSee($dest->name)
            ->assertSee('Tokyo USD Luxury Tour');

        // 5. CMS extended sections & validation
        $this->actingAs($admin)->put('/admin/cms', [
            'about_image_path' => '../.env',
        ])->assertSessionHasErrors('about_image_path');

        $this->actingAs($admin)->put('/admin/cms', [
            'riverine_badge' => 'Bangladesh',
            'riverine_title' => 'A Riverine',
            'riverine_subtitle' => 'Country',
            'tours_sec_subtitle' => 'Custom Tours Sub',
            'tours_sec_title' => 'Custom Tours Heading',
            'cats_sec_subtitle' => 'Cats Sub',
            'cats_sec_title' => 'Cats Heading',
            'blogs_sec_subtitle' => 'Blogs Sub',
            'blogs_sec_title' => 'Blogs Heading',
            'about_page_title' => 'About Heritage',
            'about_commitment_title' => 'Dynamic Commitment Heading',
            'about_commitment_cards' => [
                ['icon' => 'fas fa-star', 'title' => 'Dynamic Card One', 'description' => 'Card one text'],
            ],
            'partners_hero_subtitle' => 'Dynamic Partners Subtitle',
            'partners_quote' => 'Dynamic Partner Quote',
            'privacy_title' => 'Privacy Title',
            'privacy_service_policy' => "Dynamic Policy Rule A\nDynamic Policy Rule B",
            'terms_title' => 'Terms Title',
            'terms_refund_list' => "Dynamic Refund Rule 1\nDynamic Refund Rule 2",
            'bd_hero_badge' => 'Dynamic BD Hero Badge',
            'bd_intro_title' => 'Dynamic BD Intro Title',
            'bd_archaeology_text' => 'UNESCO | Dynamic Temple | fas fa-university | Temple desc',
            'jp_page_title' => 'Dynamic Japan Title',
            'jp_intro_title' => 'Dynamic Japan Intro',
            'jp_highlights_text' => 'Kyoto: | Ancient shrines and bamboo groves.',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/')->assertSee('Custom Tours Heading')->assertSee('Cats Heading')->assertSee('Blogs Heading');
        $this->get('/about')->assertSee('Dynamic Commitment Heading')->assertSee('Dynamic Card One');
        $this->get('/about-partners')->assertSee('Dynamic Partners Subtitle')->assertSee('Dynamic Partner Quote');
        $this->get('/privacy-policies')->assertSee('Dynamic Policy Rule A');
        $this->get('/terms-and-conditions')->assertSee('Dynamic Refund Rule 1');
        $this->get('/about-bangladesh')->assertSee('Dynamic BD Hero Badge')->assertSee('Dynamic Temple');
        $this->get('/about-japan')->assertSee('Dynamic Japan Title')->assertSee('Dynamic Japan Intro');

        // 6. Site settings logo, map, and Travel AI cache invalidation
        \Illuminate\Support\Facades\Cache::put(\App\Services\SiteCacheService::TRAVEL_AI_SITE_CONTEXT, 'stale-ai-context', 600);
        $this->actingAs($admin)->put('/admin/settings', [
            'company_name' => 'Synced Agency Name',
            'bd_office_address' => 'New Dhaka HQ',
            'bd_phone' => '+88028991482',
            'bd_whatsapp_number' => '+8801577509112',
            'bd_email' => 'bongotanbo@gmail.com',
            'jp_office_address' => 'Fukuoka HQ',
            'site_logo' => 'assets/images/cat-specialized.webp',
            'dhaka_map_embed_url' => 'https://www.google.com/maps/embed?pb=test',
            'services_banner' => 'assets/images/tea-garden.webp',
        ])->assertRedirect();

        $this->assertNull(\Illuminate\Support\Facades\Cache::get(\App\Services\SiteCacheService::TRAVEL_AI_SITE_CONTEXT));
        $this->get('/')->assertSee('assets/images/cat-specialized.webp', false);
        $this->get('/contact')->assertSee('https://www.google.com/maps/embed?pb=test', false);
        $this->get('/services')->assertSee('assets/images/tea-garden.webp', false);
    }

    public function test_parity_audit_ux_font_login_and_blog_media_fixes(): void
    {
        // Noto Sans Bengali fallback font, Language Switcher, and Book Now -> /tailor-made-package
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertSee('Noto+Sans+Bengali', false);
        $homeRes->assertSee('id="langDropdownBtn"', false);
        $homeRes->assertSee(route('tailor-made'), false);

        // Login page uses traveler-friendly heading instead of "Administrative Control Panel"
        $loginRes = $this->get('/login');
        $loginRes->assertStatus(200);
        $loginRes->assertSee('Traveler &amp; Partner Portal', false);
        $loginRes->assertDontSee('Administrative Control Panel');

        // Seeded blog posts have unique, non-duplicate images
        $blogImages = Blog::pluck('featured_image')->all();
        $this->assertCount(count(array_unique($blogImages)), $blogImages);
        $this->assertNotContains('assets/images/blog-3.webp', $blogImages);
    }

    public function test_tour_packages_nav_order_admin_reorder_card_book_cta_and_tour_images(): void
    {
        // 1. Default Tour Packages dropdown order matches screenshot sequence with All Tour Packages first
        $homeHtml = $this->get('/')->assertStatus(200)->getContent();

        $expectedSequence = [
            'All Tour Packages',
            'Inbound Tour Packages',
            'Outbound Tour Packages',
            'Domestic Tour Packages',
            'Specialized Tour Package',
            'Bird Watching Tours',
            'Trekking Packages',
            'Documentary Tours',
            'Photography Tours',
            'Festival Packages',
            'Ancestral Tours',
            'Family Packages',
            'Tailor-Made Packages',
        ];

        $submenuStart = strpos($homeHtml, '<span>Tour Packages</span>');
        $this->assertNotFalse($submenuStart);
        $submenuSlice = substr($homeHtml, $submenuStart, 3500);

        $lastPos = -1;
        foreach ($expectedSequence as $label) {
            $pos = strpos($submenuSlice, $label);
            $this->assertNotFalse($pos, "Missing '{$label}' in Tour Packages dropdown.");
            $this->assertGreaterThan($lastPos, $pos, "'{$label}' appeared out of expected serial order.");
            $lastPos = $pos;
        }

        // 2. Book This Tour CTA renders on all tour card pages and links to #book-tour
        foreach (['/', '/tours', '/tours?category=inbound-tour-packages'] as $pageUrl) {
            $this->get($pageUrl)
                ->assertStatus(200)
                ->assertSee('Book This Tour')
                ->assertSee('#book-tour', false);
        }

        // Tours catalog uses full-width pagination-wrapper so summary & page links do not overlap
        $this->get('/tours')
            ->assertStatus(200)
            ->assertSee('class="pagination-wrapper', false)
            ->assertSee('?page=2', false);

        $tour = Tour::where('is_active', true)->firstOrFail();
        $this->get('/tours/' . $tour->slug)
            ->assertStatus(200)
            ->assertSee('id="book-tour"', false);

        // 3. Updated 6 tour images exist on disk and are lightweight (< 120 KB)
        $updatedTourImages = [
            'bangladesh-cultural-discovery-tour' => 'assets/images/tours/bangladesh-cultural-discovery.webp',
            '7-days-bangladesh-standard-tour' => 'assets/images/tours/7-days-bangladesh-standard.webp',
            '10-days-bangladesh-standard-tour' => 'assets/images/tours/10-days-bangladesh-standard.webp',
            '10-days-cultural-festival-tour-of-bangladesh' => 'assets/images/tours/10-days-cultural-festival.webp',
            '4-days-3-nights-village-and-heritage-tour-bangladesh' => 'assets/images/tours/4-days-village-heritage.webp',
            '7-days-bangladesh-highlights-tour' => 'assets/images/tours/7-days-bangladesh-highlights.webp',
        ];

        foreach ($updatedTourImages as $slug => $relPath) {
            $this->assertDatabaseHas('tours', ['slug' => $slug, 'featured_image' => $relPath]);
            $fullPath = public_path($relPath);
            $this->assertFileExists($fullPath);
            $this->assertLessThan(120 * 1024, filesize($fullPath));
        }

        // 4. Admin can reorder categories & Tailor-Made Packages via drag-and-drop endpoint and it reflects immediately
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get('/admin/categories')
            ->assertStatus(200)
            ->assertSee('id="navOrderList"', false)
            ->assertSee('All Tour Packages');

        $inbound = Category::where('slug', 'inbound-tour-packages')->firstOrFail();
        $outbound = Category::where('slug', 'outbound-tour-packages')->firstOrFail();
        $family = Category::where('slug', 'family-packages')->firstOrFail();

        // Move Family Packages to #1 and Tailor-Made Packages to #2
        $reorderResponse = $this->actingAs($admin)->postJson(route('admin.categories.reorder'), [
            'items' => [
                'cat:' . $family->id,
                'tailor-made',
                'cat:' . $inbound->id,
                'cat:' . $outbound->id,
            ],
        ]);
        $reorderResponse->assertStatus(200)->assertJsonPath('ok', true);

        $updatedHtml = $this->get('/')->assertStatus(200)->getContent();
        $updatedSlice = substr($updatedHtml, strpos($updatedHtml, '<span>Tour Packages</span>'), 3500);
        $allPos = strpos($updatedSlice, 'All Tour Packages');
        $familyPos = strpos($updatedSlice, 'Family Packages');
        $tailorPos = strpos($updatedSlice, 'Tailor-Made Packages');
        $inboundPos = strpos($updatedSlice, 'Inbound Tour Packages');

        $this->assertLessThan($familyPos, $allPos);
        $this->assertLessThan($tailorPos, $familyPos);
        $this->assertLessThan($inboundPos, $tailorPos);
    }

    public function test_tour_overview_shows_hero_photo_dynamic_location_map_and_sticky_inquiry(): void
    {
        $tour = Tour::where('slug', 'bangladesh-cultural-discovery-tour')->firstOrFail();

        $response = $this->get('/tours/' . $tour->slug);
        $response->assertStatus(200)
            ->assertSee('tour-hero-photo-img', false)
            ->assertSee($tour->resolvedFeaturedImage(), false)
            ->assertSee('id="tour-location-map"', false)
            ->assertSee($tour->resolvedMapLocation())
            ->assertSee('https://maps.google.com/maps?q=', false)
            ->assertSee('tour-sticky-sidebar', false)
            ->assertSee('Quick Inquire on WhatsApp')
            ->assertSee('Open in Google Maps');

        // Tour cards make the full card clickable via stretched-link with Book button above it
        $this->get('/tours')
            ->assertStatus(200)
            ->assertSee('stretched-link', false)
            ->assertSee('tour-card-book-btn', false);

        // Admin can update map_location & map_embed_url (including iframe snippet extraction) dynamically
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->put('/admin/tours/' . $tour->id, [
            'title' => $tour->title,
            'slug' => $tour->slug,
            'category_id' => $tour->category_id,
            'destination_id' => $tour->destination_id,
            'map_location' => 'Old Dhaka, Sonargaon, Srimangal, Paharpur, Bangladesh',
            'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1000!2d90.4!3d23.8',
            'duration_days' => $tour->duration_days,
            'duration_nights' => $tour->duration_nights,
            'places_count' => $tour->places_count,
            'starting_price' => $tour->starting_price,
            'currency' => $tour->currency,
            'difficulty' => $tour->difficulty,
            'featured_image' => $tour->featured_image,
            'overview' => $tour->overview,
            'is_active' => 1,
            'is_featured' => $tour->is_featured ? 1 : 0,
        ])->assertRedirect('/admin/tours');

        $this->get('/tours/' . $tour->slug)
            ->assertStatus(200)
            ->assertSee('Old Dhaka, Sonargaon, Srimangal, Paharpur, Bangladesh')
            ->assertSee('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1000!2d90.4!3d23.8', false);

        // Unsafe non-map URLs are rejected by validation
        $this->actingAs($admin)->put('/admin/tours/' . $tour->id, [
            'title' => $tour->title,
            'slug' => $tour->slug,
            'duration_days' => $tour->duration_days,
            'places_count' => $tour->places_count,
            'difficulty' => $tour->difficulty,
            'map_embed_url' => 'https://evil.example.com/embed',
        ])->assertSessionHasErrors('map_embed_url');
    }

    public function test_one_tap_login_as_admin_works_across_get_post_and_tour_cards_show_full_duration(): void
    {
        config([
            'app.demo_admin_login' => true,
            'app.demo_admin_access_code' => 'bt-demo-review',
        ]);

        // Login page & mobile drawer expose link to reviewer verification screen
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('href="/login/admin"', false)
            ->assertSee('Login as Admin');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('href="/login/admin"', false);

        // GET /login/admin renders verification form without logging in unauthenticated visitors
        $this->get('/login/admin')
            ->assertStatus(200)
            ->assertSee('Reviewer Admin Access')
            ->assertSee('name="access_code"', false);
        $this->assertGuest();

        // Wrong access code is rejected
        $this->post('/login/admin', ['access_code' => 'wrong-code'])
            ->assertSessionHasErrors('access_code');
        $this->assertGuest();

        // Correct access code logs in as admin (even if admin user was not pre-seeded)
        User::where('role', 'admin')->delete();
        $this->withSession(['url.intended' => '/some-stale-endpoint'])
            ->post('/login/admin', ['access_code' => 'bt-demo-review'])
            ->assertRedirect('/admin/dashboard');

        $this->assertAuthenticated();
        $this->assertSame('admin', auth()->user()->role);
        $this->get('/admin/dashboard')->assertStatus(200)->assertSee('Executive Analytics');

        // POST /logout signs out cleanly (GET /logout is no longer exposed)
        $this->get('/logout')->assertStatus(405);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // Disabling DEMO_ADMIN_LOGIN prevents access to /login/admin
        config(['app.demo_admin_login' => false]);
        $this->get('/login')->assertStatus(200)->assertDontSee('href="/login/admin"', false);
        $this->get('/login/admin')->assertRedirect('/login');
        $this->post('/login/admin', ['access_code' => 'bt-demo-review'])->assertRedirect('/login');
        $this->assertGuest();

        // Tour cards show full "Days / Nights" wording instead of "3D/2N" abbreviations
        $tour = Tour::where('is_active', true)
            ->where('duration_days', '>', 1)
            ->where('duration_nights', '>', 1)
            ->firstOrFail();

        $toursHtml = $this->get('/tours')->assertStatus(200)->getContent();
        $this->assertStringContainsString("{$tour->duration_days} Days / {$tour->duration_nights} Nights", $toursHtml);
        $this->assertStringNotContainsString("{$tour->duration_days}D/{$tour->duration_nights}N", $toursHtml);
        $this->assertStringContainsString('tour-card-badge', $toursHtml);
        $this->assertStringContainsString('tour-card-price', $toursHtml);

        $this->get('/tours?category=inbound-tour-packages')
            ->assertStatus(200)
            ->assertSee('tour-card-badge', false);

        $this->get('/destinations')
            ->assertStatus(200)
            ->assertSee('destination-tagline', false);

        $css = file_get_contents(public_path('css/style.css'));
        $this->assertStringContainsString('.hero-content .hero-badge', $css);
        $this->assertStringContainsString('flex-wrap: nowrap;', $css);
        $this->assertStringContainsString('.destination-tagline', $css);
    }

    public function test_language_switcher_hides_google_translate_chrome_and_preserves_switcher_labels(): void
    {
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200)
            ->assertSee('class="dropdown language-dropdown notranslate" translate="no"', false)
            ->assertSee('id="google_translate_element" class="gt-offscreen-host notranslate" translate="no"', false)
            ->assertSee('class="d-flex gap-1 notranslate" translate="no"', false);

        $csp = $homeRes->headers->get('Content-Security-Policy');
        $this->assertNotNull($csp);
        $this->assertMatchesRegularExpression('/connect-src[^;]*https:\/\/translate\.google\.com/', $csp);

        $css = file_get_contents(public_path('css/style.css'));
        $this->assertStringContainsString('iframe.VIpgJd-ZVi9od-ORHb-OEVmcd', $css);
        $this->assertStringContainsString('#goog-gt-tt', $css);
        $this->assertStringContainsString('body > .skiptranslate', $css);
        $this->assertStringContainsString('.gt-offscreen-host', $css);

        $mainJs = file_get_contents(public_path('js/main.js'));
        $this->assertStringContainsString('setGoogleTranslateCookie', $mainJs);
        $this->assertStringContainsString('syncActiveLangUi', $mainJs);
    }

    public function test_navigation_loader_renders_across_public_admin_and_auth_without_blocking_exports(): void
    {
        // Public pages include both first-visit preloader and instant responsive navigation loader
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200)
            ->assertSee('id="preloader"', false)
            ->assertSee('id="btTopProgress"', false)
            ->assertSee('id="btNavOverlay"', false)
            ->assertSee('100dvh', false)
            ->assertSee('Noto+Sans+Bengali', false);

        $this->get('/tours')
            ->assertStatus(200)
            ->assertSee('id="btNavOverlay"', false);

        // Auth pages include the navigation loader for Login / Login as Admin / Register / Reset flows
        foreach (['/login', '/register', '/forgot-password'] as $authUrl) {
            $this->get($authUrl)
                ->assertStatus(200)
                ->assertSee('id="btTopProgress"', false)
                ->assertSee('id="btNavOverlay"', false);
        }

        $unverifiedUser = User::factory()->create(['email_verified_at' => null]);
        $this->actingAs($unverifiedUser)
            ->get('/email/verify')
            ->assertStatus(200)
            ->assertSee('id="btNavOverlay"', false);

        // Admin pages include the loader and exclude Export CSV downloads via data-no-loader="true"
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('id="btTopProgress"', false)
            ->assertSee('id="btNavOverlay"', false);

        $this->actingAs($admin)
            ->get('/admin/bookings')
            ->assertStatus(200)
            ->assertSee('id="btNavOverlay"', false)
            ->assertSee('data-no-loader="true"', false);
    }

    public function test_optimization_lcp_hero_csp_nonces_coop_webp_divisions_and_seo_canonicals(): void
    {
        // 1. Security headers: COOP and nonce-based script-src without unsafe-inline
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200)
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');

        $csp = $homeRes->headers->get('Content-Security-Policy');
        $this->assertNotNull($csp);
        $this->assertMatchesRegularExpression("/script-src[^;]*'nonce-[^']+'/", $csp);
        $this->assertMatchesRegularExpression("/script-src[^;]*'strict-dynamic'/", $csp);
        $this->assertDoesNotMatchRegularExpression("/script-src[^;]*'unsafe-inline'/", $csp);

        // 2. Hero LCP preload & responsive <img> markup + small UI logo
        $homeHtml = $homeRes->getContent();
        $this->assertStringContainsString('imagesrcset=', $homeHtml);
        $this->assertStringContainsString('class="hero-bg-img"', $homeHtml);
        $this->assertStringContainsString('fetchpriority="high"', $homeHtml);
        $this->assertStringContainsString('logo-sm.webp', $homeHtml);
        $this->assertStringContainsString('about-img-400.webp', $homeHtml);
        $this->assertStringContainsString('visually-hidden', $homeHtml);

        // 3. No JS <script> tag on home, login, or admin lacks a nonce attribute
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\btype=["\']application\/ld\+json["\'])(?![^>]*\bnonce=)[^>]*>/i', $homeHtml);

        $loginHtml = $this->get('/login')->assertStatus(200)->getContent();
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bnonce=)[^>]*>/i', $loginHtml);

        $admin = User::where('role', 'admin')->firstOrFail();
        $adminHtml = $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200)->getContent();
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bnonce=)[^>]*>/i', $adminHtml);

        // 4. Divisions use lightweight .webp images and public pages output canonical links
        $aboutBdHtml = $this->get('/about-bangladesh')->assertStatus(200)->getContent();
        $this->assertStringContainsString('assets/images/divisions/dhaka.webp', $aboutBdHtml);
        $this->assertStringNotContainsString('assets/images/divisions/dhaka.jpg', $aboutBdHtml);

        foreach (['/', '/about', '/contact', '/blog', '/destinations', '/services', '/faq'] as $url) {
            $this->get($url)
                ->assertStatus(200)
                ->assertSee('<link rel="canonical"', false);
        }
    }

    public function test_accessibility_contrast_responsive_srcset_and_bengali_font_loading(): void
    {
        $homeHtml = $this->get('/')->assertStatus(200)->getContent();

        // Accessibility & offscreen drawer semantics
        $this->assertStringContainsString('id="mobileOffcanvas" aria-label="Mobile Navigation Drawer" aria-hidden="true" inert', $homeHtml);
        $this->assertStringContainsString('<button type="button" class="mobile-dropdown-toggle"', $homeHtml);
        $this->assertStringContainsString('<span>Book This Tour</span><span class="visually-hidden">', $homeHtml);

        // Font optimization: EN uses minimal Bengali glyph subset; BN cookie loads full Noto Sans Bengali
        $this->assertStringContainsString('id="btBengaliGlyphLink"', $homeHtml);
        $this->assertStringNotContainsString('id="btBengaliFontLink"', $homeHtml);

        $bnHtml = $this->withUnencryptedCookie('googtrans', '/en/bn')->get('/')->assertStatus(200)->getContent();
        $this->assertStringContainsString('id="btBengaliFontLink"', $bnHtml);
        $this->assertStringNotContainsString('id="btBengaliGlyphLink"', $bnHtml);
        $this->assertMatchesRegularExpression('/btn-success text-white[^"]*lang-option"\s+data-lang="bn"/', $bnHtml);

        // Responsive image tiers & non-destructive optimized variants
        $this->assertStringContainsString('logo-sm-64w.webp', $homeHtml);
        $this->assertStringContainsString('logo-sm-128w.webp', $homeHtml);
        $this->assertStringContainsString('sundorbon-640w.webp', $homeHtml);
        $this->assertStringContainsString('sundorbon-960w.webp', $homeHtml);
        $this->assertStringContainsString('sundorbon-1440w.webp', $homeHtml);

        $toursHtml = $this->get('/tours?search=Highlights')->assertStatus(200)->getContent();
        $this->assertStringContainsString('7-days-bangladesh-highlights-400w.webp', $toursHtml);

        $discoveryHtml = $this->get('/tours?search=Discovery')->assertStatus(200)->getContent();
        $this->assertStringContainsString('assets/images/package-7.webp', $discoveryHtml);

        $villageHtml = $this->get('/tours?search=Village')->assertStatus(200)->getContent();
        $this->assertStringContainsString('assets/images/package-8.webp', $villageHtml);

        // Tour detail page still preserves the full-resolution featured image
        $this->get('/tours/7-days-bangladesh-highlights-tour')
            ->assertStatus(200)
            ->assertSee('assets/images/tours/7-days-bangladesh-highlights.webp', false);

        // Contrast & composited transition checks in minified CSS
        $minCss = file_get_contents(public_path('css/style.min.css'));
        $this->assertStringContainsString('#a82821', $minCss);
        $this->assertStringContainsString('transition:transform .35s ease', $minCss);
    }

    public function test_hero_cta_stability_pagination_css_and_audit_fixes(): void
    {
        // 1. Hero CSS bottom-anchors .hero-slider-item without min-height drift across slides
        $styleCss = file_get_contents(public_path('css/style.css'));
        $minCss = file_get_contents(public_path('css/style.min.css'));
        $this->assertMatchesRegularExpression('/\.hero-slider-item\s*\{[^}]*align-items:\s*flex-end/', $styleCss);
        $this->assertStringContainsString('.hero-slider-item{position:relative;height:680px;display:flex;align-items:flex-end', $minCss);
        $this->assertDoesNotMatchRegularExpression('/\.hero-content\s*\{[^}]*min-height:/', $styleCss);

        // 2. Purged bootstrap-public.min.css includes Laravel pagination styles
        $bootstrapPublic = file_get_contents(public_path('css/bootstrap-public.min.css'));
        $this->assertStringContainsString('.page-item', $bootstrapPublic);
        $this->assertStringContainsString('.page-link', $bootstrapPublic);
        $this->assertStringContainsString('--bs-pagination-active-bg', $bootstrapPublic);

        // 3. Tour detail accordion has balanced <h3>...</h3> tags and parent-safe Expand All script
        $tourShowHtml = $this->get('/tours/7-days-bangladesh-highlights-tour')->assertStatus(200)->getContent();
        $this->assertDoesNotMatchRegularExpression('/<h3 class="accordion-header"[^>]*>(?:(?!<\/h3>)[\s\S])*?<\/h2>/', $tourShowHtml);
        $this->assertMatchesRegularExpression('/<h3 class="accordion-header"[^>]*>\s*<button[\s\S]*?<\/button>\s*<\/h3>/', $tourShowHtml);
        $this->assertStringContainsString("removeAttribute('data-bs-parent')", $tourShowHtml);

        // 4. About Bangladesh uses valid Font Awesome solid icon instead of brand-only fa-fort-awesome under fas
        $aboutBdHtml = $this->get('/about-bangladesh')->assertStatus(200)->getContent();
        $this->assertStringNotContainsString('fas fa-fort-awesome', $aboutBdHtml);
        $this->assertStringContainsString('fas fa-landmark', $aboutBdHtml);
    }
}
