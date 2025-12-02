<!-- resources/views/auth/passwords/email.blade.php -->
<x-layout page="password-reset-request">
  <form method="POST" action="{{ route('password.email') }}">
      @csrf

      <div class="form-floating mb-3">
          <input type="email" name="email" class="form-control" id="email" placeholder="email@example.com" value="{{ old('email') }}" required autofocus>
          <label for="email">Email</label>
      </div>

      @if (session('status'))
          <div class="alert alert-success">
              {{ session('status') }}
          </div>
      @endif

      <button type="submit" class="btn btn-primary w-100">
          Invia Link di Reset
      </button>
  </form>
</x-layout>
