@extends('layouts.main')

@section('content')
    @php
        $versionDate = fn (array $v) => \Illuminate\Support\Carbon::parse($v['date'])->translatedFormat('j M Y');
        $changes = $stats['added'] + $stats['removed'] + $stats['changed'];
    @endphp

    <section class="bills-hero">
        <div class="container">
            <p class="lt-hero-kicker"><a href="{{ route('get-bill-details', $bill['slug']) }}">&laquo; {{ ucwords($bill['title']) }}</a></p>
            <h1>{{ __('What changed') }}</h1>
            <p>{{ __('Version :from (:from_date) compared with version :to (:to_date).', ['from' => $from['number'], 'from_date' => $versionDate($from), 'to' => $to['number'], 'to_date' => $versionDate($to)]) }}</p>
        </div>
    </section>

    <section class="section-sm bills-list-section">
        <div class="container">
            <form method="GET" action="{{ route('bill-compare', $bill['slug']) }}" class="bills-filters">
                <label for="from">{{ __('Compare version') }}</label>
                <select name="from" id="from">
                    @foreach ($versions as $v)
                        <option value="{{ $v['number'] }}" @selected($v['number'] === $from['number'])>{{ $v['number'] }} · {{ $versionDate($v) }}</option>
                    @endforeach
                </select>
                <label for="to">{{ __('with version') }}</label>
                <select name="to" id="to">
                    @foreach ($versions as $v)
                        <option value="{{ $v['number'] }}" @selected($v['number'] === $to['number'])>{{ $v['number'] }} · {{ $versionDate($v) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-main">{{ __('Compare') }}</button>
                <span class="flex-grow"></span>
                <label class="lt-check"><input type="checkbox" id="only-changes" @checked($changes > 0)> {{ __('Show only what changed') }}</label>
            </form>

            <div class="lt-diff-summary">
                @if ($changes === 0)
                    <strong>{{ __('The text of these two versions is the same.') }}</strong>
                @else
                    <span><strong>{{ $stats['changed'] }}</strong> {{ __('paragraphs changed') }}</span>
                    <span><strong>{{ $stats['added'] }}</strong> {{ __('added') }}</span>
                    <span><strong>{{ $stats['removed'] }}</strong> {{ __('removed') }}</span>
                    <span class="lt-diff-words"><ins>+{{ $stats['words_added'] }}</ins> <del>−{{ $stats['words_removed'] }}</del> {{ __('words') }}</span>
                @endif
            </div>

            <div class="lt-diff {{ $changes > 0 ? 'only-changes' : '' }}" id="diff">
                <div class="lt-diff-head" aria-hidden="true">
                    <div>{{ __('Version :number', ['number' => $from['number']]) }}</div>
                    <div>{{ __('Version :number', ['number' => $to['number']]) }}</div>
                </div>
                @foreach ($rows as $row)
                    <div class="lt-diff-row is-{{ $row['type'] }}">
                        <div class="lt-diff-old"><span class="sr-only">{{ __('Version :number', ['number' => $from['number']]) }}: </span>{!! $row['old'] !!}</div>
                        <div class="lt-diff-new"><span class="sr-only">{{ __('Version :number', ['number' => $to['number']]) }}: </span>{!! $row['new'] !!}</div>
                    </div>
                @endforeach
            </div>
            <p class="text-muted small mt-3">{{ __('Added words are underlined in green; removed words are struck through in red.') }}</p>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('only-changes').addEventListener('change', function () {
            document.getElementById('diff').classList.toggle('only-changes', this.checked);
        });
    </script>
@endpush
