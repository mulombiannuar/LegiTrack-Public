@extends('layouts.main')

@section('content')
    <section class="section-sm">
        <div class="container">
            <div class="bills-empty">
                <i class="fa fa-search" aria-hidden="true"></i>
                <h1 class="h2">{{ __('Not found') }}</h1>
                <p>{{ $message }}</p>
                <a href="{{ route('search') }}" class="btn btn-main">{{ __('Find Bills') }}</a>
            </div>
        </div>
    </section>
@endsection
