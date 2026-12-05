<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The tracker pages: stage dates, more filters, short links, comparing
 * versions, the calendar, statistics, committees, Members, alerts and Kiswahili.
 */
class TrackerPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.remote_base_url' => 'https://legitrack.test']);
    }

    private function bill(array $overrides = []): array
    {
        return $overrides + [
            'id' => 7, 'slug' => 'the-roads-bill', 'title' => 'the roads bill', 'subject' => 'Roads', 'plain_summary' => null, 'excerpt' => 'Sets up a roads fund.',
            'number' => 'National Assembly Bills No. 4 of 2025', 'short_path' => '2025/na-4', 'year' => 2025, 'house' => 'National Assembly of Kenya',
            'category' => 'ordinary', 'category_label' => 'Ordinary Bill', 'type' => 'Public Bill', 'sponsor' => 'Hon. Aisha Hassan', 'sponsor_id' => 12,
            'status' => 'before_parliament', 'status_label' => 'Before Parliament', 'stage' => 'Second Reading', 'latest_outcome' => 'Second Reading Passed',
            'gazette_published_at' => '2025-09-16', 'gazette_supplement_number' => '41', 'published_on' => '2025-09-16', 'updated_at' => '2026-05-20', 'open_for_comment_until' => null,
        ];
    }

    private function stats(int $total = 3): array
    {
        return [
            'total' => $total, 'became_law_percent' => 33,
            'by_status' => [
                ['key' => 'before_parliament', 'label' => 'Before Parliament', 'total' => 1], ['key' => 'passed', 'label' => 'Passed by Parliament', 'total' => 1],
                ['key' => 'became_law', 'label' => 'Became law', 'total' => 1], ['key' => 'did_not_proceed', 'label' => 'Did not proceed', 'total' => 0],
            ],
            'by_year' => [['year' => '2026', 'total' => 2, 'became_law' => 0], ['year' => '2025', 'total' => 1, 'became_law' => 1]],
            'by_house' => [['house' => 'National Assembly of Kenya', 'total' => 3]],
            'by_category' => [['category' => 'ordinary', 'label' => 'Ordinary Bill', 'total' => 3]],
            'pipeline' => [['stage' => 'Second Reading', 'total' => 1]],
            'days_to_assent' => ['count' => 1, 'average' => 162, 'median' => 162, 'fastest' => 162, 'slowest' => 162],
        ];
    }

    private function fakeApi(array $extra = []): void
    {
        Http::fake($extra + [
            'legitrack.test/up' => Http::response('', 200),
            'legitrack.test/api/public/bills/filter-options' => Http::response(['data' => [
                'years' => [['year' => 2026, 'total' => 29], ['year' => 2025, 'total' => 12]],
                'sponsors' => [['id' => 12, 'name' => 'Hon. Aisha Hassan', 'total' => 2]], 'committees' => [['id' => 5, 'name' => 'Committee on Transport', 'total' => 1]],
            ]]),
            'legitrack.test/api/public/bills/stage-dates*' => Http::response(['data' => [
                'columns' => [['key' => 'publication', 'label' => 'Published in the Kenya Gazette'], ['key' => 'first_reading', 'label' => 'First Reading'], ['key' => 'assent', 'label' => 'Assent by the President']],
                'bills' => [$this->bill(['dates' => ['publication' => '2025-09-16', 'first_reading' => '2025-10-10']])],
                'meta' => ['total' => 1, 'page' => 1, 'last_page' => 1, 'per_page' => 25, 'years' => [['year' => 2025, 'total' => 1]]],
            ]]),
            'legitrack.test/api/public/bills/by-number/2025/na/4' => Http::response(['data' => ['slug' => 'the-roads-bill']]),
            'legitrack.test/api/public/bills/by-number/*' => Http::response(['message' => 'Bill not found'], 404),
            'legitrack.test/api/public/bills/the-roads-bill/compare*' => Http::response(['data' => [
                'bill' => $this->bill(), 'versions' => [['number' => '1.0', 'date' => '2025-09-16'], ['number' => '2.0', 'date' => '2025-12-01']],
                'from' => ['number' => '1.0', 'date' => '2025-09-16'], 'to' => ['number' => '2.0', 'date' => '2025-12-01'],
                'rows' => [['type' => 'unchanged', 'old' => '1. Short title', 'new' => '1. Short title'], ['type' => 'changed', 'old' => 'maintain <del>old</del> roads', 'new' => 'maintain <ins>and repair</ins> roads']],
                'stats' => ['added' => 0, 'removed' => 0, 'changed' => 1, 'unchanged' => 1, 'words_added' => 2, 'words_removed' => 1],
            ]]),
            'legitrack.test/api/public/bills/*/compare*' => Http::response(['message' => 'This Bill has only one published version.'], 404),
            'legitrack.test/api/public/bills*' => Http::response(['data' => ['bills' => [$this->bill()], 'meta' => ['total' => 1, 'page' => 1, 'last_page' => 1, 'per_page' => 10, 'status_counts' => ['before_parliament' => 1], 'open_for_comment' => 0, 'years' => []]]]),
            'legitrack.test/api/public/statistics*' => Http::response(['data' => $this->stats()]),
            'legitrack.test/api/public/committees/5' => Http::response(['data' => ['id' => 5, 'name' => 'Committee on Transport', 'description' => 'Roads and railways.', 'chairperson' => 'Hon. John Otieno', 'bills' => 1,
                'members' => [['id' => 12, 'name' => 'Hon. Aisha Hassan']], 'open_calls' => [['slug' => 'the-roads-bill', 'title' => 'the roads bill', 'opens_on' => '2026-05-25', 'closes_on' => '2026-06-08']]]]),
            'legitrack.test/api/public/committees/*' => Http::response(['message' => 'Committee not found'], 404),
            'legitrack.test/api/public/committees' => Http::response(['data' => [['id' => 5, 'name' => 'Committee on Transport', 'description' => null, 'chairperson' => 'Hon. John Otieno', 'bills' => 1]]]),
            'legitrack.test/api/public/calendar.ics' => Http::response("BEGIN:VCALENDAR\r\nEND:VCALENDAR\r\n", 200, ['Content-Type' => 'text/calendar']),
            'legitrack.test/api/public/calendar' => Http::response(['data' => ['events' => [
                ['id' => 'window-1-closes', 'date' => now()->addDays(5)->toDateString(), 'type' => 'comment_closes', 'title' => 'Last day for public comment', 'detail' => 'Submissions close today.', 'bill_slug' => 'the-roads-bill', 'bill_title' => 'the roads bill', 'bill_number' => 'National Assembly Bills No. 4 of 2025'],
                ['id' => 'window-1-opens', 'date' => now()->subDays(3)->toDateString(), 'type' => 'comment_opens', 'title' => 'Public comment opens', 'detail' => '', 'bill_slug' => 'the-roads-bill', 'bill_title' => 'the roads bill', 'bill_number' => 'National Assembly Bills No. 4 of 2025'],
            ]]]),
            'legitrack.test/api/get-user-by-id/12' => Http::response(['data' => ['data' => ['id' => 12, 'full_name' => 'Hon. Aisha Hassan', 'party_name' => 'NARC', 'county_name' => 'NAKURU', 'constituency_name' => 'NAKURU TOWN WEST', 'profile_image' => null, 'bio' => 'Former teacher.', 'positions' => [['title' => 'Member of Parliament', 'committee' => null]]]]]),
            'legitrack.test/api/get-user-by-id/*' => Http::response(['message' => 'User not found'], 404),
            'legitrack.test/api/public/saved-searches/stop/good' => Http::response(['data' => ['stopped' => true, 'name' => 'Money Bills']]),
            'legitrack.test/api/public/saved-searches/stop/*' => Http::response(['data' => ['stopped' => false]], 404),
            'legitrack.test/api/public/saved-searches/3' => Http::response(['data' => ['deleted' => true]]),
            'legitrack.test/api/public/saved-searches' => Http::sequence()
                ->push(['data' => ['id' => 3, 'name' => 'Money Bills', 'filters' => ['category' => 'money'], 'created_at' => '2026-06-01']], 201)
                ->push(['data' => [['id' => 3, 'name' => 'Money Bills', 'filters' => ['category' => 'money'], 'created_at' => '2026-06-01']]]),
            'legitrack.test/*' => Http::response(['data' => []]),
        ]);
    }

    public function test_the_stage_dates_table_and_its_download(): void
    {
        $this->fakeApi(['legitrack.test/api/public/bills/stage-dates?format=csv*' => Http::response("\"Bill number\",Title\n", 200, ['Content-Type' => 'text/csv'])]);

        $this->get('/bills/tracker?year=2025&sponsor=12')->assertOk()
            ->assertSee('Bill tracker')
            ->assertSeeInOrder(['Published in the Kenya Gazette', 'First Reading', 'Assent by the President'])
            ->assertSeeInOrder(['The Roads Bill', '16 Sep 2025', '10 Oct 2025', '—'])
            ->assertSee('<option value="12" selected>Hon. Aisha Hassan (2)</option>', false)
            ->assertSee(route('tracker.export', ['year' => 2025, 'sponsor' => 12]));
        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/api/public/bills/stage-dates?') && str_contains($r->url(), 'year=2025') && str_contains($r->url(), 'sponsor=12'));

        $this->get('/bills/tracker.csv?year=2025')->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->get('/bills/tracker?to=2025-01-01&from=2025-06-01')->assertSessionHasErrors('to');
    }

    public function test_more_filters_and_alerts_on_the_bills_list(): void
    {
        $this->fakeApi();

        $page = $this->get('/bills?committee=5&from=2025-01-01')->assertOk()
            ->assertSee('<details class="lt-more-filters"  open >', false)
            ->assertSee('<option value="5" selected>Committee on Transport (1)</option>', false)
            ->assertSee('Sign in to get email alerts for this search')
            ->assertSee(url('bills/2025/na-4'))
            ->assertSee(route('member', 12));
        $page->assertDontSee('Only Bills I follow');
        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/api/public/bills?') && str_contains($r->url(), 'committee=5') && str_contains($r->url(), 'from=2025-01-01'));

        // "Bills I follow" needs a signed-in visitor; their token goes with the request.
        $this->get('/bills?following=1');
        Http::assertNotSent(fn (Request $r) => str_contains($r->url(), 'following=1'));
        $this->actingAs(User::factory()->create())->withSession(['api_token' => 'token-123'])
            ->get('/bills?following=1')->assertOk()->assertSee('Only Bills I follow')->assertSee('Email me when new Bills are published');
        Http::assertSent(fn (Request $r) => str_contains($r->url(), 'following=1') && $r->hasHeader('Authorization', 'Bearer token-123'));
    }

    public function test_saving_listing_deleting_and_stopping_alerts(): void
    {
        $this->fakeApi();
        $this->get('/alerts')->assertRedirect(route('login'));
        $this->post('/alerts', ['category' => 'money'])->assertRedirect(route('login'));

        $user = User::factory()->create();
        $this->actingAs($user)->withSession(['api_token' => 'token-123'])
            ->post('/alerts', ['category' => 'money', 'sort' => 'title', 'following' => 1])->assertRedirect(route('alerts'))->assertSessionHas('success');
        Http::assertSent(fn (Request $r) => $r->method() === 'POST' && str_ends_with($r->url(), '/api/public/saved-searches')
            && $r['filters'] === ['category' => 'money'] && $r->hasHeader('Authorization', 'Bearer token-123'));

        $this->get('/alerts')->assertOk()->assertSee('Money Bills')->assertSee(route('search', ['category' => 'money']), false);
        $this->delete('/alerts/3')->assertRedirect(route('alerts'))->assertSessionHas('success');
        Http::assertSent(fn (Request $r) => $r->method() === 'DELETE' && str_ends_with($r->url(), '/api/public/saved-searches/3'));

        $this->get('/alerts/stop/good')->assertOk()->assertSee('We have stopped the alerts for “Money Bills”.', false);
        $this->get('/alerts/stop/used')->assertOk()->assertSee('This link has already been used');
    }

    public function test_the_home_page_search_uses_the_bills_page_filters(): void
    {
        $this->fakeApi(['legitrack.test/api/get-house-categories*' => Http::response(['data' => ['data' => [['id' => 1, 'name' => 'National Assembly of Kenya'], ['id' => 2, 'name' => 'Senate of Kenya']]]])]);

        $home = $this->get('/')->assertOk()
            ->assertSee('action="'.route('search').'"', false)
            ->assertSee('<option value="2025">2025 (12)</option>', false)
            ->assertSee('<option value="12">Hon. Aisha Hassan (2)</option>', false)
            ->assertSee('<option value="2">Senate of Kenya</option>', false);
        foreach (['name="q"', 'name="house"', 'name="year"', 'name="category"', 'name="sponsor"'] as $field) {
            $home->assertSee($field, false);
        }
        $home->assertSee('<option value="'.route('search', ['sort' => 'oldest']).'">Oldest first</option>', false);
        // The old fields the Bills page never used are gone.
        foreach (['parliamentary_term_id', 'bill_stage_id', 'sponsorship_type_id', 'name="_token"'] as $old) {
            $home->assertDontSee($old, false);
        }

        $this->get('/bills?q=roads&house=1&year=2025&category=money&sponsor=12')->assertOk();
        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/api/public/bills?') && str_contains($r->url(), 'year=2025') && str_contains($r->url(), 'sponsor=12') && str_contains($r->url(), 'category=money'));
    }

    public function test_the_about_page_explains_the_process_with_real_figures(): void
    {
        $this->fakeApi(['legitrack.test/api/get-about-stats' => Http::response(['data' => ['data' => ['published_bills' => 3, 'feedbacks_count' => 1310, 'all_contributors' => 1507, 'active_contributors' => 6]]])]);

        $this->get('/about-us')->assertOk()
            ->assertSee('Follow every Bill in the Parliament of Kenya, and have your say')
            ->assertSeeInOrder(['3', 'Bills published', '1', 'Became law', '1,310', 'Comments from the public', '1,507', 'People registered'])
            ->assertSeeInOrder(['Published', 'First Reading', 'Committee and public participation', 'Second Reading', 'Third Reading', 'The other House', 'Assent by the President'])
            ->assertSee(route('search', ['open' => 1]))
            ->assertSee(route('tracker'))->assertSee(route('calendar'))->assertSee(route('statistics'))
            ->assertDontSee('data-count', false);

        $this->get('/about-us?lang=sw')->assertOk()->assertSee('Jinsi Mswada unavyokuwa sheria')->assertSee('Fuatilia kila Mswada katika Bunge la Kenya');
    }

    public function test_short_links_go_to_the_bill(): void
    {
        $this->fakeApi();

        $this->get('/bills/2025/na-4')->assertStatus(301)->assertRedirect(route('get-bill-details', 'the-roads-bill'));
        $this->get('/bills/2025/NA-4')->assertStatus(301);
        $this->get('/bills/2025/na-99')->assertNotFound()->assertSee('We could not find NA Bill No. 99 of 2025.');
    }

    public function test_comparing_two_versions(): void
    {
        $this->fakeApi();

        $this->get('/bills/the-roads-bill/compare?from=1.0&to=2.0')->assertOk()
            ->assertSee('What changed')
            ->assertSee('maintain <ins>and repair</ins> roads', false)
            ->assertSee('<del>old</del>', false)
            ->assertSee('<option value="2.0" selected>', false);
        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/the-roads-bill/compare?from=1.0&to=2.0'));
        $this->get('/bills/the-water-bill/compare')->assertNotFound()->assertSee('only one published version');
    }

    public function test_calendar_and_its_feed(): void
    {
        $this->fakeApi();

        $this->get('/calendar')->assertOk()
            ->assertSee('Last day for public comment')->assertSee('Submissions close today.')
            ->assertSee('Earlier this week (1)')
            ->assertSee('webcal://', false);
        $this->get('/calendar.ics')->assertOk()->assertHeader('Content-Type', 'text/calendar; charset=utf-8')->assertSee('BEGIN:VCALENDAR');
    }

    public function test_statistics_committees_and_member_pages(): void
    {
        $this->fakeApi();

        $this->get('/statistics')->assertOk()
            ->assertSee('Bills published each year')->assertSee('33%')->assertSee('162 days')
            ->assertSeeInOrder(['2026', '2', '2025', '1']);
        $this->get('/committees')->assertOk()->assertSee('Committee on Transport')->assertSee(route('committee', 5));
        $this->get('/committees/5')->assertOk()
            ->assertSee('Roads and railways.')->assertSee('Hon. John Otieno')->assertSee('Have your say')->assertSee('The Roads Bill');
        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/api/public/statistics?committee=5'));
        $this->get('/committees/9')->assertNotFound();

        $this->get('/members/12')->assertOk()
            ->assertSee('Hon. Aisha Hassan')->assertSee('NARC')->assertSee('Nakuru Town West, Nakuru')->assertSee('Former teacher.')->assertSee('Bills sponsored');
        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/api/public/bills?') && str_contains($r->url(), 'sponsor=12'));
        $this->get('/members/40')->assertNotFound();
    }

    public function test_the_site_can_be_read_in_kiswahili(): void
    {
        $this->fakeApi();

        $this->get('/bills')->assertOk()->assertSee('<html lang="en">', false)->assertSee('Kiswahili')->assertSee('All Bills');
        $this->from('/bills')->get('/language/sw')->assertRedirect('/bills')->assertSessionHas('locale', 'sw');
        $this->get('/bills')->assertOk()->assertSee('<html lang="sw">', false)
            ->assertSee('Miswada yote')->assertSee('Mbele ya Bunge')->assertSee('Mswada 1')->assertSee('English');
        $this->get('/statistics')->assertSee('Takwimu');
        $this->get('/language/fr')->assertNotFound();
        $this->get('/bills?lang=en')->assertSee('All Bills');
    }
}
