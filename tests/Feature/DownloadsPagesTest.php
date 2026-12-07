<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The downloads list (search, sort, pages) and a document's own page
 * (facts, viewer, other downloads), built from LegiTrack's downloads API.
 */
class DownloadsPagesTest extends TestCase
{
    use RefreshDatabase;

    /** A tiny but valid-looking PDF body, as LegiTrack sends it: an octet-stream data URI. */
    private const PDF_DATA_URI = 'data:application/octet-stream;base64,JVBERi0xLjQKJcfsj6IKMSAwIG9iago8PD4+CmVuZG9iagp0cmFpbGVyCjw8Pj4KJSVFT0YK';

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.remote_base_url' => 'https://legitrack.test']);
    }

    private function download(string $slug, string $name, string $updatedAt, string $description = '<p>An official document.</p>'): array
    {
        return ['id' => crc32($slug), 'slug' => $slug, 'name' => $name, 'description' => $description, 'updated_at' => $updatedAt];
    }

    private function fakeApi(array $downloads, ?array $detail = null): void
    {
        Http::fake([
            'legitrack.test/up' => Http::response('', 200),
            'legitrack.test/api/get-downloads' => Http::response(['data' => ['data' => $downloads]]),
            'legitrack.test/api/get-download/*' => $detail
                ? Http::response(['data' => ['data' => $detail]])
                : Http::response(['message' => 'Download not found'], 404),
        ]);
    }

    private function sampleList(): array
    {
        return [
            $this->download('senate-standing-orders', 'Senate Standing Orders', '2025-01-20T10:00:00Z', '<p>Rules of procedure of the <strong>Senate</strong>.</p>'),
            $this->download('addendum-on-questions', 'Addendum on Questions', '2025-03-01T10:00:00Z'),
            $this->download('budget-guide', 'Citizens Budget Guide', '2024-11-05T10:00:00Z'),
        ];
    }

    public function test_the_list_shows_every_download_newest_first_with_a_link_to_its_page(): void
    {
        $this->fakeApi($this->sampleList());

        $this->get('/downloads')->assertOk()
            ->assertSee('<strong>3</strong> documents', false)
            ->assertSeeInOrder(['Addendum on Questions', 'Senate Standing Orders', 'Citizens Budget Guide'])
            ->assertSee('Rules of procedure of the Senate.')
            ->assertDontSee('<strong>Senate</strong>', false)
            ->assertSee(route('get-download', 'senate-standing-orders'));
    }

    public function test_the_list_can_be_searched_and_sorted(): void
    {
        $this->fakeApi($this->sampleList());

        $this->get('/downloads?q=standing')->assertOk()
            ->assertSee('Senate Standing Orders')
            ->assertDontSee('Citizens Budget Guide')
            ->assertSee('Clear search');

        $this->get('/downloads?sort=name')->assertOk()
            ->assertSeeInOrder(['Addendum on Questions', 'Citizens Budget Guide', 'Senate Standing Orders']);

        $this->get('/downloads?q=nothing-like-this')->assertOk()
            ->assertSee('No documents match');
    }

    public function test_the_list_is_paged_nine_at_a_time(): void
    {
        $many = collect(range(1, 11))->map(fn ($i) => $this->download("doc-$i", sprintf('Document %02d', $i), sprintf('2025-01-%02dT10:00:00Z', $i)))->all();
        $this->fakeApi($many);

        $this->get('/downloads?sort=name')->assertOk()->assertSee('Document 09')->assertDontSee('Document 10');
        $this->get('/downloads?sort=name&page=2')->assertOk()->assertSee('Document 10')->assertSee('Document 11')->assertDontSee('Document 09');
    }

    public function test_a_document_page_shows_its_details_viewer_and_other_downloads(): void
    {
        $detail = $this->download('senate-standing-orders', 'Senate Standing Orders', '2025-01-20T10:00:00Z') + ['media_file' => self::PDF_DATA_URI];
        $this->fakeApi($this->sampleList(), $detail);

        $this->get('/downloads/senate-standing-orders')->assertOk()
            ->assertSee('Senate Standing Orders')
            ->assertSee('About this document')
            ->assertSee('An official document.')
            ->assertSee('PDF')
            ->assertSee('senate-standing-orders.pdf')
            ->assertSee('Download PDF')
            ->assertSee('id="flipbookContainer"', false)
            ->assertSee('Other downloads')
            ->assertSee(route('get-download', 'addendum-on-questions'));
    }

    public function test_a_document_whose_file_is_missing_says_so_instead_of_loading_forever(): void
    {
        $detail = $this->download('senate-standing-orders', 'Senate Standing Orders', '2025-01-20T10:00:00Z') + ['media_file' => null];
        $this->fakeApi($this->sampleList(), $detail);

        $this->get('/downloads/senate-standing-orders')->assertOk()
            ->assertSee('The file is not available right now')
            ->assertDontSee('id="flipbookContainer"', false)
            ->assertDontSee('Download PDF');
    }

    public function test_an_unknown_document_is_a_404_with_a_way_back(): void
    {
        $this->fakeApi($this->sampleList());

        $this->get('/downloads/no-such-document')->assertNotFound()
            ->assertSee('This document is not available')
            ->assertSee(route('downloads'));
    }
}
