@extends('layouts.main')

@section('content')
    @php
        $page = (int) ($meta['page'] ?? 1);
        $represents = collect([$member['constituency_name'] ?? null, $member['county_name'] ?? null])->filter()->map(fn ($p) => ucwords(strtolower($p)))->implode(', ');
    @endphp
    <section class="bills-hero">
        <div class="container lt-member-head">
            @if (! empty($member['profile_image']))
                <img src="{{ $member['profile_image'] }}" alt="" class="lt-member-photo" width="96" height="96">
            @endif
            <div>
                <h1>{{ $member['full_name'] }}</h1>
                <p>
                    @if (! empty($member['party_name'])){{ $member['party_name'] }}@endif
                    @if ($represents) · {{ $represents }}@endif
                </p>
                @foreach ($member['positions'] ?? [] as $position)
                    <span class="lt-pill lt-pill--light">{{ $position['title'] }}@if (! empty($position['committee'])) · {{ $position['committee'] }}@endif</span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-sm bills-list-section">
        <div class="container">
            @include('app.tracker.partials.stat_tiles')
            @if (! empty($member['bio']))
                <div class="lt-panel"><h2 class="lt-panel-title">{{ __('About') }}</h2><p class="mb-0">{{ $member['bio'] }}</p></div>
            @endif
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="lt-section-title">{{ __('Bills sponsored') }}</h2>
                    @foreach ($bills as $bill)
                        @include('app.tracker.partials.bill_card')
                    @endforeach
                    @if (($meta['last_page'] ?? 1) > 1)
                        <nav class="bills-pagination" aria-label="{{ __('Pages of Bills') }}">
                            @if ($page > 1)<a href="{{ route('member', [$member['id'], 'page' => $page - 1]) }}" rel="prev">&laquo; {{ __('Previous') }}</a>@endif
                            <span>{{ __('Page :page of :last', ['page' => $page, 'last' => $meta['last_page']]) }}</span>
                            @if ($page < $meta['last_page'])<a href="{{ route('member', [$member['id'], 'page' => $page + 1]) }}" rel="next">{{ __('Next') }} &raquo;</a>@endif
                        </nav>
                    @endif
                </div>
                <div class="col-lg-4">
                    <div class="lt-panel">
                        @include('app.tracker.partials.bars', ['caption' => __('How far their Bills got'), 'rows' => collect($stats['by_status'])->map(fn ($s) => [__($s['label']), $s['total'], 'bar-'.$s['key']])->all()])
                    </div>
                    @include('app.tracker.partials.save_search', ['filters' => ['sponsor' => $member['id']]])
                </div>
            </div>
        </div>
    </section>
@endsection
