<nav class="border-primary">
  <!-- logout form invisibile da invocare via JS -->
  <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
    @csrf
  </form>

  <div id="topbar">
    <topbar-component></topbar-component>
  </div>

</nav>
