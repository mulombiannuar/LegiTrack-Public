@extends('layouts.main')

@section('content')
    @php $page = (int) ($meta['page'] ?? 1); @endphp
    <section class="bills-hero">
        <div class="container">
            <p class="lt-hero-kicker"><a href="{{ route('committees') }}">&laquo; {{ __('Committees') }}</a></p>
            <h1>{{ $committee['name'] }}</h1>
            @if ($committee['description'])<p>{{ $committee['description'] }}</p>@endif
        </div>
    </section>

    <section class="section-sm bills-list-section">
        <div class="container">
            @include('app.tracker.partials.stat_tiles')
            <div class="row">
                <div class="col-lg-8">
                    @if (count($committee['open_calls']))
                        <div class="lt-panel lt-panel--open">
                            <h2 class="lt-panel-title"><i class="fa fa-bullhorn"></i> {{ __('Have your say') }}</h2>
                            <ul class="lt-plain-list">
                                @foreach ($committee['open_calls'] as $call)
                                    <li><a href="{{ route('get-bill-details', $call['slug']) }}">{{ ucwords($call['title']) }}</a>
                                        <small>{{ __('Comments close on :date', ['date' => \Illuminate\Support\Carbon::parse($call['closes_on'])->translatedFormat('j F Y')]) }}</small></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <h2 class="lt-section-title">{{ __('Bills referred to this committee') }}</h2>
                    @foreach ($bills as $bill)
                        @include('app.tracker.partials.bill_card')
                    @endforeach
                    @if (($meta['last_page'] ?? 1) > 1)
                        <nav class="bills-pagination" aria-label="{{ __('Pages of Bills') }}">
                            @if ($page > 1)<a href="{{ route('committee', [$committee['id'], 'page' => $page - 1]) }}" rel="prev">&laquo; {{ __('Previous') }}</a>@endif
                            <span>{{ __('Page :page of :last', ['page' => $page, 'last' => $meta['last_page']]) }}</span>
                            @if ($page < $meta['last_page'])<a href="{{ route('committee', [$committee['id'], 'page' => $page + 1]) }}" rel="next">{{ __('Next') }} &raquo;</a>@endif
                        </nav>
                    @endif
                </div>
                <div class="col-lg-4">
                    <div class="lt-panel">
                        <h2 class="lt-panel-title">{{ __('Members') }}</h2>
                        @if ($committee['chairperson'])<p><strong>{{ __('Chair') }}:</strong> {{ $committee['chairperson'] }}</p>@endif
                        @if (count($committee['members']))
                            <ul class="lt-plain-list">
                                @foreach ($committee['members'] as $member)
                                    <li>{{ $member['name'] }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted small">{{ __('The members have not been listed yet.') }}</p>
                        @endif
                    </div>
                    @include('app.tracker.partials.save_search', ['filters' => ['committee' => $committee['id']]])
                </div>
            </div>
        </div>
    </section>
@endsection
