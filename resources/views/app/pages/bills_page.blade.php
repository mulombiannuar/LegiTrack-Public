@extends('layouts.main')

@section('content')
    @php
        $statusLabels = $legislature['statuses'];
        $categoryLabels = ['ordinary' => __('Ordinary Bills'), 'money' => __('Money Bills'), 'county' => __('Bills concerning counties'), 'constitutional' => __('Constitutional amendments')];
        // Only the kinds of Bill this legislature has (a county assembly has no constitutional amendments).
        if (! empty($legislature['categories'])) {
            $categoryLabels = array_intersect_key($categoryLabels, $legislature['categories']);
        }
        $counts = $meta['status_counts'] ?? [];
        $total = array_sum($counts);
        $active = $filters['status'] ?? (! empty($filters['open']) ? 'open' : 'all');
        $base = array_diff_key($filters, ['status' => 1, 'open' => 1]);
        $tabs = ['all' => [__('All Bills'), $total, $base], 'open' => [__('Open for comment'), $meta['open_for_comment'] ?? 0, $base + ['open' => 1]]];
        foreach ($statusLabels as $key => $label) {
            $tabs[$key] = [__($label), $counts[$key] ?? 0, $base + ['status' => $key]];
        }
        $hasFilters = count($filters) > 0;
        $page = (int) ($meta['page'] ?? 1);
    @endphp

    <section class="bills-hero">
        <div class="container">
            <h1>{{ __('Bills in the :name', ['name' => __($legislature['name'])]) }}</h1>
            <p>{{ __('Follow every Bill published in the :gazette: where it is, what it does, and when you can have your say.', ['gazette' => __($legislature['gazette'])]) }}</p>
            <form method="GET" action="{{ route('search') }}" class="bills-search" role="search">
                @foreach (array_diff_key($filters, ['q' => 1]) as $name => $value)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endforeach
                <label for="q" class="sr-only">{{ __('Search Bills') }}</label>
                <input type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Search by title, subject or Bill number, e.g. Health') }}" autocomplete="off">
                <button type="submit" class="btn btn-main"><i class="fa fa-search"></i> {{ __('Search') }}</button>
            </form>
        </div>
    </section>

    <section class="section-sm bills-list-section">
        <div class="container">
            <nav class="bills-tabs" aria-label="{{ __('Bills by status') }}">
                @foreach ($tabs as $key => [$label, $count, $query])
                    <a href="{{ route('search', $query) }}" class="{{ $active === $key ? 'active' : '' }} {{ $key === 'open' ? 'tab-open' : '' }}" @if ($active === $key) aria-current="page" @endif>
                        {{ $label }} <span class="count">{{ $count }}</span>
                    </a>
                @endforeach
            </nav>

            <form method="GET" action="{{ route('search') }}" class="bills-filters">
                @foreach (array_intersect_key($filters, ['q' => 1, 'status' => 1, 'open' => 1]) as $name => $value)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endforeach
                @if (count($house_categories) > 1)
                    <label class="sr-only" for="house">{{ __('House') }}</label>
                    <select name="house" id="house" onchange="this.form.submit()">
                        <option value="">{{ __($legislature['all_houses_label']) }}</option>
                        @foreach ($house_categories as $houseId => $houseName)
                            <option value="{{ $houseId }}" @selected((int) ($filters['house'] ?? 0) === $houseId)>{{ $houseName }}</option>
                        @endforeach
                    </select>
                @endif
                @php
                    // Years that have Bills, newest first; keep a chosen year even if no Bill matches it any more.
                    $years = collect($meta['years'] ?? [])->pluck('total', 'year');
                    if (! empty($filters['year']) && ! $years->has((int) $filters['year'])) {
                        $years->put((int) $filters['year'], 0);
                    }
                    $years = $years->sortKeysDesc();
                @endphp
                @if ($years->isNotEmpty())
                    <label class="sr-only" for="year">{{ __('Year') }}</label>
                    <select name="year" id="year" onchange="this.form.submit()">
                        <option value="">{{ __('All years') }}</option>
                        @foreach ($years as $year => $count)
                            <option value="{{ $year }}" @selected((int) ($filters['year'] ?? 0) === (int) $year)>{{ $year }} ({{ number_format($count) }})</option>
                        @endforeach
                    </select>
                @endif
                <label class="sr-only" for="category">{{ __('Kind of Bill') }}</label>
                <select name="category" id="category" onchange="this.form.submit()">
                    <option value="">{{ __('All kinds of Bills') }}</option>
                    @foreach ($categoryLabels as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <label class="sr-only" for="sort">{{ __('Sort') }}</label>
                <select name="sort" id="sort" onchange="this.form.submit()">
                    <option value="recent" @selected(($filters['sort'] ?? 'recent') === 'recent')>{{ __('Recently updated') }}</option>
                    <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>{{ __('Oldest first') }}</option>
                    <option value="title" @selected(($filters['sort'] ?? '') === 'title')>{{ __('Title A-Z') }}</option>
                </select>
                <noscript><button class="btn btn-sm btn-main">{{ __('Apply') }}</button></noscript>
                <span class="flex-grow"></span>
                @if ($hasFilters)<a href="{{ route('search') }}" class="clear-link">{{ __('Clear filters') }}</a>@endif
                <a href="{{ route('bills.export', $filters) }}" class="download-link"><i class="fa fa-download"></i> {{ __('Download data (CSV)') }}</a>
                @include('app.tracker.partials.more_filters')
            </form>
            @include('app.tracker.partials.save_search', ['otherView' => ['url' => route('tracker', $filters), 'icon' => 'fa-table', 'label' => __('See the dates of every stage in a table')]])

            <p class="bills-count" aria-live="polite">
                {{ trans_choice(':count Bill|:count Bills', $meta['total'] ?? 0, ['count' => number_format($meta['total'] ?? 0)]) }}@if (! empty($filters['q'])) {{ __('matching “:q”', ['q' => $filters['q']]) }}@endif {{ ! empty($filters['year']) ? __('published in :year', ['year' => $filters['year']]) : '' }}
            </p>

            @forelse ($bills as $bill)
                @include('app.tracker.partials.bill_card')
            @empty
                <div class="bills-empty">
                    <i class="fa fa-file-text-o" aria-hidden="true"></i>
                    @if ($hasFilters)
                        <h2>{{ __('No Bills match these filters') }}</h2>
                        <p>{{ __('Try different words or fewer filters.') }}</p>
                        <a href="{{ route('search') }}" class="btn btn-main">{{ __('Show all Bills') }}</a>
                    @else
                        <h2>{{ __('No Bills have been published yet') }}</h2>
                        <p>{{ __('Bills appear here as soon as they are published in the :gazette.', ['gazette' => __($legislature['gazette'])]) }}</p>
                    @endif
                </div>
            @endforelse

            @if (($meta['last_page'] ?? 1) > 1)
                <nav class="bills-pagination" aria-label="{{ __('Pages of Bills') }}">
                    @if ($page > 1)<a href="{{ route('search', $filters + ['page' => $page - 1]) }}" rel="prev">&laquo; {{ __('Previous') }}</a>@endif
                    <span>{{ __('Page :page of :last', ['page' => $page, 'last' => $meta['last_page']]) }}</span>
                    @if ($page < $meta['last_page'])<a href="{{ route('search', $filters + ['page' => $page + 1]) }}" rel="next">{{ __('Next') }} &raquo;</a>@endif
                </nav>
            @endif
        </div>
    </section>
@endsection
