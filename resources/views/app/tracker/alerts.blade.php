@extends('layouts.main')

@section('content')
    <section class="bills-hero">
        <div class="container">
            <h1>{{ __('My alerts') }}</h1>
            <p>{{ __('We email you each morning when a newly published Bill matches one of your saved searches.') }}</p>
        </div>
    </section>

    <section class="section-sm bills-list-section">
        <div class="container">
            @forelse ($searches as $search)
                <div class="lt-alert-row">
                    <div>
                        <i class="fa fa-bell" aria-hidden="true"></i>
                        <strong>{{ $search['name'] }}</strong>
                        <small>{{ __('Saved on :date', ['date' => \Illuminate\Support\Carbon::parse($search['created_at'])->translatedFormat('j F Y')]) }}</small>
                    </div>
                    <a href="{{ route('search', (array) $search['filters']) }}">{{ __('See the Bills') }}</a>
                    <form method="POST" action="{{ route('alerts.delete', $search['id']) }}" onsubmit="return confirm(@js(__('Stop emails for this search?')))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="lt-link-button lt-link-button--danger"><i class="fa fa-trash-o" aria-hidden="true"></i> {{ __('Delete') }}</button>
                    </form>
                </div>
            @empty
                <div class="bills-empty">
                    <i class="fa fa-bell-o" aria-hidden="true"></i>
                    <h2>{{ __('You have no alerts yet') }}</h2>
                    <p>{{ __('Search or filter the Bills, then choose “Email me when new Bills match this search”.') }}</p>
                    <a href="{{ route('search') }}" class="btn btn-main">{{ __('Find Bills') }}</a>
                </div>
            @endforelse
        </div>
    </section>
@endsection
