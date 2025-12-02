<x-layout>

  <div id="app" data-locale="{{ Auth::user()->locale ?? request()->cookie('locale', 'en') }}">
    <user-management></user-management>
  </div>

</x-layout>