{{-- The Clerk's office contact details from LegiTrack's System Settings. --}}
@php($contact = $site['contact'] ?? [])
@if (array_filter($contact))
    <ul class="lt-contact-details">
        @if (!empty($contact['address']))
            <li><i class="fa fa-map-marker" aria-hidden="true"></i><div><strong>Office</strong>{!! nl2br(e($contact['address'])) !!}
                @if (!empty($contact['map_url']))<br><a href="{{ $contact['map_url'] }}" target="_blank" rel="noopener">View on a map</a>@endif</div></li>
        @endif
        @if (!empty($contact['postal_address']))
            <li><i class="fa fa-envelope-o" aria-hidden="true"></i><div><strong>Postal address</strong>{{ $contact['postal_address'] }}</div></li>
        @endif
        @if (!empty($contact['phone']) || !empty($contact['alt_phone']))
            <li><i class="fa fa-phone" aria-hidden="true"></i><div><strong>Phone</strong>
                @foreach (array_filter([$contact['phone'] ?? null, $contact['alt_phone'] ?? null]) as $phone)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a>@if (!$loop->last), @endif
                @endforeach
            </div></li>
        @endif
        @if (!empty($contact['email']))
            <li><i class="fa fa-at" aria-hidden="true"></i><div><strong>Email</strong><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></div></li>
        @endif
        @if (!empty($contact['office_hours']))
            <li><i class="fa fa-clock-o" aria-hidden="true"></i><div><strong>Office hours</strong>{{ $contact['office_hours'] }}</div></li>
        @endif
    </ul>
@endif
