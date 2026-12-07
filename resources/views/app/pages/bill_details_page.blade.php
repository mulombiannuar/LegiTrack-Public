@push('styles')
    <style>
        .step {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .step .circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-weight: bold;
            margin-right: 10px;
        }

        .step-header {
            display: flex;
            align-items: center;
        }

        .step.completed .circle {
            background-color: #26447b;
        }

        .step.completed .label {
            color: #26447b;
        }

        .step.active .circle {
            background-color: #888;
        }

        .step.active .label {
            font-weight: bold;
        }

        .step .line {
            height: 40px;
            width: 2px;
            background-color: #e0e0e0;
            margin: 0 auto;
        }

        .step .description {
            font-size: 0.875rem;
            color: #6c757d;
            margin-left: 40px;
            margin-top: 5px;
        }

        .product-table tr th {
            padding-left: 25px;
        }
      
    </style>
@endpush
@extends('layouts.main')

@section('content')
    <section class="section bg-gray">
        <!-- Container Start -->
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-sm-12">
                    @php
                        $billAttributes = $bill['attributes'];
                        $billRelationships = $bill['relationships'];

                        $id = $bill['id'];
                        $slug = $billAttributes['slug'];
                        $subject = $billAttributes['subject'];
                        $billTypeId = $billAttributes['bill_type_id'];
                        $parliamentaryTermId = $billAttributes['parliamentary_term_id'];
                        $parliamentaryTerm = $billAttributes['parliamentary_term'];
                        $billTitle = ucwords($billAttributes['title']);
                        $description = $billAttributes['description'];
                        $publishedBillNumber = $billAttributes['published_bill_number'] ?? null; // e.g. National Assembly Bills No. 5 of 2026
                        $sponsor = $billRelationships['sponsor'];
                        $billType = ucwords($billRelationships['bill_type']);
                        $submissionDate = $billAttributes['submission_date'];
                        $billActivities = $billRelationships['bill_activities'];
                        $sponsorshipType = $billRelationships['sponsorship_type'];
                        $billStageOutcome = $billRelationships['bill_stage_outcome'];
                        $billStageName = $billAttributes['bill_stage_name'];
                        $updatedDate = $billAttributes['updated_at'];
                        $parliamentarySession = $billRelationships['parliamentary_session'];
                    @endphp
                    @include('partials.participation_banner')
                    @include('partials.bill_at_a_glance', ['public' => $public_bill])
                    @include('partials.follow_bill', ['slug' => $public_bill['slug'] ?? '', 'follow' => $follow ?? ['following' => false, 'followers' => 0]])
                    <div class="product-details">
                        <h1 class="product-title">{{ $billTitle }}@if ($publishedBillNumber) | {{ $publishedBillNumber }}@endif</h1>
                        <div class="product-meta">
                            <ul class="list-inline">
                                <li class="list-inline-item"><i class="fa fa-calendar"></i> Submitted On: <a
                                        href="javascript:void(0);">{{ format_date($submissionDate, 'd F Y h:i a') }}</a>
                                </li>
                                <li class="list-inline-item"><i class="fa fa-folder-open-o"></i> Type: <a
                                        href="javascript:void(0);">
                                        {{ $billType }}</a></li>
                                <li class="list-inline-item"><i class="fa fa-calendar-plus-o"></i> Session: <a
                                        href="javascript:void(0);">{{ $parliamentaryTerm . ' - ' . $parliamentarySession }}</a>
                                </li>
                                <li class="list-inline-item"><i class="fa fa-calendar-plus-o"></i> Current Stage: <a
                                        href="javascript:void(0);">{{ $billStageName }}</a></li>
                                <li class="list-inline-item"><i class="fa fa-user"></i> Bill Sponsor: <a
                                        href="javascript:void(0);">{{ $sponsor }}</a></li>
                                <li class="list-inline-item"><i class="fa fa-address-book"></i> Sponsorship Type: <a
                                        href="javascript:void(0);">{{ $sponsorshipType }}</a></li>
                            </ul>
                        </div>

                        <div class="content mt-1">
                            <ul class="nav nav-pills bill-tabs" id="bill-tab" role="tablist">
                                {{-- Order follows what readers want most: what the Bill is, where it is, how to respond, then detail. --}}
                                <li class="nav-item">
                                    <a class="nav-link active" id="bill-home-tab" data-toggle="pill" href="#bill-home"
                                        role="tab" aria-controls="bill-home" aria-selected="true">Overview</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="bill-passage-tab" data-toggle="pill" href="#bill-passage"
                                        role="tab" aria-controls="bill-passage" aria-selected="false"
                                        title="Journey through {{ $legislature['body'] }}">Journey</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="bill-review-tab" data-toggle="pill" href="#bill-review"
                                        role="tab" aria-controls="bill-review" aria-selected="false">Have your say
                                        @if (($participation['status'] ?? null) === 'open')
                                            <span class="bill-tabs__dot" title="Open for public comment"></span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="bill-versions-tab" data-toggle="pill" href="#bill-versions"
                                        role="tab" aria-controls="bill-versions" aria-selected="false">Versions</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="bill-sponsor-tab" data-toggle="pill" href="#bill-sponsor"
                                        role="tab" aria-controls="bill-sponsor" aria-selected="false">Sponsor</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="bill-publications-tab" data-toggle="pill"
                                        href="#bill-publications" role="tab" aria-controls="bill-publications"
                                        aria-selected="false">News</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="bill-tabContent">

                                {{-- Bill Information --}}
                                <div class="tab-pane fade show active" id="bill-home" role="tabpanel"
                                    aria-labelledby="bill-home-tab">
                                    <h3 class="tab-title">Bill Subject</h3>
                                    <p>{{ $subject }}</p>

                                    <h3 class="tab-title">Bill Description</h3>
                                    {!! $description !!}

                                    <ul class="list-inline mt-2 product-meta">
                                        <li class="list-inline-item"
                                            style="color: #000; font-size: 12px; font-style: italic;">
                                            <i class="fa fa-clock-o"></i> Last updated
                                            {{ format_date($updatedDate, 'd F Y h:i a') }}
                                        </li>
                                    </ul>
                                </div>

                                {{-- Bill Passage --}}
                                <div class="tab-pane fade" id="bill-passage" role="tabpanel"
                                    aria-labelledby="bill-passage-tab">
                                    <h3 class="tab-title">Journey through {{ $legislature['body'] }}</h3>
                                    @include('partials.bill_tracker', ['tracker' => $public_bill['tracker'] ?? []])
                                </div>

                                {{-- Bill Sponsor --}}
                                <div class="tab-pane fade" id="bill-sponsor" role="tabpanel"
                                    aria-labelledby="bill-sponsor-tab">
                                    @php
                                        $sponsorName = ucwords($bill_sponsor['full_name'] ?? $sponsor);
                                        // Structured details from LegiTrack: house positions, and committees from both
                                        // committee positions and committee memberships (merged, one entry per committee).
                                        $rawPositions = collect($bill_sponsor['positions'] ?? []);
                                        $positions = $rawPositions->whereNull('committee')
                                            ->map(fn($p) => $p['title'] . (!empty($p['represents']) ? ' (' . ucwords(strtolower($p['represents'])) . ')' : ''))
                                            ->filter()->unique()->values();
                                        if ($rawPositions->isEmpty() && is_string($user_positions) && $user_positions !== '') {
                                            $positions = collect(explode(', ', $user_positions))->map(fn($p) => trim($p))->filter()->values();
                                        }
                                        $committees = $rawPositions->whereNotNull('committee')
                                            ->map(fn($p) => ['name' => $p['committee'], 'role' => $p['title']])
                                            ->concat($bill_sponsor['committees'] ?? [])
                                            ->unique('name')->sortBy('name')->values();
                                        $partyName = $bill_sponsor['party_name'] ?? null;
                                        $bio = trim((string) ($bill_sponsor['bio'] ?? ''));
                                        $represents = array_filter([
                                            'Constituency' => isset($bill_sponsor['constituency_name']) ? ucwords(strtolower($bill_sponsor['constituency_name'])) : null,
                                            'County' => isset($bill_sponsor['county_name']) ? ucwords(strtolower($bill_sponsor['county_name'])) : null,
                                            'Ward' => isset($bill_sponsor['ward_name']) ? ucwords(strtolower($bill_sponsor['ward_name'])) : null,
                                        ]);
                                        $initials = collect(explode(' ', preg_replace('/^(Hon\.?|Dr\.?|Prof\.?)\s+/i', '', $sponsorName)))
                                            ->filter()->take(2)->map(fn($w) => mb_substr($w, 0, 1))->implode('');
                                    @endphp
                                    @if (!empty($bill_sponsor['id']))
                                        <div class="sponsor-profile">
                                            <div class="sponsor-id">
                                                @if (!empty($bill_sponsor['profile_image']))
                                                    <img class="sponsor-photo" src="{{ $bill_sponsor['profile_image'] }}" alt="">
                                                @else
                                                    <span class="sponsor-photo sponsor-photo--initials" aria-hidden="true">{{ $initials }}</span>
                                                @endif
                                                <div>
                                                    <p class="sponsor-eyebrow">Sponsor of this Bill</p>
                                                    <h3 class="sponsor-name">{{ $sponsorName }}</h3>
                                                    @if ($positions->isNotEmpty())
                                                        <p class="sponsor-role">{{ $positions->first() }}</p>
                                                    @endif
                                                    @if ($sponsorshipType)
                                                        <span class="sponsor-chip"><i class="fa fa-address-book-o" aria-hidden="true"></i> {{ $sponsorshipType }}</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <dl class="sponsor-facts">
                                                @foreach ($represents as $label => $value)
                                                    <div>
                                                        <dt>{{ $label }}</dt>
                                                        <dd>{{ $value }}</dd>
                                                    </div>
                                                @endforeach
                                                @if ($partyName)
                                                    <div>
                                                        <dt>Party</dt>
                                                        <dd>{{ $partyName }}</dd>
                                                    </div>
                                                @endif
                                                <div>
                                                    <dt>Bills sponsored</dt>
                                                    <dd>{{ number_format($sponsor_bills['total']) }}</dd>
                                                </div>
                                            </dl>

                                            @if ($bio !== '')
                                                <div class="sponsor-section">
                                                    <h4 class="sponsor-section__title">About {{ $sponsorName }}</h4>
                                                    <p class="sponsor-bio">{!! nl2br(e($bio)) !!}</p>
                                                </div>
                                            @endif

                                            @if ($positions->count() > 1)
                                                <div class="sponsor-section">
                                                    <h4 class="sponsor-section__title">Positions held</h4>
                                                    <ul class="sponsor-positions">
                                                        @foreach ($positions as $position)
                                                            <li>{{ $position }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            @if ($committees->isNotEmpty())
                                                <div class="sponsor-section">
                                                    <h4 class="sponsor-section__title">Committees</h4>
                                                    <ul class="sponsor-committees">
                                                        @foreach ($committees as $committee)
                                                            <li>
                                                                <span>{{ $committee['name'] }}</span>
                                                                @if (!empty($committee['role']))
                                                                    <span class="sponsor-committees__role {{ $committee['role'] === 'Chairperson' ? 'is-chair' : '' }}">{{ $committee['role'] }}</span>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            <div class="sponsor-section">
                                                <h4 class="sponsor-section__title">Other Bills by {{ $sponsorName }}</h4>
                                                @if (count($sponsor_bills['bills']))
                                                    <ul class="sponsor-bills">
                                                        @foreach ($sponsor_bills['bills'] as $other)
                                                            <li>
                                                                <a href="{{ route('get-bill-details', $other['slug']) }}">
                                                                    <span class="sponsor-bills__title">{{ $other['title'] }}</span>
                                                                    <span class="sponsor-bills__meta">
                                                                        @if ($other['number']){{ $other['number'] }} &middot; @endif{{ $other['stage'] }}
                                                                    </span>
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <p class="text-muted mb-0">This is the only published Bill sponsored by {{ $sponsorName }}.</p>
                                                @endif
                                                @if ($sponsor_bills['total'] > 1)
                                                    <a href="{{ route('sponsor-bills', ['sponsor_id' => $bill_sponsor['id']]) }}" class="sponsor-all">
                                                        See all {{ number_format($sponsor_bills['total']) }} Bills sponsored
                                                        <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <h3 class="tab-title">Sponsor</h3>
                                        <p class="text-muted">Details of this Bill's sponsor are not available right now.</p>
                                    @endif
                                </div>

                                {{-- Bill Versions --}}
                                <div class="tab-pane fade" id="bill-versions" role="tabpanel"
                                    aria-labelledby="bill-versions-tab">
                                    @php
                                        // Newest first: readers usually want the current text.
                                        $versionsNewestFirst = collect($bill_versions)
                                            ->sortByDesc(fn($v) => (float) ($v['version_number'] ?? 0))
                                            ->values();
                                    @endphp
                                    <div class="versions-head">
                                        <h3 class="tab-title mb-1">Versions of this Bill</h3>
                                        <p class="text-muted mb-0">
                                            @if ($versionsNewestFirst->isNotEmpty())
                                                A Bill's text changes as it moves through the House. Each version below
                                                is the text as it stood at that stage, newest first.
                                            @else
                                                No version of this Bill has been published yet. Check back later.
                                            @endif
                                        </p>
                                        {{-- What changed between two published versions --}}
                                    @if (count($bill_versions) > 1)
                                        <p class="lt-compare-link"><a href="{{ route('bill-compare', request()->route('slug')) }}"><i class="fa fa-exchange" aria-hidden="true"></i> {{ __('See what changed between versions') }}</a></p>
                                    @endif
                                    </div>
                                    @if ($versionsNewestFirst->isNotEmpty())
                                        <ol class="version-list">
                                            @foreach ($versionsNewestFirst as $bill_version)
                                                @php
                                                    $versionDate = $bill_version['date_published'] ?? null ?: $bill_version['created_at'];
                                                    $outcome = $bill_version['bill_stage_outcome_name'] ?? null;
                                                @endphp
                                                <li class="version-item {{ $loop->first ? 'is-latest' : '' }}">
                                                    <a class="version-card" href="{{ route('bill-version', [$bill_version['bill_slug'] ?? $slug, $bill_version['version_number']]) }}">
                                                        <span class="version-doc" aria-hidden="true">
                                                            <i class="fa fa-file-text-o"></i>
                                                            <span class="version-doc__no">v{{ $bill_version['version_number'] }}</span>
                                                        </span>
                                                        <span class="version-body">
                                                            <span class="version-title">
                                                                Version {{ $bill_version['version_number'] }}
                                                                @if ($loop->first)
                                                                    <span class="version-badge">Latest</span>
                                                                @endif
                                                            </span>
                                                            <span class="version-meta">
                                                                <span><i class="fa fa-flag-o" aria-hidden="true"></i>
                                                                    {{ $bill_version['bill_stage_name'] }} stage</span>
                                                                @if ($outcome)
                                                                    <span><i class="fa fa-check-circle-o" aria-hidden="true"></i>
                                                                        {{ $outcome }}</span>
                                                                @endif
                                                                <span><i class="fa fa-calendar-o" aria-hidden="true"></i>
                                                                    <time datetime="{{ \Illuminate\Support\Carbon::parse($versionDate)->toDateString() }}">{{ format_date($versionDate, 'j M Y') }}</time></span>
                                                            </span>
                                                        </span>
                                                        <span class="version-action">Read <span class="d-none d-sm-inline">this version</span>
                                                            <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ol>
                                    @endif
                                </div>

                                {{-- Bill Feedback & Review --}}
                                <div class="tab-pane fade" id="bill-review" role="tabpanel"
                                    aria-labelledby="bill-review-tab">
                                    @auth
                                        @if (count($bill_feedbacks) > 0)
                                            <h3 class="tab-title">Bill Feedback & Review ({{ count($bill_feedbacks) }}) </h3>
                                        @endif
                                        <div class="product-review">
                                            @if (count($bill_feedbacks) > 0)
                                                @foreach ($bill_feedbacks as $feedback)
                                                    <!-- BEGIN : Feedback -->
                                                    <div class="media">
                                                        <img src="{{ asset('images/user/user-thumb.png') }}" alt="avater">
                                                        <div class="media-body">
                                                            <div class="name">
                                                                <h5>{{ ucwords($feedback['full_name']) }} |
                                                                    {{ $feedback['tracking_number'] }}</h5>
                                                            </div>
                                                            <div class="date">
                                                                <p>{{ format_date($feedback['created_at'], 'd F Y h:i a') }}
                                                                </p>
                                                            </div>
                                                            <div class="review-comment">
                                                                <p>{{ $feedback['content'] }}</p>
                                                            </div>

                                                            {{-- Replies  --}}
                                                            @if (count($feedback['replies']) > 0)
                                                                <hr>
                                                                <div class="ml-3">
                                                                    <div class="name">
                                                                        <h5 class="italic">Replies
                                                                            ({{ count($feedback['replies']) }})
                                                                        </h5>
                                                                    </div>
                                                                    <div class="review-comment">
                                                                        @foreach ($feedback['replies'] as $reply)
                                                                            <p style="font-style: italic">
                                                                                <strong>[{{ format_date($reply['created_at']) }}]</strong>
                                                                                {{ $reply['content'] }}
                                                                            </p>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <!-- BEGIN : Feedback -->
                                                @endforeach
                                            @endif
                                            <div class="review-submission" id="make-a-submission">
                                                @if (($participation['status'] ?? null) === 'open' && ($site['site']['comments_enabled'] ?? true))
                                                    <h3 class="tab-title">
                                                        {{ count($bill_feedbacks) > 0 ? 'Make another submission' : 'Make a submission' }}
                                                    </h3>
                                                    <p class="small text-muted">Your submission goes to the {{ $participation['committee'] ?? 'committee' }} considering this Bill. Submissions close on {{ \Illuminate\Support\Carbon::parse($participation['closes_on'])->format('j F Y') }}.</p>
                                                    <div class="review-submit">
                                                        <form action="{{ route('submit-bill-feedback') }}" method="POST" class="row">
                                                            @csrf
                                                            <input type="hidden" name="bill_id" value="{{ $bill['id'] }}">
                                                            <input type="hidden" name="feedback_type" value="1">
                                                            <div class="col-lg-6 mb-3">
                                                                <label for="submitter_type" class="small font-weight-bold">Submitting as</label>
                                                                <select name="submitter_type" id="submitter_type" class="w-100 form-control" required>
                                                                    <option value="individual" @selected(old('submitter_type') !== 'organisation')>An individual</option>
                                                                    <option value="organisation" @selected(old('submitter_type') === 'organisation')>An organisation</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-6 mb-3" id="organisation_field" style="{{ old('submitter_type') === 'organisation' ? '' : 'display:none' }}">
                                                                <label for="organisation_name" class="small font-weight-bold">Organisation name</label>
                                                                <input type="text" name="organisation_name" id="organisation_name" class="w-100 form-control" maxlength="200" value="{{ old('organisation_name') }}" placeholder="e.g. Kenya Medical Association">
                                                            </div>
                                                            <div class="col-lg-6 mb-3">
                                                                <label for="clause_reference" class="small font-weight-bold">Clause <span class="text-muted font-weight-normal">(optional)</span></label>
                                                                <input type="text" name="clause_reference" id="clause_reference" class="w-100 form-control" maxlength="100" value="{{ old('clause_reference') }}" placeholder="e.g. Clause 5, or leave blank for the whole Bill">
                                                            </div>
                                                            <div class="col-lg-6 mb-3">
                                                                <label for="bill_support" class="small font-weight-bold">Your position</label>
                                                                <select name="bill_support" id="bill_support" class="w-100 form-control" required>
                                                                    <option value="1" @selected(old('bill_support') === '1')>I support the Bill</option>
                                                                    <option value="0" @selected(old('bill_support') === '0')>I oppose the Bill</option>
                                                                    <option value="2" @selected(old('bill_support', '2') === '2')>I propose changes</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-12 mb-3">
                                                                <label for="content" class="small font-weight-bold">Your submission</label>
                                                                <textarea name="content" id="content" rows="8" class="form-control" maxlength="20000"
                                                                    placeholder="Say what you think of the Bill or the clause, and what you would change and why." required>{{ old('content') }}</textarea>
                                                            </div>
                                                            <div class="col-12">
                                                                <button type="submit" class="btn btn-main disable-button">Send submission</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @elseif (($participation['status'] ?? null) === 'upcoming')
                                                    <div class="w-100 alert alert-info">Submissions on this Bill open on {{ \Illuminate\Support\Carbon::parse($participation['opens_on'])->format('j F Y') }}.</div>
                                                @else
                                                    <div class="w-100 alert alert-secondary">This Bill is not open for public submissions at the moment. When the committee considering it invites memoranda, you can make a submission here.</div>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <div class="row p-lg-3 p-sm-5 p-4 justify-content-center">
                                            <h3 class="tab-title">Submit Bill Feedback & Review </h3>
                                            <div class="w-100 alert alert-warning font-weight-bold">
                                                You can only submit a review/feedback for this bill to {{ $legislature['body'] }} for
                                                consideration once you are
                                                logged in. Please click the button below to log in. If you don't have an
                                                account, you will need to register.
                                            </div>
                                            <a class="nav-link login-button"
                                                href="{{ route('login', ['next' => request()->path()]) }}"><i
                                                    class="fa fa-sign-in"></i> Login</a>
                                            <a class="nav-link text-white add-button"
                                                href="{{ route('register', ['next' => request()->path()]) }}"><i
                                                    class="fa fa-user-plus"></i> Register</a>
                                        </div>
                                    @endauth
                                </div>

                                {{-- Bill Publications --}}
                                <div class="tab-pane fade" id="bill-publications" role="tabpanel"
                                    aria-labelledby="bill-publications-tab">
                                    <h3 class="tab-title">Bill News & Publications (0)</h3>
                                    <div class="product-review">
                                        <div class="media">

                                            <!-- Loading block  -->
                                            @include('layouts.incls.loading')

                                            <!-- bill listing block  -->
                                            <div id="publications-listing-block"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container End -->
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {

            fetchPublications(1);

            $(document).on('click', '.pagination-link', function(e) {
                e.preventDefault();

                const url = $(this).attr('href');

                if (url) {
                    const page = new URL(url).searchParams.get(
                        'page');
                    fetchPublications(page);
                }
            });
        });

        function fetchPublications(page) {
            const remoteBaseUrl = "{{ config('app.remote_base_url') }}";
            const $publicationListing = $('#publications-listing-block');
            const $loading = $('#loading');

            $.ajax({
                url: `${remoteBaseUrl}/api/get-bill-publications`,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    bill_id: {{ $id }},
                    paginate: 5,
                    page: page,
                    with_html: true
                },
                beforeSend: function() {
                    $loading.show();
                    $publicationListing.hide();
                },
                success: function(response) {
                    console.log('Response:', response);
                    if (response.status && response.data.html) {
                        $publicationListing.html(response.data.html);
                    } else {
                        console.error('Error: Invalid response format.');
                    }
                },
                complete: function() {
                    $loading.hide();
                    $publicationListing.show();
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching bill publications:', xhr.responseJSON?.errors || error);
                }
            });
        }
    </script>
