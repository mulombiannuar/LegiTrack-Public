<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\APIRepositoryInterface;
use App\Support\InlineFile;
use Illuminate\Support\Facades\Cache;

class APIService
{
    /** @var array<string, mixed>|null */
    private ?array $legislature = null;

    public function __construct(
        private readonly APIRepositoryInterface $apiRepository,
    ) {}

    public function isApiReachable(): bool
    {
        return $this->apiRepository->isApiReachable();
    }

    public function getParliamentaryHouseTerms(int $houseCategoryId): array
    {
        return $this->unwrap($this->apiRepository->getParliamentaryHouseTerms($houseCategoryId), 'data');
    }

    public function getParliamentaryTermSessions(int $parliamentaryTermId): array
    {
        return $this->unwrap($this->apiRepository->getParliamentaryTermSessions($parliamentaryTermId), 'data');
    }

    public function getBillTypes(): array
    {
        return $this->unwrap($this->apiRepository->getBillTypes(), 'data.data');
    }

    public function getBillStages(): array
    {
        return $this->unwrap($this->apiRepository->getBillStages(), 'data.data');
    }

    public function getBillSponsors(): array
    {
        return $this->unwrap($this->apiRepository->getBillSponsors(), 'data.data');
    }

    public function getBillSponsorshipTypes(): array
    {
        return $this->unwrap($this->apiRepository->getBillSponsorshipTypes(), 'data.data');
    }

