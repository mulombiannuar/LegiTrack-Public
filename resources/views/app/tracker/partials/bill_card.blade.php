{{-- One Bill in a list. Needs $bill (a public Bill summary). --}}
@php
    $daysLeft = ! empty($bill['open_for_comment_until'])
        ? max(0, (int) now()->startOfDay()->diffInDays(\Illuminate\Support\Carbon::parse($bill['open_for_comment_until']), false)) : null;
@endphp
<article class="bill-card">
    <div class="bill-card-badges">
        <span class="status-badge status-{{ $bill['status'] }}">{{ __($bill['status_label']) }}</span>
        @if ($daysLeft !== null)
            <span class="status-badge status-open"><i class="fa fa-bullhorn"></i> {{ __('Open for comment') }} · {{ $daysLeft === 0 ? __('closes today') : trans_choice(':count day left|:count days left', $daysLeft) }}</span>
        @endif
    </div>
    <h2><a href="{{ route('get-bill-details', $bill['slug']) }}">{{ ucwords($bill['title']) }}</a></h2>
    <div class="bill-card-meta">
        {{ $bill['number'] }} · {{ $bill['house'] }}@if ($bill['category'] !== 'ordinary') · {{ $bill['category_label'] }}@endif
    </div>
    @if ($bill['excerpt'])<p class="bill-card-excerpt">{{ $bill['excerpt'] }}</p>@endif
    <dl class="bill-card-facts">
        <div><dt>{{ __('Stage') }}</dt><dd>{{ $bill['latest_outcome'] ?? $bill['stage'] ?? '—' }}</dd></div>
        @if ($bill['sponsor'])
            <div><dt>{{ __('Sponsor') }}</dt><dd>
                @if (! empty($bill['sponsor_id']))<a href="{{ route('member', $bill['sponsor_id']) }}">{{ $bill['sponsor'] }}</a>@else{{ $bill['sponsor'] }}@endif
            </dd></div>
        @endif
        @if (! empty($bill['published_on'] ?? $bill['gazette_published_at']))
            <div><dt>{{ __('Published') }}</dt><dd>{{ \Illuminate\Support\Carbon::parse($bill['published_on'] ?? $bill['gazette_published_at'])->translatedFormat('j M Y') }}</dd></div>
        @endif
        @if (! empty($bill['short_path']))
            <div><dt>{{ __('Short link') }}</dt><dd><a href="{{ url('bills/'.$bill['short_path']) }}" class="lt-short-link">{{ preg_replace('#^https?://#', '', url('bills/'.$bill['short_path'])) }}</a></dd></div>
        @endif
    </dl>
</article>
