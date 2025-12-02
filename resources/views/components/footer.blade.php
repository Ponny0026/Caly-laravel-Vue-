@php
  $startYear = 2025;
  $currentYear = date('Y');
@endphp

<footer class="mt-auto text-center cs-footer px-3 py-2">
  <h1>
    Caly300 © 
    {{ $startYear }}@if($currentYear != $startYear)-{{ $currentYear }}@endif 
    | Powered by <a href="https://link.it" target="_xxx">AAA</a>
  </h1>
</footer>

