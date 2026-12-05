{{-- Brand colours from LegiTrack's System Settings, over the theme's defaults. --}}
@php
    $primary = $site['colors']['primary'] ?? '#26447b';
    $accent = $site['colors']['accent'] ?? '#5c9fd2';
    $valid = fn ($c) => is_string($c) && preg_match('/^#[0-9a-f]{6}$/i', $c);
    $mix = function (string $color, string $with, float $amount): string {
        [$r1, $g1, $b1] = sscanf($color, '#%02x%02x%02x');
        [$r2, $g2, $b2] = sscanf($with, '#%02x%02x%02x');
        $m = fn ($a, $b) => (int) round($a + ($b - $a) * $amount);

        return sprintf('#%02x%02x%02x', $m($r1, $r2), $m($g1, $g2), $m($b1, $b2));
    };
@endphp
@if ($valid($primary) && $valid($accent) && (strtolower($primary) !== '#26447b' || strtolower($accent) !== '#5c9fd2'))
    <style>
        :root {
            --lt-navy: {{ $primary }};
            --lt-navy-700: {{ $mix($primary, '#000000', .22) }};
            --lt-navy-900: {{ $mix($primary, '#000000', .45) }};
            --lt-sky: {{ $accent }};
            --lt-sky-600: {{ $mix($accent, '#000000', .15) }};
            --lt-sky-100: {{ $mix($accent, '#ffffff', .85) }};
            --lt-sky-50: {{ $mix($accent, '#ffffff', .93) }};
        }
    </style>
@endif
