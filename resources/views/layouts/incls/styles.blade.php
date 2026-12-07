  <link href="{{ asset('plugins/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('plugins/bootstrap/bootstrap-slider.css') }}" rel="stylesheet">
  <link href="{{ asset('plugins/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
  <link href="{{ asset('plugins/slick/slick.css') }}" rel="stylesheet">
  <link href="{{ asset('plugins/slick/slick-theme.css') }}" rel="stylesheet">
  <link href="{{ asset('plugins/select2/css/select2.min.css') }}" rel="stylesheet">
  <link href="{{ versioned_asset('css/style.css') }}" rel="stylesheet">
  <link href="{{ versioned_asset('css/custom.css') }}" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="{{ versioned_asset('css/legitrack-theme.css') }}" rel="stylesheet">
  @if (!empty($site['logos']['favicon']))
      <link rel="icon" href="{{ $site['logos']['favicon'] }}">
      <link rel="apple-touch-icon" href="{{ $site['logos']['favicon'] }}">
  @else
      <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
      <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
      <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
  @endif
  @include('partials.site_brand_colors')
  @stack('styles')
