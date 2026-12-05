@extends('layouts.main')

@section('content')
    @php
        $page = (int) ($meta['page'] ?? 1);
        $date = fn (?string $d) => $d ? \Illuminate\Support\Carbon::parse($d)->translatedFormat('j M Y') : null;
        $years = collect($meta['years'] ?? [])->pluck('total', 'year')->sortKeysDesc();
    @endphp

    <section class="bills-hero">
        <div class="container">
            <h1>{{ __('Bill tracker') }}</h1>
            <p>{{ __('Every Bill and the date it reached each stage, from publication to becoming law.') }}</p>
        </div>
    </section>

    <section class="section-sm bills-list-section">
        <div class="container">
            <form method="GET" action="{{ route('tracker') }}" class="bills-filters">
                <label class="sr-only" for="q">{{ __('Search Bills') }}</label>
                <input type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="lt-filter-search" placeholder="{{ __('Title or Bill number') }}">
                @if ($years->isNotEmpty())
                    <label class="sr-only" for="year">{{ __('Year') }}</label>
                    <select name="year" id="year" onchange="this.form.submit()">
                        <option value="">{{ __('All years') }}</option>
                        @foreach ($years as $year => $count)
                            <option value="{{ $year }}" @selected((int) ($filters['year'] ?? 0) === (int) $year)>{{ $year }} ({{ $count }})</option>
                        @endforeach
                    </select>
                @endif
                <label class="sr-only" for="status">{{ __('Status') }}</label>
                <select name="status" id="status" onchange="this.form.submit()">
                    <option value="">{{ __('Any status') }}</option>
                    @foreach ($legislature['statuses'] as $key => $label)
                        <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ __($label) }}</option>
                    @endforeach
                </select>
                <label class="sr-only" for="sort">{{ __('Sort') }}</label>
                <select name="sort" id="sort" onchange="this.form.submit()">
                    <option value="recent" @selected(($filters['sort'] ?? 'recent') === 'recent')>{{ __('Recently updated') }}</option>
                    <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>{{ __('Oldest first') }}</option>
                    <option value="title" @selected(($filters['sort'] ?? '') === 'title')>{{ __('Title A-Z') }}</option>
                </select>
                <button type="submit" class="btn btn-sm btn-main">{{ __('Search') }}</button>
                <span class="flex-grow"></span>
                @if ($filters)<a href="{{ route('tracker') }}" class="clear-link">{{ __('Clear filters') }}</a>@endif
                <a href="{{ route('tracker.export', $filters) }}" class="download-link"><i class="fa fa-download"></i> {{ __('Download data (CSV)') }}</a>
                @include('app.tracker.partials.more_filters')
            </form>
            @include('app.tracker.partials.save_search', ['otherView' => ['url' => route('search', $filters), 'icon' => 'fa-th-list', 'label' => __('See these Bills as a list')]])

            <p class="bills-count" aria-live="polite">{{ trans_choice(':count Bill|:count Bills', $meta['total'] ?? 0, ['count' => number_format($meta['total'] ?? 0)]) }}</p>

            @if (count($bills))
                <div class="lt-tracker-wrap" tabindex="0" role="region" aria-label="{{ __('Bill tracker') }}">
                    <table class="lt-tracker">
                        <thead>
                            <tr>
                                <th scope="col" class="lt-tracker-bill">{{ __('Bill') }}</th>
                                @foreach ($columns as $column)
                                    <th scope="col">{{ __($column['label']) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bills as $bill)
                                <tr>
                                    <th scope="row" class="lt-tracker-bill">
                                        <a href="{{ route('get-bill-details', $bill['slug']) }}">{{ ucwords($bill['title']) }}</a>
                                        <small>{{ $bill['number'] }}</small>
                                        <span class="status-badge status-{{ $bill['status'] }}">{{ __($bill['status_label']) }}</span>
                                    </th>
                                    @foreach ($columns as $column)
                                        @php $reached = $date($bill['dates'][$column['key']] ?? null); @endphp
                                        <td class="{{ $reached ? 'is-done' : '' }}">{!! $reached ? e($reached) : '<span aria-label="'.e(__('Not yet')).'">—</span>' !!}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="bills-empty">
                    <i class="fa fa-table" aria-hidden="true"></i>
                    <h2>{{ __('No Bills match these filters') }}</h2>
                    <a href="{{ route('tracker') }}" class="btn btn-main">{{ __('Show all Bills') }}</a>
                </div>
            @endif

            @if (($meta['last_page'] ?? 1) > 1)
                <nav class="bills-pagination" aria-label="{{ __('Pages of Bills') }}">
                    @if ($page > 1)<a href="{{ route('tracker', $filters + ['page' => $page - 1]) }}" rel="prev">&laquo; {{ __('Previous') }}</a>@endif
                    <span>{{ __('Page :page of :last', ['page' => $page, 'last' => $meta['last_page']]) }}</span>
                    @if ($page < $meta['last_page'])<a href="{{ route('tracker', $filters + ['page' => $page + 1]) }}" rel="next">{{ __('Next') }} &raquo;</a>@endif
                </nav>
            @endif
        </div>
    </section>
@endsection
