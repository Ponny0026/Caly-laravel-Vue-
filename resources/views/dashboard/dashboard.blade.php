<x-layout page="dashboard">

  <div id="app" data-locale="{{ Auth::user()->locale ?? request()->cookie('locale', 'en') }}">
    <test-component></test-component>
  </div>
  
</x-layout>
