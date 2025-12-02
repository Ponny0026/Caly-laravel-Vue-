<!-- resources/views/auth/passwords/reset.blade.php -->
<x-layout page="password-reset">
  <form method="POST" action="{{ route('password.update') }}">
      @csrf

      <input type="hidden" name="token" value="{{ $token }}">

      <div class="form-floating mb-3">
          <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" required autofocus>
          <label for="email">Email</label>
      </div>

      <div class="form-floating mb-3">
          <input type="password" name="password" class="form-control" id="password" placeholder="Nuova Password" required>
          <label for="password">Nuova Password</label>
      </div>

      <div class="form-floating mb-3">
          <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Conferma Password" required>
          <label for="password_confirmation">Conferma Password</label>
      </div>

      <button type="submit" class="btn btn-primary w-100">
          Resetta la Password
      </button>
  </form>
</x-layout>
