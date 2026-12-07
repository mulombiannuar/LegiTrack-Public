<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The Media list (featured item, tabs, search) and an item's own page (a news story or a
 * publication with its reader), built from LegiTrack's bill publications API.
 */
class MediaPagesTest extends TestCase
{
    use RefreshDatabase;

    private const PDF = 'data:application/octet-stream;base64,JVBERi0xLjQKJcfsj6IKMSAwIG9iago8PD4+CmVuZG9iagp0cmFpbGVyCjw8Pj4KJSVFT0YK';

    /** A 1×1 PNG. */
    private const PNG = 'data:application/octet-stream;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.remote_base_url' => 'https://legitrack.test']);
    }

    private function item(string $slug, string $title, int $category, string $date, array $extra = []): array
    {
        return $extra + [
            'id' => crc32($slug),
            'slug' => $slug,
            'title' => $title,
            'category_id' => (string) $category,
            'content' => '<p>About '.$title.'.</p>',
            'media_file' => $category === 0 ? self::PNG : self::PDF,
            'bill_title' => null,
            'created_at' => $date,
            'updated_at' => $date,
        ];
    }

    private function sampleList(): array
    {
        return [
            $this->item('guide', 'Citizens Guide', 1, '2026-12-03T09:00:00Z'),
            $this->item('hearings', 'Hearings open at KICC', 0, '2026-12-05T09:00:00Z', ['bill_title' => 'The Finance Bill, 2026']),
            $this->item('forum', 'Kisumu forum', 0, '2026-11-20T09:00:00Z'),
            $this->item('report', 'Quarterly Report', 1, '2026-11-28T09:00:00Z'),
        ];
    }

    private function fakeApi(array $items): void
    {
        $bySlug = collect($items)->keyBy('slug');

        Http::fake(function ($request) use ($items, $bySlug) {
            $url = $request->url();

            return match (true) {
                str_ends_with($url, '/up') => Http::response('', 200),
                str_contains($url, 'api/get-bill-publications') => Http::response(['data' => ['data' => $items]]),
                (bool) preg_match('#api/get-bill-publication/([^/?]+)#', $url, $m) => $bySlug->has($m[1])
                    ? Http::response(['data' => ['data' => $bySlug[$m[1]]]])
                    : Http::response(['message' => 'Not found'], 404),
                default => Http::response('', 404),
            };
        });
    }

    public function test_the_list_features_the_newest_item_and_shows_the_rest_newest_first(): void
    {
        $this->fakeApi($this->sampleList());

        $this->get('/media')->assertOk()
            ->assertSee('md-featured', false)
            ->assertSeeInOrder(['Hearings open at KICC', 'Read the story', 'Citizens Guide', 'Quarterly Report', 'Kisumu forum'])
            ->assertSee('The Finance Bill, 2026')
            ->assertSee(route('media-image', ['slug' => 'hearings', 'v' => strtotime('2026-12-05T09:00:00Z')]), false)
            ->assertSee(route('get-media', 'guide'));
    }

    public function test_tabs_and_search_filter_the_list(): void
    {
        $this->fakeApi($this->sampleList());

        $this->get('/media?type=publications')->assertOk()
            ->assertDontSee('md-featured', false)
            ->assertSee('Citizens Guide')
            ->assertSee('Quarterly Report')
            ->assertDontSee('Kisumu forum');

        $this->get('/media?type=news')->assertOk()
            ->assertSee('Kisumu forum')
            ->assertDontSee('Citizens Guide');

        $this->get('/media?q=finance')->assertOk()
            ->assertSee('<strong>1</strong> result', false)
            ->assertSee('Hearings open at KICC')
            ->assertDontSee('Kisumu forum');

        $this->get('/media?q=nothing-like-this')->assertOk()
            ->assertSee('Nothing matches');
    }

    public function test_a_news_story_shows_its_photo_text_and_share_links(): void
    {
        $this->fakeApi([
            $this->item('hearings', 'Hearings open at KICC', 0, '2026-12-05T09:00:00Z', [
                'bill_title' => 'The Finance Bill, 2026',
                'content' => '<p onclick="alert(1)">Hearings run for five days.</p><script>alert(2)</script>',
            ]),
            $this->item('guide', 'Citizens Guide', 1, '2026-12-03T09:00:00Z'),
        ]);

        $this->get('/media/hearings')->assertOk()
            ->assertSee('Hearings run for five days.')
            ->assertDontSee('onclick', false)
            ->assertDontSee('<script>alert(2)', false)
            ->assertSee('data:image/png;base64,', false)
            ->assertSee('Find this Bill')
            ->assertSee('https://wa.me/?text=', false)
            ->assertSee('More from Media')
            ->assertSee('Citizens Guide')
            ->assertDontSee('id="flipbookContainer"', false);
    }

    public function test_a_publication_opens_in_the_reader_with_a_download(): void
    {
        $this->fakeApi([$this->item('guide', 'Citizens Guide', 1, '2026-12-03T09:00:00Z')]);

        $this->get('/media/guide')->assertOk()
            ->assertSee('id="flipbookContainer"', false)
            ->assertSee('id="doc-file"', false)
            ->assertSee('citizens-guide.pdf')
            ->assertSee('Download PDF');
    }

    public function test_the_image_route_serves_a_news_photo_and_refuses_anything_else(): void
    {
        $this->fakeApi($this->sampleList());

        $this->get('/media/hearings/image?v=1')->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->get('/media/guide/image?v=1')->assertNotFound();
    }

    public function test_an_unknown_item_is_a_not_found_page(): void
    {
        $this->fakeApi($this->sampleList());

        $this->get('/media/nope')->assertNotFound()
            ->assertSee('This item is not available');
    }
}
