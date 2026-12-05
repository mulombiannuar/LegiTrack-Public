<div class="content-block">
    <h1>{{ $site['site']['welcome_title'] ?? null ?: 'Track Bills, Simplified!' }}</h1>
    @if (!empty($site['site']['welcome_text']))
        <p>{{ $site['site']['welcome_text'] }}</p>
    @else
    <p>Empowering Kenyans to stay informed and engaged. Track the Bills before the {{ $legislature['name'] ?? 'Parliament of Kenya' }} with ease and
        transparency – follow the progress of proposed laws, understand key issues, and participate in
        the democratic process. Stay up-to-date and make your voice heard in shaping the future of {{ ($legislature['kind'] ?? 'parliament') === 'county_assembly' ? 'your county' : 'Kenya' }}
    </p>
    @endif
</div>
