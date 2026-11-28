<!DOCTYPE html>
<html lang="en">
@include('partials.head')
<body>
  
  @include('partials.nav')

  <main id="main">
    @yield('content')
  </main>

  @include('partials.footer')

  @include('partials.whatsapp')

  @include('partials.noscript')

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

  <script src="{{ asset('js/index.js') }}"></script>
  
  @stack('child-scripts')
</body>
</html>