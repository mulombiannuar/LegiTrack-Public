<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\APIRepositoryInterface;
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
