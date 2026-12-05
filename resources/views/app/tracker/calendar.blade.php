@extends('layouts.main')

@section('content')
    @php
        $feed = route('calendar.feed');
        $webcal = preg_replace('#^https?://#', 'webcal://', $feed);
        $types = [
            'comment_opens' => ['fa-bullhorn', __('Comment opens')],
            'comment_closes' => ['fa-hourglass-end', __('Comment closes')],
            'deadline' => ['fa-gavel', __('Deadline')],
            'earliest_date' => ['fa-calendar-check-o', __('Earliest date')],
        ];
    @endphp

    <section class="bills-hero">
        <div class="container">
            <h1>{{ __('Calendar') }}</h1>
            <p>{{ __('When you can comment on Bills, and the dates the Constitution and Standing Orders set for them.') }}</p>
            <div class="lt-hero-actions">
                <a href="{{ $webcal }}" class="btn btn-light"><i class="fa fa-calendar-plus-o"></i> {{ __('Add to my calendar') }}</a>
                <a href="https://calendar.google.com/calendar/render?cid={{ urlencode($webcal) }}" class="btn btn-outline-light" target="_blank" rel="noopener">{{ __('Add to Google Calendar') }}</a>
            </div>
            <p class="lt-hero-small">{{ __('Or copy this link into any calendar app:') }} <code>{{ $feed }}</code></p>
        </div>
    </section>

    <section class="section-sm bills-list-section">
        <div class="container">
            @forelse ($upcoming as $month => $events)
                <h2 class="lt-month">{{ \Illuminate\Support\Carbon::parse($month.'-01')->translatedFormat('F Y') }}</h2>
                <ol class="lt-events">
                    @foreach ($events as $event)
                        @php [$icon, $kind] = $types[$event['type']] ?? ['fa-calendar', '']; $day = \Illuminate\Support\Carbon::parse($event['date']); @endphp
                        <li class="lt-event lt-event--{{ $event['type'] }}">
                            <time datetime="{{ $event['date'] }}" class="lt-event-date">
                                <span>{{ $day->translatedFormat('D') }}</span><strong>{{ $day->format('j') }}</strong><span>{{ $day->translatedFormat('M') }}</span>
                            </time>
                            <div>
                                <span class="lt-event-kind"><i class="fa {{ $icon }}" aria-hidden="true"></i> {{ $kind }}</span>
                                <h3>{{ __($event['title']) }}</h3>
                                <a href="{{ route('get-bill-details', $event['bill_slug']) }}">{{ ucwords($event['bill_title']) }}</a>
                                <small>{{ $event['bill_number'] }}</small>
                                @if ($event['detail'])<p>{{ $event['detail'] }}</p>@endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @empty
                <div class="bills-empty">
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                    <h2>{{ __('Nothing is coming up') }}</h2>
                    <p>{{ __('There are no open calls for comment or deadlines in the next four months.') }}</p>
                </div>
            @endforelse

            @if ($past->isNotEmpty())
                <details class="lt-past">
                    <summary>{{ __('Earlier this week') }} ({{ $past->count() }})</summary>
                    <ul>
                        @foreach ($past as $event)
                            <li>{{ \Illuminate\Support\Carbon::parse($event['date'])->translatedFormat('j M') }} · {{ __($event['title']) }} ·
                                <a href="{{ route('get-bill-details', $event['bill_slug']) }}">{{ ucwords($event['bill_title']) }}</a></li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </div>
    </section>
@endsection
