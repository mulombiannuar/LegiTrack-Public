{{-- Sponsor, committee, dates and "Bills I follow". Goes inside a filter form; needs $filters. --}}
@php
    $filterOptions = app(\App\Services\APIService::class)->getFilterOptions();
    $moreOpen = collect(['sponsor', 'committee', 'from', 'to', 'following'])->contains(fn ($key) => ! empty($filters[$key]));
@endphp
<details class="lt-more-filters" @if ($moreOpen) open @endif>
    <summary><i class="fa fa-sliders" aria-hidden="true"></i> {{ __('More filters') }}</summary>
    <div class="lt-more-filters-grid">
        @if (count($filterOptions['sponsors']))
            <label>{{ __('Sponsor') }}
                <select name="sponsor">
                    <option value="">{{ __('Any sponsor') }}</option>
                    @foreach ($filterOptions['sponsors'] as $option)
                        <option value="{{ $option['id'] }}" @selected((int) ($filters['sponsor'] ?? 0) === (int) $option['id'])>{{ $option['name'] }} ({{ $option['total'] }})</option>
                    @endforeach
                </select>
            </label>
        @endif
        @if (count($filterOptions['committees']))
            <label>{{ __('Committee') }}
                <select name="committee">
                    <option value="">{{ __('Any committee') }}</option>
                    @foreach ($filterOptions['committees'] as $option)
                        <option value="{{ $option['id'] }}" @selected((int) ($filters['committee'] ?? 0) === (int) $option['id'])>{{ $option['name'] }} ({{ $option['total'] }})</option>
                    @endforeach
                </select>
            </label>
        @endif
        <label>{{ __('Published from') }}
            <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" max="{{ now()->addYear()->toDateString() }}">
        </label>
        <label>{{ __('Published up to') }}
            <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" max="{{ now()->addYear()->toDateString() }}">
        </label>
        @auth
            <label class="lt-check">
                <input type="checkbox" name="following" value="1" @checked(! empty($filters['following']))> {{ __('Only Bills I follow') }}
            </label>
        @endauth
        <button type="submit" class="btn btn-sm btn-main">{{ __('Apply filters') }}</button>
    </div>
</details>
