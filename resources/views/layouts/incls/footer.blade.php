 <!-- Footer Bottom -->
 <footer class="footer footer-bottom section section-sm">
     <!-- Container Start -->
     <div class="container">
         <div class="footer-top">
             <div class="footer-brand">
                 <img src="{{ ($site['logos']['custom'] ?? false) ? $site['logos']['logo_white'] : asset('images/logos/legitrack-logo-white.png') }}" alt="{{ $legislature['name'] ?? 'LegiTrack' }}" class="footer-logo">
                 <p class="footer-tagline">Follow Bills through Parliament and have your say on them.</p>
             </div>
             @include('partials.site_social', ['class' => 'social-media-icons footer-social'])
         </div>

         <div class="footer-legal">
             <p class="copyright">&copy; {{ date('Y') }} LegiTrack. Designed &amp; developed by
                 <a href="https://mulan.co.ke">Mulan Technologies</a>.</p>
             <nav aria-label="Footer">
                 <ul class="footer-links">
                     <li><a href="{{ route('about-us') }}">About</a></li>
                     <li><a href="{{ route('contact-us') }}">Contact</a></li>
                     <li><a href="{{ route('privacy-policy') }}"
                             @if (request()->routeIs('privacy-policy')) aria-current="page" @endif>Privacy Policy</a></li>
                 </ul>
             </nav>
         </div>
     </div>
     <!-- Container End -->
     <!-- To Top -->
     <div class="scroll-top-to">
         <i class="fa fa-angle-up"></i>
     </div>
 </footer>
