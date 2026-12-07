@extends('layouts.main')

@php
    $tabs = ['all' => 'All', 'news' => 'News & Updates', 'publications' => 'Publications'];
    $excerpt = fn (array $item, int $limit = 140) => Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />', '</li>', '</h3>'], ' ', $item['content'] ?? ''))))), $limit);
    $isNews = fn (array $item) => (string) ($item['category_id'] ?? '') === '0';
    $imageUrl = fn (array $item) => route('media-image', ['slug' => $item['slug'], 'v' => strtotime($item['updated_at'] ?? '') ?: null]);
@endphp

@section('content')
    <section class="dl-hero">
        <div class="container">
            <p class="dl-eyebrow">Media</p>
            <h1 class="dl-hero__title">News &amp; Publications</h1>
            <p class="dl-hero__lead">The latest on Bills and public participation, with guides and reports you can read online or download.</p>

            <form class="dl-search" action="{{ route('media') }}" method="GET" role="search">
                <i class="fa fa-search" aria-hidden="true"></i>
                <label for="md-q" class="sr-only">Search news and publications</label>
                <input type="search" id="md-q" name="q" value="{{ $search }}" placeholder="Search news, publications or a Bill" autocomplete="off">
                @if ($type !== 'all')
                    <input type="hidden" name="type" value="{{ $type }}">
                @endif
                <button type="submit">Search</button>
            </form>
        </div>
    </section>

    <section class="dl-main">
        <div class="container">
            <div class="dl-toolbar md-toolbar">
                <nav class="md-tabs" aria-label="Show">
                    @foreach ($tabs as $key => $label)
                        <a href="{{ route('media', array_filter(['type' => $key === 'all' ? null : $key, 'q' => $search ?: null])) }}"
                            class="md-tab {{ $type === $key ? 'is-active' : '' }}" @if ($type === $key) aria-current="page" @endif>
                            {{ $label }} <span>{{ $counts[$key] }}</span>
                        </a>
                    @endforeach
                </nav>
                @if ($search !== '')
                    <p class="dl-count">
                        <strong>{{ $items->total() }}</strong> {{ Str::plural('result', $items->total()) }} for &ldquo;{{ $search }}&rdquo;
                        <a href="{{ route('media', array_filter(['type' => $type === 'all' ? null : $type])) }}" class="dl-clear">Clear search</a>
                    </p>
                @endif
            </div>

            @if ($featured)
                <article class="md-featured">
                    <div class="md-featured__media">
                        @if ($isNews($featured) && ($featured['file_kind'] ?? null) === 'image')
                            <img src="{{ $imageUrl($featured) }}" alt="" loading="eager">
                        @else
                            <div class="md-cover md-cover--lg"><i class="fa fa-file-pdf-o" aria-hidden="true"></i><span>{{ $featured['file_format'] ?? 'PDF' }}</span></div>
                        @endif
                    </div>
                    <div class="md-featured__body">
                        <div class="md-meta">
                            <span class="md-chip {{ $isNews($featured) ? 'md-chip--news' : 'md-chip--pub' }}">{{ $isNews($featured) ? 'News & Updates' : 'Publication' }}</span>
                            <span>{{ format_date($featured['created_at'], 'j F Y') }}</span>
                        </div>
                        <h2 class="md-featured__title">
                            <a href="{{ route('get-media', $featured['slug']) }}" class="dl-card__link">{{ $featured['title'] }}</a>
                        </h2>
                        <p class="md-featured__text">{{ $excerpt($featured, 260) }}</p>
                        @if (!empty($featured['bill_title']))
                            <p class="md-bill"><i class="fa fa-file-text-o" aria-hidden="true"></i> {{ $featured['bill_title'] }}</p>
                        @endif
                        <span class="dl-card__more">{{ $isNews($featured) ? 'Read the story' : 'Read & download' }} <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
                    </div>
                </article>
            @endif

            @if ($items->isNotEmpty())
                <div class="row">
                    @foreach ($items as $item)
                        <div class="col-lg-4 col-md-6 d-flex">
                            <article class="dl-card md-card">
                                <div class="md-card__media">
                                    @if ($isNews($item) && ($item['file_kind'] ?? null) === 'image')
                                        <img src="{{ $imageUrl($item) }}" alt="" loading="lazy">
                                    @elseif ($isNews($item))
                                        <div class="md-cover md-cover--news"><i class="fa fa-newspaper-o" aria-hidden="true"></i></div>
                                    @else
                                        <div class="md-cover"><i class="fa fa-file-pdf-o" aria-hidden="true"></i><span>{{ $item['file_format'] ?? 'PDF' }}{{ !empty($item['file_size']) ? ' · ' . $item['file_size'] : '' }}</span></div>
                                    @endif
                                    <span class="md-chip md-chip--float {{ $isNews($item) ? 'md-chip--news' : 'md-chip--pub' }}">{{ $isNews($item) ? 'News' : 'Publication' }}</span>
                                </div>
                                <div class="md-card__body">
                                    <span class="dl-card__date"><i class="fa fa-calendar-o" aria-hidden="true"></i> {{ format_date($item['created_at'], 'j M Y') }}</span>
                                    <h2 class="dl-card__title">
                                        <a href="{{ route('get-media', $item['slug']) }}" class="dl-card__link">{{ $item['title'] }}</a>
                                    </h2>
                                    <p class="dl-card__text">{{ $excerpt($item) }}</p>
                                    @if (!empty($item['bill_title']))
                                        <p class="md-bill"><i class="fa fa-file-text-o" aria-hidden="true"></i> {{ $item['bill_title'] }}</p>
                                    @endif
                                    <span class="dl-card__more">{{ $isNews($item) ? 'Read more' : 'Read & download' }} <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                @if ($items->hasPages())
                    <nav class="dl-pager" aria-label="Media pages">
                        {{ $items->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </nav>
                @endif
            @elseif (!$featured)
                <div class="dl-empty">
                    <i class="fa fa-newspaper-o" aria-hidden="true"></i>
                    @if ($search !== '')
                        <h2>Nothing matches &ldquo;{{ $search }}&rdquo;</h2>
                        <p>Check the spelling, or search for a Bill&rsquo;s name, such as &ldquo;Finance Bill&rdquo;.</p>
                        <a href="{{ route('media') }}" class="dl-btn">Show everything</a>
                    @else
                        <h2>Nothing here yet</h2>
                        <p>News and publications will appear here once they are published. Please check back later.</p>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
