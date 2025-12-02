<!DOCTYPE html>
<html lang="en" class="my-app-light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  {{-- CSP è gestita da Nginx --}}
  <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
  <title>Caly300</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col cs-bg" data-loader>

  {{-- Div che dovrà contenere il loader Globale --}}
  <div id="vue-global-loader">
    {{-- Il contenuto viene inserito da GlobalLoader.vue --}}
  </div>

  <div class="flex-grow">
    @auth
    @if (!session('2fa:user:id'))
      <x-navbar></x-navbar> 
    @endif
    @endauth
    
    <div class="{{ auth()->check() && !session('2fa:user:id') ? 'main-content' : '' }}">
      {{ $slot }}
    </div>
    
  </div>
    @auth
    @if (!session('2fa:user:id'))
      <x-footer></x-footer>   
    @endif 
    @endauth

    <script>
      window.user = @json($user);
    </script>



</body>
</html>