 <!-- Footer Bottom -->
 <footer class="footer footer-bottom section section-sm">
     <!-- Container Start -->
     <div class="container">
         <div class="row">
             <div class="col-lg-6 text-center text-lg-left mb-3 mb-lg-0">
                 <img src="{{ ($site['logos']['custom'] ?? false) ? $site['logos']['logo_white'] : asset('images/logos/legitrack-logo-white.png') }}" alt="{{ $legislature['name'] ?? 'LegiTrack' }}" class="footer-logo">
                 <!-- Copyright -->
                 <div class="copyright">
                     <p>Copyright &copy;
                         <script>
                             var CurrentYear = new Date().getFullYear()
                             document.write(CurrentYear)
                         </script>. Designed & Developed by <a href="https://mulan.co.ke">Mulan Technologies</a>
                         | <a href="{{ route('privacy-policy') }}">Privacy Policy</a>
                     </p>
                 </div>
             </div>
             <div class="col-lg-6">
                 <!-- Social Icons -->
                 @include('partials.site_social', ['class' => 'social-media-icons text-center text-lg-right'])
             </div>
         </div>
     </div>
     <!-- Container End -->
     <!-- To Top -->
     <div class="scroll-top-to">
         <i class="fa fa-angle-up"></i>
     </div>
 </footer>
