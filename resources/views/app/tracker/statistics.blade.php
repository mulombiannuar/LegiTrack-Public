@extends('layouts.main')

@section('content')
    @php $days = $stats['days_to_assent'] ?? []; @endphp
    <section class="bills-hero">
        <div class="container">
            <h1>{{ __('Statistics') }}</h1>
            <p>{{ __('How many Bills the :name has considered, how far they got and how long they took.', ['name' => __($legislature['name'])]) }}</p>
        </div>
    </section>

    <section class="section-sm bills-list-section">
        <div class="container">
            @if (empty($stats['total']))
                <div class="bills-empty">
                    <i class="fa fa-bar-chart" aria-hidden="true"></i>
                    <h2>{{ __('No Bills have been published yet') }}</h2>
                </div>
            @else
                @include('app.tracker.partials.stat_tiles')

                <div class="row">
                    <div class="col-lg-6">
                        <div class="lt-panel">
                            @include('app.tracker.partials.bars', ['caption' => __('Where the Bills are'), 'rows' => collect($stats['by_status'])->map(fn ($s) => [__($s['label']), $s['total'], 'bar-'.$s['key']])->all()])
                            <p class="small"><a href="{{ route('search') }}">{{ __('See all Bills') }} &raquo;</a></p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="lt-panel">
                            <table class="lt-bars lt-years">
                                <caption>{{ __('Bills published each year') }}</caption>
                                <thead class="sr-only"><tr><th>{{ __('Year') }}</th><th>{{ __('Bills') }}</th></tr></thead>
                                <tbody>
                                    @php $maxYear = max(1, collect($stats['by_year'])->max('total')); @endphp
                                    @foreach ($stats['by_year'] as $year)
                                        <tr>
                                            <th scope="row"><a href="{{ route('search', is_numeric($year['year']) ? ['year' => $year['year']] : []) }}">{{ $year['year'] }}</a></th>
                                            <td>
                                                <span class="lt-bar" style="width: {{ max(2, round($year['total'] * 100 / $maxYear)) }}%"></span>
                                                <span class="lt-bar-value">{{ $year['total'] }} · {{ trans_choice(':count became law|:count became law', $year['became_law']) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if (count($stats['pipeline']))
                        <div class="col-lg-6">
                            <div class="lt-panel">
                                @include('app.tracker.partials.bars', ['caption' => __('Stage reached by Bills still before the House'), 'rows' => collect($stats['pipeline'])->map(fn ($s) => [$s['stage'], $s['total']])->all()])
                            </div>
                        </div>
                    @endif
                    <div class="col-lg-6">
                        <div class="lt-panel">
                            @include('app.tracker.partials.bars', ['caption' => __('Kinds of Bill'), 'rows' => collect($stats['by_category'])->map(fn ($s) => [$s['label'], $s['total']])->all()])
                            @if (count($stats['by_house']) > 1)
                                @include('app.tracker.partials.bars', ['caption' => __('Where the Bills started'), 'rows' => collect($stats['by_house'])->map(fn ($s) => [$s['house'], $s['total']])->all()])
                            @endif
                        </div>
                    </div>
                    @if (! empty($days['count']))
                        <div class="col-lg-6">
                            <div class="lt-panel">
                                <h3 class="lt-panel-title">{{ __('Time from publication to assent') }}</h3>
                                <dl class="lt-facts">
                                    <div><dt>{{ __('Average') }}</dt><dd>{{ trans_choice(':count day|:count days', $days['average']) }}</dd></div>
                                    <div><dt>{{ __('Fastest') }}</dt><dd>{{ trans_choice(':count day|:count days', $days['fastest']) }}</dd></div>
                                    <div><dt>{{ __('Slowest') }}</dt><dd>{{ trans_choice(':count day|:count days', $days['slowest']) }}</dd></div>
                                </dl>
                                <p class="small text-muted">{{ trans_choice('Based on :count Bill that became law.|Based on :count Bills that became law.', $days['count']) }}</p>
                            </div>
                        </div>
                    @endif
                </div>
                <p class="small text-muted"><a href="{{ route('tracker') }}">{{ __('See the date each Bill reached each stage') }} &raquo;</a> ·
                    <a href="{{ route('committees') }}">{{ __('Committees') }}</a></p>
            @endif
        </div>
    </section>
@endsection