    public function getBills(array $params): array
    {
        return $this->unwrap($this->apiRepository->getBills($params), 'data');
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{bills: array<int, array<string, mixed>>, meta: array<string, mixed>}
     */
    public function getPublicBills(array $filters): array
    {
        $data = $this->unwrap($this->apiRepository->getPublicBills($filters), 'data');

        return ['bills' => $data['bills'] ?? [], 'meta' => $data['meta'] ?? ['total' => 0, 'page' => 1, 'last_page' => 1, 'status_counts' => [], 'open_for_comment' => 0]];
    }

    /**
     * The stage-dates table: each Bill with the date it reached each step.
     *
     * @param  array<string, mixed>  $filters
     * @return array{columns: array, bills: array, meta: array}
     */
    public function getStageDates(array $filters): array
    {
        $data = $this->unwrap($this->apiRepository->getStageDates($filters), 'data');

        return ['columns' => $data['columns'] ?? [], 'bills' => $data['bills'] ?? [], 'meta' => $data['meta'] ?? ['total' => 0, 'page' => 1, 'last_page' => 1, 'years' => []]];
    }

    /** @param  array<string, mixed>  $filters */
    public function exportStageDatesCsv(array $filters): ?string
    {
        return $this->apiRepository->exportStageDatesCsv($filters);
    }

    /**
     * Years, sponsors and committees with published Bills, for the search forms. Kept for ten minutes.
     *
     * @return array{years: array, sponsors: array, committees: array}
     */
    public function getFilterOptions(): array
    {
        $cached = Cache::get('legitrack.filter-options');
        if (is_array($cached)) {
            return $cached;
        }

        $result = $this->apiRepository->getFilterOptions();
        $options = ['years' => data_get($result, 'data.years', []), 'sponsors' => data_get($result, 'data.sponsors', []), 'committees' => data_get($result, 'data.committees', [])];
        if (! empty($result['status'])) {
            Cache::put('legitrack.filter-options', $options, now()->addMinutes(10));
        }

        return $options;
    }

    public function findBillSlugByNumber(int $year, string $code, int $number): ?string
    {
        return data_get($this->apiRepository->findBillByNumber($year, $code, $number), 'data.slug');
    }

    /**
     * @param  array<string, string>  $versions
     * @return array<string, mixed> empty when the Bill has fewer than two published versions
     */
    public function compareBillVersions(string $slug, array $versions): array
    {
        return $this->unwrap($this->apiRepository->compareBillVersions($slug, array_filter($versions)), 'data');
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getStatistics(array $filters = []): array
    {
        return $this->unwrap($this->apiRepository->getStatistics($filters), 'data');
    }

    public function getCommittees(): array
    {
        return $this->unwrap($this->apiRepository->getCommittees(), 'data');
    }

    public function getCommittee(int $id): array
    {
        return $this->unwrap($this->apiRepository->getCommittee($id), 'data');
    }

    /**
     * @return list<array<string, string>>
     */
    public function getCalendarEvents(): array
    {
        return $this->unwrap($this->apiRepository->getCalendar(), 'data.events');
    }

    public function getCalendarFeed(): ?string
    {
        return $this->apiRepository->getCalendarFeed();
    }

    public function getSavedSearches(): array
    {
        return $this->unwrap($this->apiRepository->getSavedSearches(), 'data');
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{saved: bool, message: ?string}
     */
    public function saveSearch(array $filters, ?string $name = null): array
    {
        $result = $this->apiRepository->saveSearch($filters, $name);

        return ['saved' => ! empty($result['status']), 'message' => $result['status'] ?? false ? null : ($result['message'] ?? null)];
    }

    public function deleteSavedSearch(int $id): bool
    {
        return ! empty($this->apiRepository->deleteSavedSearch($id)['status']);
    }

    /**
     * @return string|null the search's name, or null if the link was not recognised
     */
    public function stopSavedSearch(string $token): ?string
    {
        return data_get($this->apiRepository->stopSavedSearch($token), 'data.name');
    }

    /**
     * @return array{following: bool, followers: int}
     */
    public function getBillFollowing(string $slug): array
    {
        $data = $this->unwrap($this->apiRepository->getBillFollowing($slug), 'data');

        return ['following' => (bool) ($data['following'] ?? false), 'followers' => (int) ($data['followers'] ?? 0)];
    }

    public function followBill(string $slug, bool $follow): bool
    {
        $result = $follow ? $this->apiRepository->followBill($slug) : $this->apiRepository->unfollowBill($slug);

        return ! empty($result['status']);
    }

    /**
     * @return string|null the Bill's title, or null if the link was not recognised
     */
    public function unfollowByToken(string $token): ?string
    {
        $data = $this->unwrap($this->apiRepository->unfollowByToken($token), 'data');

        return ! empty($data['unfollowed']) ? (string) ($data['bill_title'] ?? '') : null;
    }

    public function getPublicBill(string $slug): array
    {
        return $this->unwrap($this->apiRepository->getPublicBill($slug), 'data');
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function exportPublicBillsCsv(array $filters): ?string
    {
        return $this->apiRepository->exportPublicBillsCsv($filters);
    }

    public function getBill(string $slug): array
    {
        return $this->unwrap($this->apiRepository->getBill($slug), 'data.data');
    }

    public function getBillCompletedStages(int $bill_id): array
    {
        return $this->unwrap($this->apiRepository->getBillCompletedStages($bill_id), 'data.data');
    }

    public function getUserById(int $userId): array
    {
        return $this->apiRepository->getUserById($userId);
    }

    public function getUserPositions(int $userId): array
    {
        return $this->unwrap($this->apiRepository->getUserPositions($userId), 'data');
    }

    public function getBillVersions(string $billSlug): array
    {
        return $this->apiRepository->getBillVersions($billSlug);
    }

    public function getBillVersion(string $billSlug, string $versionNumber): array
    {
        return $this->apiRepository->getBillVersion($billSlug, $versionNumber);
    }

    /** Wording used until LegiTrack answers (or if it cannot be reached). */
    public const DEFAULT_SITE = [
        'name' => null,
        'short_name' => null,
        'motto' => null,
        'colors' => ['primary' => '#26447b', 'accent' => '#5c9fd2'],
        'logos' => ['logo' => null, 'logo_white' => null, 'emblem' => null, 'favicon' => null, 'custom' => false],
        'site' => [
            'title' => null, 'description' => null, 'welcome_title' => null, 'welcome_text' => null, 'notice' => null,
            'registration_enabled' => true, 'comments_enabled' => true,
        ],
        'contact' => ['email' => null, 'phone' => null, 'alt_phone' => null, 'address' => null, 'postal_address' => null, 'office_hours' => null, 'map_url' => null],
        'social' => [],
        'houses' => [],
    ];

    /** @var array<string, mixed>|null */
    private ?array $site = null;

    public const DEFAULT_LEGISLATURE = [
        'name' => 'Parliament of Kenya',
        'kind' => 'parliament',
        'body' => 'Parliament',
        'all_houses_label' => 'Both Houses',
        'gazette' => 'Kenya Gazette',
        'statuses' => [
            'before_parliament' => 'Before Parliament',
            'passed' => 'Passed by Parliament',
            'became_law' => 'Became law',
            'did_not_proceed' => 'Did not proceed',
        ],
        'categories' => [],
        'houses' => [],
    ];

    /**
     * The legislature LegiTrack serves (Parliament, or one county assembly),
     * so every page is worded for it. Kept for ten minutes once known.
     *
     * @return array<string, mixed>
     */
    public function getLegislature(): array
    {
        if ($this->legislature !== null) {
            return $this->legislature;
        }

        $cached = Cache::get('legitrack.legislature');
        if (is_array($cached)) {
            return $this->legislature = $cached;
        }

        $legislature = $this->unwrap($this->apiRepository->getLegislature(), 'data.data');
        if (empty($legislature['name'])) {
            return $this->legislature = self::DEFAULT_LEGISLATURE; // asked once per page; cached only once LegiTrack answers
        }

        $legislature = array_replace(self::DEFAULT_LEGISLATURE, $legislature);
        Cache::put('legitrack.legislature', $legislature, now()->addMinutes(10));

        return $this->legislature = $legislature;
    }

    /**
     * Branding and content from LegiTrack's System Settings: logos, colours, contact details,
     * social media, the homepage text, the notice banner and the registration and comment switches.
     * Cached for 5 minutes once LegiTrack answers; the defaults keep the site working until then.
     *
     * @return array<string, mixed>
     */
    public function getSiteSettings(): array
    {
        if ($this->site !== null) {
            return $this->site;
        }

        $cached = Cache::get('legitrack.site-settings');
        if (is_array($cached)) {
            return $this->site = $cached;
        }

        $site = $this->unwrap($this->apiRepository->getSiteSettings(), 'data');
        if (empty($site['name'])) {
            return $this->site = self::DEFAULT_SITE;
        }

        $site = array_replace_recursive(self::DEFAULT_SITE, $site);
        Cache::put('legitrack.site-settings', $site, now()->addMinutes(5));

        return $this->site = $site;
    }

    public function getHouseCategories(): array
    {
        return $this->unwrap($this->apiRepository->getHouseCategories(), 'data.data');
    }

    public function getCounties(): array
    {
        return $this->unwrap($this->apiRepository->getCounties(), 'data.data');
    }

    public function getSubCounties(int $countyId): array
    {
        return $this->unwrap($this->apiRepository->getSubCounties($countyId), 'data.data');
    }

    public function getWards(int $subCountyId): array
    {
        return $this->unwrap($this->apiRepository->getWards($subCountyId), 'data.data');
    }

    public function submitFeedback(array $data): array
    {
        return $this->apiRepository->submitFeedback($data);
    }

    public function getBillFeedbacks(int $billId, ?int $userId = null): array
    {
        return $this->apiRepository->getBillFeedbacks($billId, $userId);
    }

    public function getPublication(string $slug): array
    {
        return $this->apiRepository->getPublication($slug);
    }

    /**
     * Every published News & Updates item and Publication, newest first, without its file:
     * LegiTrack sends each file inline, so the list keeps only what the file is (photo or
     * PDF, format, size). Photos are served by PagesController::mediaImage. Kept for five
     * minutes when the call succeeds.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMediaItems(): array
    {
        $cached = Cache::get('media.items');
        if (is_array($cached)) {
            return $cached;
        }

        $response = $this->apiRepository->getPublications(['paginate' => 200, 'page' => 1]);
        if (! ($response['status'] ?? false)) {
            return [];
        }

        $items = collect($this->unwrap($response, 'data.data'))
            ->map(function (array $item) {
                $file = InlineFile::fromDataUri($item['media_file'] ?? null);
                unset($item['media_file']);

                return $item + [
                    'file_kind' => $file?->isPdf() ? 'pdf' : ($file?->isImage() ? 'image' : null),
                    'file_format' => $file?->format(),
                    'file_size' => $file?->size(),
                ];
            })
            ->sortByDesc(fn (array $item) => strtotime($item['created_at'] ?? '') ?: 0)
            ->values()
            ->all();

        Cache::put('media.items', $items, now()->addMinutes(5));

        return $items;
    }

    public function getPublications(array $params): array
    {
        return $this->apiRepository->getPublications($params);
    }

    public function getAboutStats(): array
    {
        return $this->unwrap($this->apiRepository->getAboutStats(), 'data.data');
    }

    public function saveContact(array $params): array
    {
        return $this->apiRepository->saveContact($params);
    }

    /**
     * Every published download. The list is short (Standing Orders, guides), so the
     * portal takes it in one call and searches, sorts and pages it itself.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getDownloads(): array
    {
        return $this->unwrap($this->apiRepository->getDownloads(['paginate' => 200, 'page' => 1]), 'data.data');
    }

    public function getDownload(string $slug): array
    {
        return $this->apiRepository->getDownload($slug);
    }

    /**
     * Read a nested payload from an API envelope, or an empty array when the call
     * failed, so pages render empty sections instead of erroring while LegiTrack is down.
     */
    private function unwrap(array $response, string $path): array
    {
        $value = data_get($response, $path);

        return is_array($value) ? $value : [];
    }
}
