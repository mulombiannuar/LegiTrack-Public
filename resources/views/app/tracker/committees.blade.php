@extends('layouts.main')

@section('content')
    <section class="bills-hero">
        <div class="container">
            <h1>{{ __('Committees') }}</h1>
            <p>{{ __('Committees look closely at each Bill, invite comments from the public and report back to the House.') }}</p>
        </div>
    </section>

    <section class="section-sm bills-list-section">
        <div class="container">
            @if (count($committees))
                <div class="lt-card-grid">
                    @foreach ($committees as $committee)
                        <a class="lt-committee-card" href="{{ route('committee', $committee['id']) }}">
                            <h2>{{ $committee['name'] }}</h2>
                            @if ($committee['chairperson'])<p>{{ __('Chair') }}: {{ $committee['chairperson'] }}</p>@endif
                            <span class="lt-pill">{{ trans_choice(':count Bill|:count Bills', $committee['bills']) }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bills-empty">
                    <i class="fa fa-users" aria-hidden="true"></i>
                    <h2>{{ __('No committee has considered a published Bill yet') }}</h2>
                </div>
            @endif
        </div>
    </section>
@endsection
