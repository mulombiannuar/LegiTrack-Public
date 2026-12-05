 <header>
     <div class="container">
         <div class="row">
             <div class="col-md-12">
                 <nav class="navbar navbar-expand-lg navbar-light navigation">
                     <a class="navbar-brand" href="{{ route('home') }}">
                         <img src="{{ ($site['logos']['custom'] ?? false) ? $site['logos']['logo'] : asset('images/logos/legitrack-logo.png') }}"
                             alt="{{ $legislature['name'] ?? 'LegiTrack' }}" class="brand-logo">
                     </a>
                     <button class="navbar-toggler" type="button" data-toggle="collapse"
                         data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                         aria-expanded="false" aria-label="Toggle navigation">
                         <span class="navbar-toggler-icon"></span>
                     </button>
                     <div class="collapse navbar-collapse" id="navbarSupportedContent">
                         <ul class="navbar-nav ml-auto main-nav ">
                             <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                                 <a class="nav-link" href="{{ route('home') }}">{{ __('Home') }}</a>
                             </li>
                             <li class="nav-item {{ request()->routeIs('about-us') ? 'active' : '' }}">
                                 <a class="nav-link" href="{{ route('about-us') }}">{{ __('About Us') }}</a>
                             </li>
                             <li class="nav-item dropdown dropdown-slide {{ request()->routeIs('search', 'sponsor-bills', 'get-bill-details', 'bill-version', 'bill-compare', 'tracker', 'calendar', 'statistics', 'committees', 'committee', 'member') ? 'active' : '' }}">
                                 <a class="nav-link dropdown-toggle" href="{{ route('search') }}" data-toggle="dropdown"
                                     aria-haspopup="true" aria-expanded="false">
                                     {{ __('Bills') }} <span><i class="fa fa-angle-down"></i></span>
                                 </a>
                                 <ul class="dropdown-menu">
                                     <li><a class="dropdown-item" href="{{ route('search') }}">{{ __('All Bills') }}</a></li>
                                     <li><a class="dropdown-item" href="{{ route('tracker') }}">{{ __('Bill tracker') }}</a></li>
                                     <li><a class="dropdown-item" href="{{ route('calendar') }}">{{ __('Calendar') }}</a></li>
                                     <li><a class="dropdown-item" href="{{ route('committees') }}">{{ __('Committees') }}</a></li>
                                     <li><a class="dropdown-item" href="{{ route('statistics') }}">{{ __('Statistics') }}</a></li>
                                 </ul>
                             </li>
                             <li class="nav-item dropdown dropdown-slide {{ request()->routeIs('media', 'get-media', 'downloads', 'get-download') ? 'active' : '' }}">
                                 <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown"
                                     aria-haspopup="true" aria-expanded="false">
                                     {{ __('Media') }} <span><i class="fa fa-angle-down"></i></span>
                                 </a>
                                 <ul class="dropdown-menu">
                                     <li><a class="dropdown-item" href="{{ route('media') }}">{{ __('News & Publications') }}</a>
                                     </li>
                                     <li><a class="dropdown-item" href="{{ route('downloads') }}">{{ __('Downloads') }}</a></li>
                                 </ul>
                             </li>
                             <li class="nav-item {{ request()->routeIs('contact-us') ? 'active' : '' }}">
                                 <a class="nav-link" href="{{ route('contact-us') }}">{{ __('Contact Us') }}</a>
                             </li>
                         </ul>
                         <ul class="navbar-nav ml-auto mt-10">
                             <li class="nav-item lt-lang" aria-label="{{ __('Language') }}">
                                 @if (app()->getLocale() === 'sw')
                                     <a class="nav-link" href="{{ route('language', 'en') }}" lang="en" hreflang="en">English</a>
                                 @else
                                     <a class="nav-link" href="{{ route('language', 'sw') }}" lang="sw" hreflang="sw">Kiswahili</a>
                                 @endif
                             </li>
                             @auth
                                 <li class="nav-item {{ request()->routeIs('alerts') ? 'active' : '' }}">
                                     <a class="nav-link" href="{{ route('alerts') }}"><i class="fa fa-bell-o"></i> {{ __('My alerts') }}</a>
                                 </li>
                                 @if (in_array(session('role'), [1, 2]))
                                     <li class="nav-item">
                                         <a class="nav-link login-button" target="_blank" href="/logs"><i
                                                 class="fa fa-history"></i> Logs</a>
                                     </li>
                                 @endif
                                 <li class="nav-item">
                                     <a class="nav-link logout-button" href="{{ route('logout') }}"
                                         onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                             class="fa fa-sign-out"></i> {{ __('Logout') }}</a>
                                 </li>
                                 <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                     style="display: none;">
                                     @csrf
                                 </form>
                             @else
                                 <li class="nav-item">
                                     <a class="nav-link login-button"
                                         href="{{ route('login', ['next' => request()->path()]) }}"><i
                                             class="fa fa-sign-in"></i> {{ __('Login') }}</a>
                                 </li>
                                 @if ($site['site']['registration_enabled'] ?? true)
                                     <li class="nav-item">
                                         <a class="nav-link text-white add-button"
                                             href="{{ route('register', ['next' => request()->path()]) }}"><i
                                                 class="fa fa-user-plus"></i> {{ __('Register') }}</a>
                                     </li>
                                 @endif
                             @endauth
                         </ul>
                     </div>
                 </nav>
             </div>
         </div>
     </div>
 </header>
 @if (!empty($site['site']['notice']))
     {{-- Notice banner (LegiTrack System Settings > Public Website) --}}
     <div class="lt-site-notice" role="status">
         <div class="container"><i class="fa fa-info-circle" aria-hidden="true"></i> {{ $site['site']['notice'] }}</div>
     </div>
 @endif
