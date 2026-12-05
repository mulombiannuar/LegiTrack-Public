{{-- "Email me about new Bills like these" and "View as a table". Needs $filters. --}}
@php $alertFilters = array_diff_key($filters, ['following' => 1, 'sort' => 1, 'page' => 1]); @endphp
<div class="lt-list-actions">
    @auth
        <form method="POST" action="{{ route('alerts.save') }}">
            @csrf
            @foreach ($alertFilters as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <button type="submit" class="lt-link-button"><i class="fa fa-bell-o" aria-hidden="true"></i>
                {{ $alertFilters ? __('Email me when new Bills match this search') : __('Email me when new Bills are published') }}</button>
        </form>
    @else
        <a href="{{ route('login', ['next' => request()->getRequestUri()]) }}"><i class="fa fa-bell-o" aria-hidden="true"></i> {{ __('Sign in to get email alerts for this search') }}</a>
    @endauth
    @isset($otherView)
        <a href="{{ $otherView['url'] }}"><i class="fa {{ $otherView['icon'] }}" aria-hidden="true"></i> {{ $otherView['label'] }}</a>
    @endisset
</div>
