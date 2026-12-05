<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchBillsRequest;
use App\Services\APIService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * The tracker pages: the stage-dates table, short Bill links, comparing
 * versions, the calendar, statistics, committees, Members' Bills and saved
 * searches with email alerts.
 */
class TrackerController extends Controller
{
    public function __construct(private readonly APIService $apiService) {}

    public function stageDates(SearchBillsRequest $request): View
    {
        $filters = $request->filters();
        $result = $this->apiService->getStageDates($filters + ['page' => $request->integer('page', 1)]);

        return view('app.tracker.stage_dates', [
            'page_name' => 'pages',
            'title' => __('Bill tracker'),
            'filters' => $filters,
        ] + $result);
    }

    public function stageDatesCsv(SearchBillsRequest $request): Response
    {
        $csv = $this->apiService->exportStageDatesCsv($request->filters());
        abort_if($csv === null, 503, __('The data download is not available right now. Please try again shortly.'));

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="bill-tracker-'.now()->format('Y-m-d').'.csv"',
        ]);
    }

    /**
     * A short address for a Bill, e.g. /bills/2025/na-4, goes to the Bill's page.
     */
    public function billByNumber(int $year, string $code, int $number): Response
    {
        $slug = $this->apiService->findBillSlugByNumber($year, Str::lower($code), $number);

        return $slug
            ? redirect()->route('get-bill-details', $slug, 301)
            : $this->notFound(__('We could not find :code Bill No. :number of :year.', ['code' => Str::upper($code), 'number' => $number, 'year' => $year]));
    }

    public function compare(Request $request, string $slug): View|Response
    {
        $request->validate(['from' => 'nullable|string|max:10', 'to' => 'nullable|string|max:10']);
        $result = $this->apiService->compareBillVersions($slug, $request->only('from', 'to'));
        if (empty($result['bill'])) {
            return $this->notFound(__('This Bill has only one published version, so there is nothing to compare yet.'));
        }

        return view('app.tracker.compare', [
            'page_name' => 'pages',
            'title' => __('What changed').' · '.Str::title($result['bill']['title']),
        ] + $result);
    }

    public function calendar(): View
    {
        $events = collect($this->apiService->getCalendarEvents());

        return view('app.tracker.calendar', [
            'page_name' => 'pages',
            'title' => __('Calendar'),
            'past' => $events->filter(fn ($e) => $e['date'] < today()->toDateString())->sortByDesc('date')->values(),
            'upcoming' => $events->filter(fn ($e) => $e['date'] >= today()->toDateString())->groupBy(fn ($e) => substr($e['date'], 0, 7)),
        ]);
    }

    public function calendarFeed(): Response
    {
        $feed = $this->apiService->getCalendarFeed();
        abort_if($feed === null, 503, __('The calendar is not available right now. Please try again shortly.'));

        return response($feed, 200, ['Content-Type' => 'text/calendar; charset=utf-8', 'Content-Disposition' => 'inline; filename="bills.ics"']);
    }

    public function statistics(): View
    {
        return view('app.tracker.statistics', [
            'page_name' => 'pages',
            'title' => __('Statistics'),
            'stats' => $this->apiService->getStatistics(),
        ]);
    }

    public function committees(): View
    {
        return view('app.tracker.committees', [
            'page_name' => 'pages',
            'title' => __('Committees'),
            'committees' => $this->apiService->getCommittees(),
        ]);
    }

    public function committee(Request $request, int $id): View|Response
    {
        $committee = $this->apiService->getCommittee($id);
        if (empty($committee['id'])) {
            return $this->notFound(__('We could not find that committee.'));
        }

        return view('app.tracker.committee', [
            'page_name' => 'pages',
            'title' => $committee['name'],
            'committee' => $committee,
            'stats' => $this->apiService->getStatistics(['committee' => $id]),
        ] + $this->apiService->getPublicBills(['committee' => $id, 'page' => $request->integer('page', 1), 'per_page' => 10]));
    }

    public function member(Request $request, int $id): View|Response
    {
        $member = data_get($this->apiService->getUserById($id), 'data.data');
        $stats = $this->apiService->getStatistics(['sponsor' => $id]);
        if (! is_array($member) || empty($member['id']) || empty($stats['total'])) {
            return $this->notFound(__('We could not find Bills sponsored by this Member.'));
        }

        return view('app.tracker.member', [
            'page_name' => 'pages',
            'title' => $member['full_name'],
            'member' => $member,
            'stats' => $stats,
        ] + $this->apiService->getPublicBills(['sponsor' => $id, 'page' => $request->integer('page', 1), 'per_page' => 10]));
    }

    public function alerts(): View
    {
        return view('app.tracker.alerts', [
            'page_name' => 'pages',
            'title' => __('My alerts'),
            'searches' => $this->apiService->getSavedSearches(),
        ]);
    }

    public function saveAlert(SearchBillsRequest $request): RedirectResponse
    {
        $request->validate(['name' => 'nullable|string|max:120']);
        $result = $this->apiService->saveSearch(array_diff_key($request->filters(), ['following' => 1, 'sort' => 1]), $request->input('name'));

        return $result['saved']
            ? redirect()->route('alerts')->with('success', __('Saved. We will email you when a new Bill matches this search.'))
            : back()->with('error', $result['message'] ?: __('We could not save this search. Please try again.'));
    }

    public function deleteAlert(int $id): RedirectResponse
    {
        return $this->apiService->deleteSavedSearch($id)
            ? redirect()->route('alerts')->with('success', __('Alert deleted. You will not get these emails any more.'))
            : redirect()->route('alerts')->with('error', __('We could not delete that alert. Please try again.'));
    }

    /**
     * "Stop these emails" from an alert email.
     */
    public function stopAlert(string $token): View
    {
        return view('app.tracker.alert_stopped', [
            'page_name' => 'pages',
            'title' => __('Email alerts'),
            'name' => $this->apiService->stopSavedSearch($token),
        ]);
    }

    public function setLanguage(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, config('app.locales_available', ['en', 'sw']), true), 404);
        $request->session()->put('locale', $locale);

        $back = url()->previous();

        return redirect()->to(Str::startsWith($back, url('/')) ? $back : route('home'))
            ->withCookie(cookie()->forever('locale', $locale));
    }

    private function notFound(string $message): Response
    {
        return response()->view('app.tracker.not_found', ['page_name' => 'pages', 'title' => __('Not found'), 'message' => $message], 404);
    }
}
