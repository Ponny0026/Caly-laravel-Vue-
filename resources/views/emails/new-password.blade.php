<div style="font-family: Arial, sans-serif; font-size: 16px; color: #333;">
    <p>Ciao <strong>{{ $user->name ?? 'Utente' }}</strong>,</p>

    @if ($mode === 'creation')
        <p>Benvenuto! Le tue credenziali di accesso sono le seguenti:</p>
        <p><strong>Password temporanea:</strong></p>
        <p style="font-size: 28px; font-weight: bold; color: #2c3e50; letter-spacing: 2px;">
          {{ $password }}
        </p>
    @else
        <p>La tua password è stata resettata.</p>
        <p><strong>Nuova password temporanea:</strong></p> 
        <p style="font-size: 28px; font-weight: bold; color: #2c3e50; letter-spacing: 2px;">
          {{ $password }}
        </p>
    @endif

    <p style="margin-top: 30px;">
        Al primo accesso ti verrà chiesto di cambiare la password.
    </p>

    <p style="color: #888; font-size: 12px; margin-top: 40px;">
        Caly 300 - Sistema di autenticazione
    </p>
</div>
