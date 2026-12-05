@extends('layouts.main')

@section('content')
    @php
        $isCounty = ($legislature['kind'] ?? 'parliament') === 'county_assembly';
        $name = __($legislature['name']);
        $gazette = __($legislature['gazette']);
        $body = $legislature['body'] ?? 'Parliament';
        $billStats = app(\App\Services\APIService::class)->getStatistics();
        $becameLaw = collect($billStats['by_status'] ?? [])->firstWhere('key', 'became_law')['total'] ?? 0;

        // The journey of a Bill, in plain words. The public can comment at the committee stage.
        $steps = array_values(array_filter([
            ['icon' => 'fa-newspaper-o', 'title' => __('Published'), 'text' => __('The Bill is published in the :gazette so everyone can read it.', ['gazette' => $gazette])],
            ['icon' => 'fa-book', 'title' => __('First Reading'), 'text' => __('The Bill is introduced in the House and sent to a committee.')],
            ['icon' => 'fa-bullhorn', 'title' => __('Committee and public participation'), 'text' => __('The committee invites comments from the public. This is when your views count most.'), 'yours' => true],
            ['icon' => 'fa-comments-o', 'title' => __('Second Reading'), 'text' => __('Members debate the main ideas of the Bill.')],
            ['icon' => 'fa-list-ol', 'title' => __('Committee of the Whole House'), 'text' => __('The House goes through the Bill clause by clause and votes on amendments.')],
            ['icon' => 'fa-check-square-o', 'title' => __('Third Reading'), 'text' => __('The House votes on the final text.')],
            $isCounty ? null : ['icon' => 'fa-university', 'title' => __('The other House'), 'text' => __('Where the Constitution requires it, the other House considers the Bill too.')],
            ['icon' => 'fa-pencil', 'title' => $isCounty ? __('Assent by the Governor') : __('Assent by the President'), 'text' => __('Once assented to, the Bill becomes an Act and is published as law.')],
        ]));

        $features = [
            ['icon' => 'fa-search', 'title' => __('Find any Bill'), 'text' => __('Search by title or number, and filter by year, House, kind of Bill, sponsor or committee.'), 'url' => route('search')],
            ['icon' => 'fa-bullhorn', 'title' => __('Have your say'), 'text' => __('See which Bills are open for comment and send your views to the committee before the deadline.'), 'url' => route('search', ['open' => 1])],
            ['icon' => 'fa-table', 'title' => __('Track every stage'), 'text' => __('See the date each Bill reached each stage, from publication to becoming law.'), 'url' => route('tracker')],
            ['icon' => 'fa-bell-o', 'title' => __('Get email alerts'), 'text' => __('Follow a Bill, or save a search, and we will email you when something changes.'), 'url' => auth()->check() ? route('alerts') : route('register')],
            ['icon' => 'fa-exchange', 'title' => __('See what changed'), 'text' => __('Compare two versions of a Bill side by side, with every added and removed word marked.'), 'url' => route('search')],
            ['icon' => 'fa-calendar', 'title' => __('Never miss a deadline'), 'text' => __('A calendar of comment windows and deadlines you can add to your phone.'), 'url' => route('calendar')],
            ['icon' => 'fa-bar-chart', 'title' => __('Statistics and committees'), 'text' => __('How many Bills became law, how long they took, and what each committee and Member is working on.'), 'url' => route('statistics')],
            ['icon' => 'fa-language', 'title' => __('English and Kiswahili'), 'text' => __('Read the site in the language you prefer, and download the data for your own analysis.'), 'url' => route('language', app()->getLocale() === 'sw' ? 'en' : 'sw')],
        ];

        $figures = [
            [number_format($billStats['total'] ?? data_get($stats, 'published_bills', 0)), __('Bills published')],
            [number_format($becameLaw), __('Became law')],
            [number_format(data_get($stats, 'feedbacks_count', 0)), __('Comments from the public')],
            [number_format(data_get($stats, 'all_contributors', 0)), __('People registered')],
        ];
    @endphp

    <section class="bills-hero lt-about-hero">
        <div class="container">
            <p class="lt-about-kicker">{{ __('About LegiTrack') }}</p>
            <h1>{{ __('Follow every Bill in the :name, and have your say', ['name' => $name]) }}</h1>
            <p class="lt-about-lead">{{ __('LegiTrack shows where each Bill is, what it would change and when you can comment on it, in plain language and in one place.') }}</p>
            <div class="lt-hero-actions">
                <a href="{{ route('search') }}" class="btn btn-light"><i class="fa fa-search"></i> {{ __('Find Bills') }}</a>
                <a href="#journey" class="btn btn-outline-light">{{ __('How a Bill becomes law') }}</a>
            </div>
        </div>
    </section>

    <section class="lt-about-figures" aria-label="{{ __('LegiTrack in numbers') }}">
        <div class="container">
            <div class="lt-about-figures-grid">
                @foreach ($figures as [$value, $label])
                    <div><strong>{{ $value }}</strong><span>{{ $label }}</span></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section lt-about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="lt-about-title">{{ __('Why LegiTrack') }}</h2>
                    <p>{{ __('The Constitution of Kenya gives every person the right to take part in making the laws that govern them. Committees must invite the public to comment on Bills before they are passed.') }}</p>
                    <p>{{ __('But it is hard to take part if you cannot find a Bill, do not know where it is, or hear about it after comments have closed. LegiTrack brings all of this together, straight from the Clerk\'s office, so anyone can follow a Bill from the day it is published to the day it becomes law.') }}</p>
                </div>
                <div class="col-lg-6">
                    <ul class="lt-about-promises">
                        <li><i class="fa fa-check-circle" aria-hidden="true"></i> <span><strong>{{ __('Open') }}</strong> {{ __('Every published Bill, its versions and its progress, free for anyone to read and download.') }}</span></li>
                        <li><i class="fa fa-check-circle" aria-hidden="true"></i> <span><strong>{{ __('Up to date') }}</strong> {{ __('Updated by the staff who record each stage, so what you see is what happened.') }}</span></li>
                        <li><i class="fa fa-check-circle" aria-hidden="true"></i> <span><strong>{{ __('Your voice counts') }}</strong> {{ __('Comments you send reach the committee considering the Bill.') }}</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-gray lt-about-section" id="journey">
        <div class="container">
            <h2 class="lt-about-title text-center">{{ __('How a Bill becomes law') }}</h2>
            <p class="text-center lt-about-sub">{{ __('Every Bill on LegiTrack shows which of these steps it has reached.') }}</p>
            <ol class="lt-journey">
                @foreach ($steps as $i => $step)
                    <li class="{{ ! empty($step['yours']) ? 'is-yours' : '' }}">
                        <span class="lt-journey-dot"><i class="fa {{ $step['icon'] }}" aria-hidden="true"></i></span>
                        <span class="lt-journey-no">{{ __('Step :number', ['number' => $i + 1]) }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                        @if (! empty($step['yours']))
                            <a href="{{ route('search', ['open' => 1]) }}" class="lt-journey-cta">{{ __('Bills open for comment') }} &raquo;</a>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="section lt-about-section">
        <div class="container">
            <h2 class="lt-about-title text-center">{{ __('What you can do on LegiTrack') }}</h2>
            <div class="lt-feature-grid">
                @foreach ($features as $feature)
                    <a href="{{ $feature['url'] }}" class="lt-feature">
                        <span class="lt-feature-icon"><i class="fa {{ $feature['icon'] }}" aria-hidden="true"></i></span>
                        <h3>{{ $feature['title'] }}</h3>
                        <p>{{ $feature['text'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-gray lt-about-section">
        <div class="container">
            <h2 class="lt-about-title text-center">{{ __('Who LegiTrack is for') }}</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="lt-audience">
                        <i class="fa fa-users" aria-hidden="true"></i>
                        <h3>{{ __('Citizens') }}</h3>
                        <p>{{ __('Know what is being decided on your behalf, and speak up while it still matters.') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="lt-audience">
                        <i class="fa fa-newspaper-o" aria-hidden="true"></i>
                        <h3>{{ __('Media, researchers and civil society') }}</h3>
                        <p>{{ __('Reliable dates, versions and figures you can cite, with open data downloads.') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="lt-audience">
                        <i class="fa fa-university" aria-hidden="true"></i>
                        <h3>{{ __('The :body and its staff', ['body' => __($body)]) }}</h3>
                        <p>{{ __('One system to record each stage, publish versions, run public participation and meet deadlines.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="lt-about-cta">
        <div class="container">
            <div>
                <h2>{{ __('Start following the Bills that matter to you') }}</h2>
                <p>{{ __('Create a free account to follow Bills, save searches and send your comments.') }}</p>
            </div>
            <div class="lt-hero-actions">
                @guest
                    @if ($site['site']['registration_enabled'] ?? true)
                        <a href="{{ route('register') }}" class="btn btn-light"><i class="fa fa-user-plus"></i> {{ __('Create an account') }}</a>
                    @endif
                @else
                    <a href="{{ route('alerts') }}" class="btn btn-light"><i class="fa fa-bell-o"></i> {{ __('My alerts') }}</a>
                @endguest
                <a href="{{ route('contact-us') }}" class="btn btn-outline-light">{{ __('Contact us') }}</a>
            </div>
        </div>
    </section>
@endsection
