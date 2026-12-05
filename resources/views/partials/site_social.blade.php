{{-- Social media links from LegiTrack's System Settings (nothing is shown until they are set). --}}
@php
    $icons = ['facebook' => ['fa-facebook', 'Facebook'], 'x' => ['fa-twitter', 'X (Twitter)'], 'youtube' => ['fa-youtube-play', 'YouTube'],
        'linkedin' => ['fa-linkedin', 'LinkedIn'], 'instagram' => ['fa-instagram', 'Instagram']];
    $links = array_intersect_key($site['social'] ?? [], $icons);
@endphp
@if ($links)
    <ul class="{{ $class ?? 'social-media-icons' }}" aria-label="Social media">
        @foreach ($links as $network => $url)
            <li><a class="fa {{ $icons[$network][0] }}" href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $icons[$network][1] }}"></a></li>
        @endforeach
    </ul>
@endif
