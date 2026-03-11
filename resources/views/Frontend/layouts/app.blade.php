<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'My Website')</title>
  <link rel="stylesheet" href="{{ asset('frontend/style.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Tagesschrift&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  
  @stack('styles')
</head>
<body>

    @include('Frontend.layouts.partials.header')
    <main>
      @yield('content')
    </main>

    @include('Frontend.layouts.partials.login-modal')

    @include('Frontend.layouts.partials.footer')


    @if(isset($rooms) || isset($room) || isset($booking))
        @include('Frontend.layouts.partials.booking-offcanvas')
    @endif


    @include('Frontend.layouts.partials.fixedbookingbutton')
    
    <script src="{{ asset('frontend/main.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</body>
</html>
