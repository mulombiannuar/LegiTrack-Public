@extends('layouts.main')

@php
    // Back to where the reader came from when that is the downloads list (keeps their search and page).
    $previous = url()->previous();
    $backUrl = str_starts_with($previous, route('downloads')) && $previous !== url()->current() ? $previous : route('downloads');
@endphp

@section('content')
    @if ($download)
        @php
            // The description is entered as rich text; show it as plain paragraphs.
            $paragraphs = collect(preg_split('/\n\s*\n/', strip_tags(preg_replace('#<br\s*/?>|</p>|</li>|</h\d>#i', "\n\n", $download['description'] ?? ''))))
                ->map(fn ($text) => trim(html_entity_decode(preg_replace('/[ \t]+/', ' ', $text))))
                ->filter()
                ->values();
            $updated = format_date($download['updated_at'], 'j F Y');
        @endphp

        <section class="dl-hero dl-hero--detail">
            <div class="container">
                <nav class="dl-crumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                    <a href="{{ $backUrl }}">Downloads</a>
                </nav>
                <p class="dl-eyebrow">{{ $file['format'] ?? 'Document' }} &middot; Updated {{ $updated }}</p>
                <h1 class="dl-hero__title dl-hero__title--detail">{{ $download['name'] }}</h1>
            </div>
        </section>

        <section class="dl-main dl-main--detail">
            <div class="container">
                <dl class="dl-facts">
                    <div class="dl-fact">
                        <dt>Format</dt>
                        <dd>@if ($file)<i class="fa fa-file-pdf-o" aria-hidden="true"></i> {{ $file['format'] }}@else — @endif</dd>
                    </div>
                    <div class="dl-fact">
                        <dt>File size</dt>
                        <dd>{{ $file['size'] ?? '—' }}</dd>
                    </div>
                    <div class="dl-fact">
                        <dt>Pages</dt>
                        <dd data-doc-pages>{{ $file && $file['extension'] === 'pdf' ? 'Counting…' : '—' }}</dd>
                    </div>
                    <div class="dl-fact">
                        <dt>Last updated</dt>
                        <dd>{{ $updated }}</dd>
                    </div>
                </dl>

                <div class="row">
                    <div class="col-lg-8">
                        @if ($paragraphs->isNotEmpty())
                            <div class="dl-panel dl-about">
                                <h2 class="dl-panel__title">About this document</h2>
                                <div class="dl-about__text" id="dl-about-text" data-fold>
                                    @foreach ($paragraphs as $paragraph)
                                        <p>{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                                <button type="button" class="dl-readmore" data-fold-toggle="dl-about-text" hidden>Read more <i class="fa fa-angle-down" aria-hidden="true"></i></button>
                            </div>
                        @endif

                        <div class="dl-viewer" id="read">
                            <div class="dl-viewer__bar">
                                <span class="dl-viewer__name">
                                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                    {{ $file['file_name'] ?? Str::slug($download['name']) }}
                                </span>
                                @if ($file)
                                    <span class="dl-viewer__actions">
                                        <button type="button" class="dl-btn dl-btn--ghost" data-doc-open>
                                            <i class="fa fa-external-link" aria-hidden="true"></i> Open in new tab
                                        </button>
                                        <button type="button" class="dl-btn" data-doc-download>
                                            <i class="fa fa-download" aria-hidden="true"></i> Download
                                        </button>
                                    </span>
                                @endif
                            </div>
                            <div class="dl-viewer__stage">
                                @if ($file && $file['extension'] === 'pdf')
                                    <div id="flipbookContainer"></div>
                                @elseif ($file && in_array($file['extension'], ['jpg', 'png', 'gif'], true))
                                    <img class="dl-viewer__image" src="data:{{ $file['mime'] }};base64,{{ $file['base64'] }}" alt="{{ $download['name'] }}">
                                @else
                                    <div class="dl-unavailable">
                                        <i class="fa fa-file-o" aria-hidden="true"></i>
                                        <h2>{{ $file ? 'This file cannot be previewed' : 'The file is not available right now' }}</h2>
                                        <p>{{ $file ? 'Download it to open it on your device.' : 'We could not load this document. Please try again later, or contact us if you need it urgently.' }}</p>
                                        @unless ($file)
                                            <a href="{{ route('contact-us') }}" class="dl-btn dl-btn--ghost">Contact us</a>
                                        @endunless
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <aside class="col-lg-4">
                        <div class="dl-panel dl-side">
                            <span class="dl-file-badge dl-file-badge--lg" aria-hidden="true"><i class="fa fa-file-pdf-o"></i></span>
                            <h2 class="dl-panel__title">Get a copy</h2>
                            @if ($file)
                                <p class="dl-side__meta">{{ $file['format'] }} &middot; {{ $file['size'] }}</p>
                                <button type="button" class="dl-btn dl-btn--block" data-doc-download>
                                    <i class="fa fa-download" aria-hidden="true"></i> Download {{ $file['format'] }}
                                </button>
                                <a href="#read" class="dl-btn dl-btn--ghost dl-btn--block">
                                    <i class="fa fa-book" aria-hidden="true"></i> Read online
                                </a>
                            @else
                                <p class="dl-side__meta">The file is not available right now.</p>
                            @endif
                            <button type="button" class="dl-share" data-copy-link="{{ url()->current() }}">
                                <i class="fa fa-link" aria-hidden="true"></i> <span>Copy link to this page</span>
                            </button>
                        </div>

                        @if ($others->isNotEmpty())
                            <div class="dl-panel dl-others">
                                <h2 class="dl-panel__title">Other downloads</h2>
                                <ul>
                                    @foreach ($others as $other)
                                        <li>
                                            <a href="{{ route('get-download', $other['slug']) }}">
                                                <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                                <span>{{ $other['name'] }}<small>Updated {{ format_date($other['updated_at'], 'j M Y') }}</small></span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('downloads') }}" class="dl-others__all">All downloads <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        @endif
                    </aside>
                </div>
            </div>
        </section>
    @else
        <section class="dl-main">
            <div class="container">
                <div class="dl-empty">
                    <i class="fa fa-file-text-o" aria-hidden="true"></i>
                    <h1>This document is not available</h1>
                    <p>We could not find this download. It may have been moved, renamed or withdrawn.</p>
                    <a href="{{ route('downloads') }}" class="dl-btn">Browse all downloads</a>
                </div>
            </div>
        </section>
    @endif
@endsection

@if ($download && $file && $file['extension'] === 'pdf')
    @push('styles')
        <link href="{{ asset('lib/css/min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('lib/css/themify-icons.min.css') }}" rel="stylesheet" type="text/css" />
    @endpush
@endif

@if ($download)
    @push('scripts')
        @if ($file)
            @php
                $docFile = array_intersect_key($file, array_flip(['base64', 'mime', 'file_name', 'extension']));
            @endphp
            <script type="application/json" id="doc-file">{!! json_encode($docFile, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) !!}</script>
        @endif
        @if ($file && $file['extension'] === 'pdf')
            <script src="{{ asset('lib/js/dflip.min.js') }}" type="text/javascript"></script>
        @endif
        <script src="{{ versioned_asset('js/document-page.js') }}"></script>
    @endpush
@endif
