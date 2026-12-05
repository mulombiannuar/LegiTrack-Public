@extends('layouts.main')

@section('content')
    <section class="section-sm">
        <div class="container">
            <div class="bills-empty">
                <i class="fa {{ $name ? 'fa-bell-slash-o' : 'fa-question-circle-o' }}" aria-hidden="true"></i>
                @if ($name)
                    <h1 class="h2">{{ __('You will not get these emails any more') }}</h1>
                    <p>{{ __('We have stopped the alerts for “:name”.', ['name' => $name]) }}</p>
                @else
                    <h1 class="h2">{{ __('This link has already been used') }}</h1>
                    <p>{{ __('The alert was stopped earlier, or the link is not complete.') }}</p>
                @endif
                <a href="{{ route('search') }}" class="btn btn-main">{{ __('Find Bills') }}</a>
            </div>
        </div>
    </section>
@endsection
