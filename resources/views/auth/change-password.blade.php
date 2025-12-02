<x-layouts.single-page>
    <div class="flex flex-column align-items-center justify-content-center min-h-screen px-4">
        <div class="w-full sm:w-30rem shadow-2 border-round p-4 bg-white">
            <h2 class="text-center mb-4">Cambia la tua password</h2>

            <form method="POST" action="{{ route('password.change.submit') }}" class="flex flex-column gap-3">
                @csrf

                <div>
                    <label for="password" class="block mb-2 font-medium">Nuova password</label>
                    <input type="password" name="password" id="password" class="w-full p-inputtext" required />
                    @error('password')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block mb-2 font-medium">Conferma nuova password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="w-full p-inputtext" required />
                </div>

                <button type="submit" class="p-button p-component w-full justify-content-center">
                    <span class="p-button-label">Aggiorna Password</span>
                </button>
            </form>
        </div>
    </div>
</x-layouts.single-page>
