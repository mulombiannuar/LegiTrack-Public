<?php

declare(strict_types=1);

namespace App\Interfaces;

interface APIRepositoryInterface
{
    public function isApiReachable(): bool;

    public function getParliamentaryHouseTerms(int $houseCategoryId): array;

    public function getParliamentaryTermSessions(int $parliamentaryTermId): array;

    public function getBillTypes(): array;

    public function getHouseCategories(): array;

    /** The legislature LegiTrack serves: name, Houses, Gazette and wording. */
    public function getLegislature(): array;

    public function getSiteSettings(): array;

    public function getBillStages(): array;

    public function getBillSponsors(): array;

    public function getBillSponsorshipTypes(): array;

    public function getBills(array $params): array;

    public function getBill(string $slug): array;

    /**
     * Published Bills for the public list (filters: q, house, status, category, open, sort, page).
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPublicBills(array $filters): array;

    public function getPublicBill(string $slug): array;

    public function getBillFollowing(string $slug): array;

    public function followBill(string $slug): array;

    public function unfollowBill(string $slug): array;

    public function unfollowByToken(string $token): array;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function exportPublicBillsCsv(array $filters): ?string;

    public function getUserPositions(int $userId): array;

    public function getBillCompletedStages(int $bill_id): array;

    public function getUserById(int $userId): array;

    public function getBillVersions(string $billSlug): array;

    public function getBillVersion(string $billSlug, string $versionNumber): array;

    public function getCounties(): array;

    public function getSubCounties(int $countyId): array;

    public function getWards(int $subCountyId): array;

    public function submitFeedback(array $data): array;

    public function getBillFeedbacks(int $billId, ?int $userId = null): array;

    public function getPublication(string $slug): array;

    public function getPublications(array $params): array;

    public function getAboutStats(): array;

    public function saveContact(array $params): array;

    public function getDownload(string $slug): array;
}
