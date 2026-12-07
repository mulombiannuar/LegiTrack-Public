@extends('layouts.main')

@php
    // Back to where the reader came from when that is the Media list (keeps their tab, search and page).
    $previous = url()->previous();
    $backUrl = str_starts_with($previous, route('media')) && $previous !== url()->current() ? $previous : route('media');
@endphp

@section('content')
    @if ($publication)
        @php
            $kind = $is_news ? 'News & Updates' : 'Publication';
            $date = format_date($publication['created_at'], 'j F Y');
            $pageUrl = url()->current();
            $shareText = rawurlencode($publication['title']);
            $share = [
                ['WhatsApp', 'fa-whatsapp', 'https://wa.me/?text=' . $shareText . '%20' . rawurlencode($pageUrl)],
                ['X', 'fa-twitter', 'https://twitter.com/intent/tweet?text=' . $shareText . '&url=' . rawurlencode($pageUrl)],
                ['Facebook', 'fa-facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($pageUrl)],
                ['LinkedIn', 'fa-linkedin', 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($pageUrl)],
            ];
            $hasImage = $is_news && $file && str_starts_with($file['mime'], 'image/');
            $hasPdf = !$is_news && $file && $file['extension'] === 'pdf';
            $words = str_word_count(strip_tags($content_html));
        @endphp

        <section class="dl-hero dl-hero--detail">
            <div class="container">
                <nav class="dl-crumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                    <a href="{{ $backUrl }}">Media</a>
                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                    <a href="{{ route('media', ['type' => $is_news ? 'news' : 'publications']) }}">{{ $kind }}</a>
                </nav>
                <p class="dl-eyebrow">
                    {{ $kind }} &middot; {{ $date }}@if ($is_news && $words > 0) &middot; {{ max(1, (int) ceil($words / 200)) }} min read @endif
                </p>
                <h1 class="dl-hero__title dl-hero__title--detail">{{ $publication['title'] }}</h1>
            </div>
        </section>

        <section class="dl-main dl-main--detail">
            <div class="container">
                @unless ($is_news)
                    <dl class="dl-facts">
                        <div class="dl-fact">
                            <dt>Type</dt>
                            <dd>Publication</dd>
                        </div>
                        <div class="dl-fact">
                            <dt>Format</dt>
                            <dd>@if ($file)<i class="fa fa-file-pdf-o" aria-hidden="true"></i> {{ $file['format'] }}@else — @endif</dd>
                        </div>
                        <div class="dl-fact">
                            <dt>File size &middot; Pages</dt>
                            <dd>{{ $file['size'] ?? '—' }} &middot; <span data-doc-pages>{{ $hasPdf ? '…' : '—' }}</span></dd>
                        </div>
                        <div class="dl-fact">
                            <dt>Published</dt>
                            <dd>{{ $date }}</dd>
                        </div>
                    </dl>
                @endunless

                <div class="row {{ $is_news ? 'md-article-row' : '' }}">
                    <div class="col-lg-8">
                        @if ($is_news)
                            <article class="dl-panel md-article">
                                @if ($hasImage)
                                    <figure class="md-article__image">
                                        <img src="data:{{ $file['mime'] }};base64,{{ $file['base64'] }}" alt="{{ $publication['title'] }}">
                                    </figure>
                                @endif
                                <div class="md-prose">{!! $content_html !!}</div>
                                <div class="md-share md-share--inline">
                                    <span>Share this story</span>
                                    @foreach ($share as [$label, $icon, $url])
                                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="Share on {{ $label }}"><i class="fa {{ $icon }}" aria-hidden="true"></i></a>
                                    @endforeach
                                </div>
                            </article>
                        @else
                            @if (trim(strip_tags($content_html)) !== '')
                                <div class="dl-panel dl-about">
                                    <h2 class="dl-panel__title">About this publication</h2>
                                    <div class="md-prose dl-about__text" id="md-about-text" data-fold>{!! $content_html !!}</div>
                                    <button type="button" class="dl-readmore" data-fold-toggle="md-about-text" hidden>Read more <i class="fa fa-angle-down" aria-hidden="true"></i></button>
                                </div>
                            @endif

                            <div class="dl-viewer" id="read">
                                <div class="dl-viewer__bar">
                                    <span class="dl-viewer__name">
                                        <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                        {{ $file['file_name'] ?? Str::slug($publication['title']) }}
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
                                    @if ($hasPdf)
                                        <div id="flipbookContainer"></div>
                                    @else
                                        <div class="dl-unavailable">
                                            <i class="fa fa-file-o" aria-hidden="true"></i>
                                            <h2>{{ $file ? 'This file cannot be previewed' : 'The file is not available right now' }}</h2>
                                            <p>{{ $file ? 'Download it to open it on your device.' : 'We could not load this publication. Please try again later, or contact us if you need it urgently.' }}</p>
                                            @unless ($file)
                                                <a href="{{ route('contact-us') }}" class="dl-btn dl-btn--ghost">Contact us</a>
                                            @endunless
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <aside class="col-lg-4">
                        <div class="dl-panel md-side">
                            @unless ($is_news)
                                <h2 class="dl-panel__title">Get a copy</h2>
                                @if ($file)
                                    <p class="dl-side__meta">{{ $file['format'] }} &middot; {{ $file['size'] }}</p>
                                    <button type="button" class="dl-btn dl-btn--block" data-doc-download>
                                        <i class="fa fa-download" aria-hidden="true"></i> Download {{ $file['format'] }}
                                    </button>
                                    <a href="#read" class="dl-btn dl-btn--ghost dl-btn--block"><i class="fa fa-book" aria-hidden="true"></i> Read online</a>
                                @else
                                    <p class="dl-side__meta">The file is not available right now.</p>
                                @endif
                                <hr>
                            @endunless

                            @if (!empty($publication['bill_title']))
                                <div class="md-related-bill">
                                    <small>Related Bill</small>
                                    <strong>{{ $publication['bill_title'] }}</strong>
                                    @if (!empty($publication['bill_published_bill_number']))
                                        <span>{{ $publication['bill_published_bill_number'] }}</span>
                                    @endif
                                    <a href="{{ route('search', ['q' => $publication['bill_title']]) }}">Find this Bill <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                                </div>
                                <hr>
                            @endif

                            <p class="md-side__label">Share</p>
                            <div class="md-share">
                                @foreach ($share as [$label, $icon, $url])
                                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="Share on {{ $label }}"><i class="fa {{ $icon }}" aria-hidden="true"></i></a>
                                @endforeach
                            </div>
                            <button type="button" class="dl-share" data-copy-link="{{ $pageUrl }}">
                                <i class="fa fa-link" aria-hidden="true"></i> <span>Copy link</span>
                            </button>
                        </div>

                        @if ($others->isNotEmpty())
                            <div class="dl-panel dl-others md-others">
                                <h2 class="dl-panel__title">More from Media</h2>
                                <ul>
                                    @foreach ($others as $other)
                                        @php
                                            $otherIsNews = (string) ($other['category_id'] ?? '') === '0';
                                        @endphp
                                        <li>
                                            <a href="{{ route('get-media', $other['slug']) }}">
                                                @if ($otherIsNews && ($other['file_kind'] ?? null) === 'image')
                                                    <img src="{{ route('media-image', ['slug' => $other['slug'], 'v' => strtotime($other['updated_at'] ?? '') ?: null]) }}" alt="" loading="lazy">
                                                @else
                                                    <span class="md-others__icon"><i class="fa {{ $otherIsNews ? 'fa-newspaper-o' : 'fa-file-pdf-o' }}" aria-hidden="true"></i></span>
                                                @endif
                                                <span>{{ $other['title'] }}<small>{{ $otherIsNews ? 'News' : 'Publication' }} &middot; {{ format_date($other['created_at'], 'j M Y') }}</small></span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('media') }}" class="dl-others__all">All news &amp; publications <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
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
                    <i class="fa fa-newspaper-o" aria-hidden="true"></i>
                    <h1>This item is not available</h1>
                    <p>We could not find this story or publication. It may have been moved, renamed or withdrawn.</p>
                    <a href="{{ route('media') }}" class="dl-btn">Browse news &amp; publications</a>
                </div>
            </div>
        </section>
    @endif
@endsection

@if ($publication && $file && !$is_news && $file['extension'] === 'pdf')
    @push('styles')
        <link href="{{ asset('lib/css/min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('lib/css/themify-icons.min.css') }}" rel="stylesheet" type="text/css" />
    @endpush
@endif

@if ($publication)
    @push('scripts')
        @if ($file && !$is_news)
            @php
                $docFile = array_intersect_key($file, array_flip(['base64', 'mime', 'file_name', 'extension']));
            @endphp
            <script type="application/json" id="doc-file">{!! json_encode($docFile, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) !!}</script>
            @if ($file['extension'] === 'pdf')
                <script src="{{ asset('lib/js/dflip.min.js') }}" type="text/javascript"></script>
            @endif
        @endif
        <script src="{{ versioned_asset('js/document-page.js') }}"></script>
    @endpush
@endif
