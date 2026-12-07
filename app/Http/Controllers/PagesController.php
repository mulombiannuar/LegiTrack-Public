<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SearchBillsRequest;
use App\Services\APIService;
use App\Support\InlineFile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PagesController extends Controller
{
    public function __construct(
        private readonly APIService $apiService,
    ) {}

    public function homePage(): View
    {
        $isApiReachable = $this->apiService->isApiReachable();

        $pageData = [
            'page_name' => 'pages',
            'title' => 'Home Page',
            'is_api_reachable' => $isApiReachable,
            'house_categories' => $isApiReachable ? $this->apiService->getHouseCategories() : [],
        ];

        if (! $isApiReachable) {
            return view('app.pages.default_page', $pageData);
        }

        return view(
            'app.pages.home_page',
            array_merge($pageData, $this->getPageData())
        );
    }

    public function aboutPage(): View
    {
        $pageData = [
            'page_name' => 'pages',
            'title' => 'About Us',
            'stats' => $this->apiService->getAboutStats(),
        ];

        return view('app.pages.about_page', $pageData);
    }

    public function privacyPolicyPage(): View
    {
        $pageData = [
            'page_name' => 'pages',
            'title' => 'Privacy Policy',
            'contact_email' => config('mail.from.address'),
            'effective_date' => '5 December 2026',
        ];

        return view('app.pages.privacy_policy_page', $pageData);
    }

    public function contactPage(): View
    {
        $pageData = [
            'page_name' => 'pages',
            'title' => 'Contact Us',
        ];

        return view('app.pages.contact_page', $pageData);
    }

    public function searchResults(SearchBillsRequest $request): View
    {
        $filters = $this->billFilters($request);
        $result = $this->apiService->getPublicBills($filters + ['page' => $request->integer('page', 1)]);

        return view('app.pages.bills_page', [
            'page_name' => 'pages',
            'title' => 'Bills',
            'bills' => $result['bills'],
            'meta' => $result['meta'],
            'filters' => $filters,
            'house_categories' => collect($this->apiService->getHouseCategories())
                ->mapWithKeys(fn ($house) => [(int) data_get($house, 'id') => (string) data_get($house, 'attributes.name', data_get($house, 'name'))])
                ->filter(),
        ]);
    }

    /**
     * One-click unsubscribe from a Bill update email.
     */
    public function unfollowFromEmail(string $token): View
    {
        $title = $this->apiService->unfollowByToken($token);

        return view('app.pages.unfollow_page', [
            'page_name' => 'pages',
            'title' => 'Bill updates',
            'bill_title' => $title,
        ]);
    }

    /**
     * Open data: the Bills on the current list as a CSV file.
     */
    public function exportBills(SearchBillsRequest $request): \Symfony\Component\HttpFoundation\Response
    {
        $csv = $this->apiService->exportPublicBillsCsv($this->billFilters($request));
        abort_if($csv === null, 503, 'The data download is not available right now. Please try again shortly.');

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="kenya-bills-'.now()->format('Y-m-d').'.csv"',
        ]);
    }

    /**
     * How many Bills a sponsor has, and up to three of them other than the one being viewed.
     *
     * @return array{total: int, bills: array<int, array{slug: string, title: string, stage: ?string, number: ?string}>}
     */
    private function sponsorOtherBills(int $sponsorId, int $currentBillId): array
    {
        $result = $this->apiService->getBills(['sponsor_id' => $sponsorId, 'paginate' => 4, 'page' => 1]);

        $bills = collect($result['data'] ?? [])
            ->reject(fn ($bill) => (int) ($bill['id'] ?? 0) === $currentBillId)
            ->take(3)
            ->map(fn ($bill) => [
                'slug' => data_get($bill, 'attributes.slug'),
                'title' => data_get($bill, 'attributes.title'),
                'stage' => data_get($bill, 'attributes.bill_stage_name'),
                'number' => data_get($bill, 'attributes.published_bill_number'),
            ])
            ->filter(fn ($bill) => $bill['slug'] && $bill['title'])
            ->values()
            ->all();

        return ['total' => (int) ($result['total'] ?? 0), 'bills' => $bills];
    }

    /**
     * @return array<string, mixed>
     */
    private function billFilters(SearchBillsRequest $request): array
    {
        return $request->filters();
    }

    public function sponsorBills(Request $request): View
    {
        $sponsorId = (int) $request->input('sponsor_id');
        $sponsor = data_get($this->apiService->getUserById($sponsorId), 'data.data');

        if (! is_array($sponsor) || empty($sponsor['id'])) {
            return view('app.pages.bill_not_found', [
                'title' => 'Bill not found',
                'page_name' => 'pages',
            ]);
        }

        $billSponsorPositions = $this->apiService->getUserPositions($sponsor['id']);

        $title = $sponsor['full_name'].' Sponsored Published Bills';
        $description = 'Showing results of published bills sponsored by '.ucwords($sponsor['full_name']);

        $searchQuery = [
            'sponsor_id' => $sponsorId,
            'with_html' => true,
            'paginate' => 10,
            'page' => 1,
        ];

        $pageData = [
            'title' => $title,
            'page_name' => 'pages',
            'search_title' => $title,
            'search_desc' => $description,
            'search_query' => $searchQuery,
            'bill_sponsor' => $sponsor,
            'user_positions' => $billSponsorPositions['data'] ?? [],
        ];

        return view('app.pages.sponsor_bills_page', $pageData);
    }

    public function getBillDetails(string $slug): View
    {
        // Only Bills published in the Kenya Gazette are public; drafts are not.
        $publicBill = $this->apiService->getPublicBill($slug);
        abort_if(empty($publicBill), 404);

        $billData = $this->apiService->getBill($slug);
        $bill = $billData['attributes'] ?? [];

        abort_if(empty($bill) || empty($billData['id']), 404);

        $billId = (int) $billData['id'];
        $billCompletedStages = $this->apiService->getBillCompletedStages($billId);
        $billSponsor = data_get($this->apiService->getUserById((int) $bill['sponsor_id']), 'data.data', []);

        $billVersionsData = $this->apiService->getBillVersions($slug);
        $billVersions = $billVersionsData['status'] ? $billVersionsData['data']['data'] : [];

        $billFeedbacks = $this->apiService->getBillFeedbacks($billId, userId());
        $billFeedbacks = $billFeedbacks['status'] ? $billFeedbacks['data']['data'] : [];

        $billSponsorPositions = isset($billSponsor['id']) ? $this->apiService->getUserPositions((int) $billSponsor['id']) : [];
        $sponsorBills = isset($billSponsor['id']) ? $this->sponsorOtherBills((int) $billSponsor['id'], $billId) : ['total' => 0, 'bills' => []];

        $pageData = [
            'bill' => $billData,
            'page_name' => 'pages',
            'title' => $bill['title'],
            'bill_sponsor' => $billSponsor,
            'bill_versions' => $billVersions,
            'bill_feedbacks' => $billFeedbacks,
            'bill_completed_stages' => $billCompletedStages,
            'user_positions' => $billSponsorPositions['data'] ?? [],
            'sponsor_bills' => $sponsorBills,
            // The committee's call for memoranda (Art. 118): open, upcoming or closed
            'participation' => $publicBill['participation'] ?? $bill['participation'] ?? null,
            'public_bill' => $publicBill,
            'follow' => auth()->check() ? $this->apiService->getBillFollowing($slug) : ['following' => false, 'followers' => (int) ($publicBill['followers'] ?? 0)],
        ];

        return view('app.pages.bill_details_page', $pageData);
    }

    public function getBillVersion(string $slug, string $number): Response
    {
        // LegiTrack only returns published versions of Bills published in the Gazette.
        $billVersionData = $this->apiService->getBillVersion($slug, $number);
        $billVersion = $billVersionData['status'] ? ($billVersionData['data']['data'] ?? []) : [];
        $title = $billVersion
            ? $billVersion['bill_title'].' Bill Version '.$billVersion['version_number']
            : 'Bill Version Not Found';

        $pageData = [
            'page_name' => 'pages',
            'title' => $title,
            'bill_version' => $billVersion,
        ];

        return response()->view('app.pages.bill_version_page', $pageData, $billVersion ? 200 : 404);
    }

    public function mediaPage(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = in_array($request->query('type'), ['news', 'publications'], true) ? $request->query('type') : 'all';
        $all = collect($this->apiService->getMediaItems());
        $isNews = fn (array $item) => (string) ($item['category_id'] ?? '') === '0';

        $matches = $all
            ->filter(fn (array $item) => match ($type) {
                'news' => $isNews($item),
                'publications' => ! $isNews($item),
                default => true,
            })
            ->filter(fn (array $item) => $search === '' || Str::contains(
                ($item['title'] ?? '').' '.($item['bill_title'] ?? '').' '.strip_tags($item['content'] ?? ''), $search, true
            ))
            ->values();

        // The newest item leads the first page of the unfiltered list.
        $featured = $search === '' && $type === 'all' ? $matches->first() : null;
        if ($featured) {
            $matches = $matches->slice(1)->values();
        }

        $perPage = 9;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $items = new LengthAwarePaginator($matches->forPage($page, $perPage)->values(), $matches->count(), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        return view('app.pages.media_page', [
            'page_name' => 'media',
            'title' => 'News & Publications',
            'items' => $items,
            'featured' => $page === 1 ? $featured : null,
            'counts' => [
                'all' => $all->count(),
                'news' => $all->filter($isNews)->count(),
                'publications' => $all->reject($isNews)->count(),
            ],
            'search' => $search,
            'type' => $type,
        ]);
    }

    public function getMediaBySlug(string $slug): Response
    {
        $publicationData = $this->apiService->getPublication($slug);
        $publication = $publicationData['status'] ? ($publicationData['data']['data'] ?? []) : [];
        $file = $publication ? InlineFile::fromDataUri($publication['media_file'] ?? null) : null;

        $pageData = [
            'title' => $publication['title'] ?? 'Not Found',
            'page_name' => 'media',
            'publication' => $publication,
            'file' => $file?->toArray($publication['title'] ?? 'publication'),
            'is_news' => (string) ($publication['category_id'] ?? '') === '0',
            'content_html' => $this->safeHtml($publication['content'] ?? ''),
            'others' => $publication
                ? collect($this->apiService->getMediaItems())->reject(fn (array $item) => ($item['slug'] ?? null) === $slug)->take(3)->values()
                : collect(),
        ];

        return response()->view('app.pages.single_media_page', $pageData, $publication ? 200 : 404);
    }

    /**
     * The photo of a News & Updates item, for cards and lists, so pages link to images
     * instead of carrying them inline. "v" (the item's last update) keeps caches fresh.
     */
    public function mediaImage(Request $request, string $slug): Response
    {
        $key = 'media.image.'.$slug.'.'.substr(md5((string) $request->query('v')), 0, 10);
        $image = Cache::get($key);

        if (! $image) {
            $file = InlineFile::fromDataUri(data_get($this->apiService->getPublication($slug), 'data.data.media_file'));
            abort_unless($file?->isImage(), 404);
            $image = ['mime' => $file->mime, 'base64' => $file->base64];
            Cache::put($key, $image, now()->addDay());
        }

        return response(base64_decode($image['base64']), 200, [
            'Content-Type' => $image['mime'],
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /** Publication text is written in LegiTrack's editor: keep its formatting, drop anything that could run. */
    private function safeHtml(string $html): string
    {
        $html = strip_tags($html, '<p><br><h2><h3><h4><ul><ol><li><strong><b><em><i><u><blockquote><a><table><thead><tbody><tr><th><td>');
        $html = preg_replace('/\s+(on\w+|style)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

        return preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/i', 'href="#"', $html);
    }

    public function downloadsPage(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $sort = in_array($request->query('sort'), ['newest', 'oldest', 'name'], true) ? $request->query('sort') : 'newest';
        $all = collect($this->apiService->getDownloads());

        $matches = $all
            ->filter(fn (array $download) => $search === ''
                || Str::contains(($download['name'] ?? '').' '.strip_tags($download['description'] ?? ''), $search, true))
            ->sortBy(fn (array $download) => $sort === 'name'
                ? Str::lower($download['name'] ?? '')
                : (strtotime($download['updated_at'] ?? '') ?: 0), SORT_REGULAR, $sort === 'newest')
            ->values();

        $perPage = 9;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $downloads = new LengthAwarePaginator($matches->forPage($page, $perPage)->values(), $matches->count(), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        return view('app.pages.downloads_page', [
            'page_name' => 'downloads',
            'title' => 'Downloads',
            'downloads' => $downloads,
            'total' => $all->count(),
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function getDownloadBySlug(string $slug): Response
    {
        $downloadData = $this->apiService->getDownload($slug);
        $download = $downloadData['status'] ? ($downloadData['data']['data'] ?? []) : [];

        $pageData = [
            'title' => $download['name'] ?? 'Download Not Found',
            'page_name' => 'downloads',
            'download' => $download,
            'file' => $download ? InlineFile::fromDataUri($download['media_file'] ?? null)?->toArray($download['name'] ?? 'document') : null,
            'others' => $download ? $this->otherDownloads($slug) : collect(),
        ];

        return response()->view('app.pages.download_details_page', $pageData, $download ? 200 : 404);
    }

    /** A few other documents to suggest beside the one being read, newest first. */
    private function otherDownloads(string $slug): Collection
    {
        return collect($this->apiService->getDownloads())
            ->reject(fn (array $download) => ($download['slug'] ?? null) === $slug)
            ->sortByDesc(fn (array $download) => strtotime($download['updated_at'] ?? '') ?: 0)
            ->take(4)
            ->values();
    }

    private function getPageData(): array
    {
        return [
            'bill_types' => $this->apiService->getBillTypes(),
            'bill_stages' => $this->apiService->getBillStages(),
            'bill_sponsors' => $this->apiService->getBillSponsors(),
            'sponsorship_types' => $this->apiService->getBillSponsorshipTypes(),
        ];
    }

    private function makeSearchQuery(Request $request): array
    {
        return [
            'search' => $request->input('search', null),
            'parliamentary_term_id' => $request->input('parliamentary_term_id', null),
            'parliamentary_session_id' => $request->input('parliamentary_session_id', null),
            'bill_type_id' => $request->input('bill_type_id', null),
            'bill_stage_id' => $request->input('bill_stage_id', null),
            'sponsorship_type_id' => $request->input('sponsorship_type_id', null),
            'sponsor_id' => $request->input('sponsor_id', null),
            'paginate' => $request->input('paginate', 10),
            'page' => $request->input('page', 1),
            'with_html' => $request->input('with_html', true),
        ];
    }
}
