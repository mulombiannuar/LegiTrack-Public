<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The public website follows LegiTrack's System Settings: branding, contact details,
 * social media, the notice banner and the registration switch.
 */
class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.remote_base_url' => 'https://legitrack.test']);
    }

    private function fakeSettings(array $site = []): void
    {
        Http::fake([
            'legitrack.test/up' => Http::response('', 200),
            'legitrack.test/api/site-settings' => Http::response(['data' => array_replace_recursive([
                'name' => 'County Assembly of Kisumu',
                'colors' => ['primary' => '#7a1f2b', 'accent' => '#d4a017'],
                'logos' => ['logo' => 'https://legitrack.test/storage/branding/logo.png', 'logo_white' => 'https://legitrack.test/storage/branding/white.png',
                    'emblem' => 'https://legitrack.test/storage/branding/seal.png', 'favicon' => 'https://legitrack.test/storage/branding/icon.png', 'custom' => true],
                'site' => ['title' => 'Kisumu Bills Tracker', 'description' => 'Follow every Bill before the County Assembly of Kisumu.',
                    'welcome_title' => 'Follow Kisumu\'s laws', 'notice' => 'The site will be down on Saturday from 8 am.',
                    'registration_enabled' => true, 'comments_enabled' => true],
                'contact' => ['email' => 'clerk@kisumuassembly.go.ke', 'phone' => '+254 57 202 0000', 'address' => 'County Assembly Buildings, Kisumu',
                    'office_hours' => 'Monday to Friday, 8 am to 5 pm'],
                'social' => ['x' => 'https://x.com/KisumuAssembly', 'facebook' => 'https://facebook.com/KisumuAssembly'],
            ], $site)]),
            'legitrack.test/*' => Http::response(['status' => true, 'data' => ['data' => []]], 200),
        ]);
    }

    public function test_pages_use_the_legislatures_branding_contact_details_and_notice(): void
    {
        $this->fakeSettings();

        $this->get('/contact-us')->assertOk()
            ->assertSee('https://legitrack.test/storage/branding/logo.png', false)
            ->assertSee('https://legitrack.test/storage/branding/white.png', false)
            ->assertSee('https://legitrack.test/storage/branding/icon.png', false)
            ->assertSee('--lt-navy: #7a1f2b', false)
            ->assertSee('<title>Contact Us | Kisumu Bills Tracker</title>', false)
            ->assertSee('Follow every Bill before the County Assembly of Kisumu.')
            ->assertSee('The site will be down on Saturday from 8 am.')
            ->assertSee('clerk@kisumuassembly.go.ke')
            ->assertSee('tel:+254572020000', false)
            ->assertSee('Monday to Friday, 8 am to 5 pm')
            ->assertSee('https://x.com/KisumuAssembly', false)
            ->assertDontSee('mulantech', false);
    }

    public function test_without_settings_the_site_keeps_its_own_look(): void
    {
        Http::fake(['legitrack.test/up' => Http::response('', 200), 'legitrack.test/*' => Http::response([], 200)]);

        $this->get('/contact-us')->assertOk()
            ->assertSee(asset('images/logos/legitrack-logo.png'), false)
            ->assertSee('Streamlining Bill Progress from Proposal to Passage')
            ->assertDontSee('--lt-navy:', false)
            ->assertDontSee('lt-site-notice', false);
    }

    public function test_registration_can_be_closed(): void
    {
        $this->fakeSettings(['site' => ['registration_enabled' => false]]);

        $this->get('/login')->assertOk()->assertDontSee('Register Now');
        $this->get('/register')->assertRedirect(route('login'))->assertSessionHas('warning');
        $this->post('/register', [
            'first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com', 'mobile_no' => '0712345678', 'national_id_no' => '12345678',
            'gender' => 'female', 'county_id' => 1, 'sub_county_id' => 1, 'ward_id' => 1, 'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'));
        Http::assertNotSent(fn ($request) => str_ends_with($request->url(), '/api/register'));
    }
}
