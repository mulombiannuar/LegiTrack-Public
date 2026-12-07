@extends('layouts.main')

@section('content')
    <section class="dl-hero">
        <div class="container">
            <p class="dl-eyebrow">Documents &amp; resources</p>
            <h1 class="dl-hero__title">Downloads</h1>
            <p class="dl-hero__lead">Standing Orders, guides and other official documents. Read them online or download a copy.</p>

            <form class="dl-search" action="{{ route('downloads') }}" method="GET" role="search">
                <i class="fa fa-search" aria-hidden="true"></i>
                <label for="dl-q" class="sr-only">Search downloads</label>
                <input type="search" id="dl-q" name="q" value="{{ $search }}" placeholder="Search by title or description" autocomplete="off">
                @if ($sort !== 'newest')
                    <input type="hidden" name="sort" value="{{ $sort }}">
                @endif
                <button type="submit">Search</button>
            </form>
        </div>
    </section>

    <section class="dl-main">
        <div class="container">
            <div class="dl-toolbar">
                <p class="dl-count" aria-live="polite">
                    @if ($search !== '')
                        <strong>{{ $downloads->total() }}</strong> {{ Str::plural('result', $downloads->total()) }} for
                        &ldquo;{{ $search }}&rdquo;
                        <a href="{{ route('downloads', array_filter(['sort' => $sort !== 'newest' ? $sort : null])) }}" class="dl-clear">Clear search</a>
                    @else
                        <strong>{{ $total }}</strong> {{ Str::plural('document', $total) }}
                    @endif
                </p>
                @if ($downloads->total() > 1)
                    <form action="{{ route('downloads') }}" method="GET" class="dl-sort">
                        @if ($search !== '')
                            <input type="hidden" name="q" value="{{ $search }}">
                        @endif
                        <label for="dl-sort">Sort by</label>
                        <select id="dl-sort" name="sort" onchange="this.form.submit()">
                            <option value="newest" @selected($sort === 'newest')>Recently updated</option>
                            <option value="oldest" @selected($sort === 'oldest')>Oldest first</option>
                            <option value="name" @selected($sort === 'name')>Title (A–Z)</option>
                        </select>
                        <noscript><button type="submit" class="dl-btn dl-btn--ghost">Apply</button></noscript>
                    </form>
                @endif
            </div>

            @if ($downloads->isNotEmpty())
                <div class="row">
                    @foreach ($downloads as $download)
                        @php
                            $summary = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />'], ' ', $download['description'] ?? '')))), 150);
                        @endphp
                        <div class="col-lg-4 col-md-6 d-flex">
                            <article class="dl-card">
                                <div class="dl-card__top">
                                    <span class="dl-file-badge" aria-hidden="true"><i class="fa fa-file-pdf-o"></i></span>
                                    <span class="dl-card__date">
                                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                                        Updated {{ format_date($download['updated_at'], 'j M Y') }}
                                    </span>
                                </div>
                                <h2 class="dl-card__title">
                                    <a href="{{ route('get-download', $download['slug']) }}" class="dl-card__link">{{ $download['name'] }}</a>
                                </h2>
                                @if ($summary !== '')
                                    <p class="dl-card__text">{{ $summary }}</p>
                                @endif
                                <span class="dl-card__more">View &amp; download <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
                            </article>
                        </div>
                    @endforeach
                </div>

                @if ($downloads->hasPages())
                    <nav class="dl-pager" aria-label="Downloads pages">
                        {{ $downloads->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </nav>
                @endif
            @else
                <div class="dl-empty">
                    <i class="fa fa-folder-open-o" aria-hidden="true"></i>
                    @if ($search !== '')
                        <h2>No documents match &ldquo;{{ $search }}&rdquo;</h2>
                        <p>Check the spelling, or try a shorter word such as &ldquo;Standing Orders&rdquo;.</p>
                        <a href="{{ route('downloads') }}" class="dl-btn">Show all downloads</a>
                    @else
                        <h2>No downloads yet</h2>
                        <p>Official documents will appear here once they are published. Please check back later.</p>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