@endpush

@push('scripts')
    <script>
        // Organisation name only for submissions made on behalf of an organisation.
        (function () {
            var type = document.getElementById('submitter_type');
            var field = document.getElementById('organisation_field');
            if (!type || !field) { return; }
            var sync = function () {
                var isOrg = type.value === 'organisation';
                field.style.display = isOrg ? '' : 'none';
                document.getElementById('organisation_name').required = isOrg;
            };
            // jQuery listener: Select2 triggers change through jQuery, not as a native event.
            $(type).on('change', sync);
            sync();
        })();
    </script>
@endpush
@push('scripts')
    <script>
        // Bill tabs: open the tab a link points to (#bill-review, or anything inside a tab such as
        // #make-a-submission), keep the URL in step so a tab can be shared or reloaded, and keep
        // the active tab in view when the tab bar scrolls sideways on small screens.
        $(function () {
            var $tabs = $('#bill-tab');
            if (!$tabs.length) { return; }

            function showFor(hash, scroll) {
                if (!hash || hash === '#') { return false; }
                var $target = $(hash);
                if (!$target.length) { return false; }
                var $pane = $target.hasClass('tab-pane') ? $target : $target.closest('.tab-pane');
                if (!$pane.length) { return false; }
                $tabs.find('a[href="#' + $pane.attr('id') + '"]').tab('show');
                if (scroll) {
                    setTimeout(function () {
                        var $to = $target.is($pane) ? $tabs : $target;
                        $('html, body').animate({ scrollTop: $to.offset().top - 90 }, 300);
                    }, 160);
                }
                return true;
            }

            showFor(window.location.hash, true);

            $tabs.on('shown.bs.tab', 'a', function (e) {
                history.replaceState(null, '', e.target.hash);
                var bar = $tabs[0];
                var link = e.target.parentNode;
                bar.scrollTo({ left: link.offsetLeft - (bar.clientWidth - link.offsetWidth) / 2, behavior: 'smooth' });
            });

            // In-page links elsewhere on the page (e.g. the "Make a submission" button).
            $(document).on('click', 'a[href^="#"]:not([data-toggle])', function (e) {
                if (showFor(this.hash, true)) { e.preventDefault(); }
            });
        });
    </script>
@endpush
