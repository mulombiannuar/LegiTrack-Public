<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * After signing in or registering, visitors return to the page they came from only if it is on this site.
 */
class AuthRedirectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.remote_base_url' => 'https://legitrack.test']);
        $signedIn = ['status' => true, 'data' => ['user' => ['id' => 1, 'role' => 'general public', 'full_name' => 'Jane Doe'], 'token' => 'abc']];
        Http::fake([
            'legitrack.test/up' => Http::response('', 200),
            'legitrack.test/api/register' => Http::response($signedIn, 200),
            'legitrack.test/api/login' => Http::response($signedIn, 200),
            'legitrack.test/*' => Http::response(['status' => true, 'data' => []], 200),
        ]);
    }

    public static function nextPages(): array
    {
        return [
            'no next page' => [null, '/'],
            'a page on this site' => ['privacy-policy', '/privacy-policy'],
            'a path with a slash' => ['/bills/finance-bill-2026', '/bills/finance-bill-2026'],
            'another website' => ['https://evil.example/phish', '/'],
            'a protocol-relative URL' => ['//evil.example', '/'],
            'a backslash trick' => ['/\\evil.example', '/'],
            'a javascript URL' => ['javascript:alert(1)', '/'],
            'the login page' => ['login', '/'],
            'the register page' => ['/register?next=x', '/'],
        ];
    }

    #[DataProvider('nextPages')]
    public function test_registering_returns_only_to_pages_on_this_site(?string $next, string $expected): void
    {
        $this->post('/register', $this->registration() + ['next' => $next])
            ->assertRedirect(url($expected))
            ->assertSessionHas('success');
    }

    #[DataProvider('nextPages')]
    public function test_signing_in_returns_only_to_pages_on_this_site(?string $next, string $expected): void
    {
        $this->post('/login', ['email' => 'jane@example.com', 'password' => 'password123', 'next' => $next])
            ->assertRedirect(url($expected))
            ->assertSessionHas('success');
    }

    public function test_the_success_message_shows_on_the_page_the_visitor_lands_on(): void
    {
        $this->followingRedirects()
            ->post('/register', $this->registration() + ['next' => 'privacy-policy'])
            ->assertOk()
            ->assertSee('Your account is ready and you are signed in.');
    }

    private function registration(): array
    {
        return [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'mobile_no' => '0712345678',
            'national_id_no' => '12345678',
            'gender' => 'female',
            'county_id' => 1,
            'sub_county_id' => 1,
            'ward_id' => 1,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];
    }
}
