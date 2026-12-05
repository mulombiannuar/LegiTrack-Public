{{-- Headline figures. Needs $stats. --}}
@php
    $byStatus = collect($stats['by_status'] ?? [])->keyBy('key');
    $days = $stats['days_to_assent'] ?? [];
@endphp
<div class="lt-stat-tiles">
    <div class="lt-stat"><strong>{{ number_format($stats['total'] ?? 0) }}</strong><span>{{ __('Bills published') }}</span></div>
    <div class="lt-stat"><strong>{{ number_format($byStatus['before_parliament']['total'] ?? 0) }}</strong><span>{{ __($byStatus['before_parliament']['label'] ?? 'Before Parliament') }}</span></div>
    <div class="lt-stat lt-stat--good"><strong>{{ number_format($byStatus['became_law']['total'] ?? 0) }}</strong><span>{{ __('Became law') }} · {{ $stats['became_law_percent'] ?? 0 }}%</span></div>
    <div class="lt-stat"><strong>{{ isset($days['median']) ? trans_choice(':count day|:count days', $days['median']) : '—' }}</strong><span>{{ __('Typical time from publication to assent') }}</span></div>
</div>
