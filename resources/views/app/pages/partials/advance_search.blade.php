{{-- Home page search: goes to the Bills page with the same filters it uses. --}}
@php
    $searchOptions = app(\App\Services\APIService::class)->getFilterOptions();
    $kindLabels = ['ordinary' => __('Ordinary Bills'), 'money' => __('Money Bills'), 'county' => __('Bills concerning counties'), 'constitutional' => __('Constitutional amendments')];
    if (! empty($legislature['categories'])) {
        $kindLabels = array_intersect_key($kindLabels, $legislature['categories']);
    }
@endphp
<div class="advance-search">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-md-12 align-content-center">
                <form method="get" action="{{ route('search') }}" role="search">
                    <div class="form-row">
                        <div class="form-group col-xl-4 col-lg-6 col-md-12">
                            <label for="home-q" class="sr-only">{{ __('Search Bills') }}</label>
                            <input type="search" name="q" class="form-control my-2 my-lg-1" id="home-q"
                                placeholder="{{ __('Title or Bill number') }}" autocomplete="off">
                        </div>
                        @if (count($house_categories) > 1)
                            <div class="form-group col-xl-2 col-lg-3 col-md-6">
                                <label for="home-house" class="sr-only">{{ __('House') }}</label>
                                <select name="house" id="home-house" class="w-100 form-control mt-lg-1 mt-md-2">
                                    <option value="">{{ __($legislature['all_houses_label'] ?? 'All Houses') }}</option>
                                    @foreach ($house_categories as $house_category)
                                        <option value="{{ data_get($house_category, 'id') }}">{{ data_get($house_category, 'attributes.name', data_get($house_category, 'name')) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="form-group col-xl-2 col-lg-3 col-md-6">
                            <label for="home-year" class="sr-only">{{ __('Year') }}</label>
                            <select name="year" id="home-year" class="w-100 form-control mt-lg-1 mt-md-2">
                                <option value="">{{ __('All years') }}</option>
                                @foreach ($searchOptions['years'] as $option)
                                    <option value="{{ $option['year'] }}">{{ $option['year'] }} ({{ $option['total'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-xl-2 col-lg-3 col-md-6">
                            <label for="home-category" class="sr-only">{{ __('Kind of Bill') }}</label>
                            <select name="category" id="home-category" class="w-100 form-control mt-lg-1 mt-md-2">
                                <option value="">{{ __('All kinds of Bills') }}</option>
                                @foreach ($kindLabels as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if (count($searchOptions['sponsors']))
                            <div class="form-group col-xl-2 col-lg-3 col-md-6">
                                <label for="home-sponsor" class="sr-only">{{ __('Sponsor') }}</label>
                                <select name="sponsor" id="home-sponsor" class="w-100 form-control mt-lg-1 mt-md-2">
                                    <option value="">{{ __('Any sponsor') }}</option>
                                    @foreach ($searchOptions['sponsors'] as $option)
                                        <option value="{{ $option['id'] }}">{{ $option['name'] }} ({{ $option['total'] }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="form-group col-xl-4 col-lg-6 col-md-12 align-self-center">
                            <button type="submit" class="btn btn-success active w-100">{{ __('Search Bills') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
