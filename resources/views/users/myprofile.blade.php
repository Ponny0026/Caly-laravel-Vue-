<x-layout page="myprofile">

  <div id="app">
    <myprofile-component></myprofile-component>
  </div>

  <div class="px-3 py-2" id="2fa-div" style="display:none;">
    @if ($user->enabled_two_factor==0)
    <div style="" class="p-message p-component p-message-error p-message-outlined" role="alert" aria-live="assertive" aria-atomic="true" data-p="error" data-pc-name="message" pc0_13="" data-pc-section="root">
      <div class="p-message-content" data-p="error" data-pc-section="content">
        <div class="p-message-text grid gap-2" data-p="error" data-pc-section="text">
            <div class="col-12">
              Nessun metodo di Autenticazione a Due Fattori attivato!
            </div>
            <div class="col-4">
              <button class="p-button p-button-info" type="button" onclick="openConfirmPasswordModal('otp')">Attiva tramite OTP via Email</button>
            </div>
            <div class="col-4">
              <button class="p-button p-button-info" type="button" onclick="openConfirmPasswordModal('2fa')">Attiva tramite App Authenticator</button>
            </div>
        </div>
      </div>
    </div>
    @elseif ($user->enabled_two_factor==1)
    <div style="" class="p-message p-component p-message-info p-message-outlined" role="alert" aria-live="assertive" aria-atomic="true" data-p="info" data-pc-name="message" pc0_13="" data-pc-section="root">
      <div class="p-message-content" data-p="info" data-pc-section="content">
        <div class="p-message-text grid gap-2" data-p="info" data-pc-section="text">
          <div class="col-12">
            Autenticazione a Due Fattori tramite OTP via Email attivata!<br>
          </div>
          <div class="col-12">
            <button class="p-button p-button-info" type="button" onclick="openConfirmPasswordModal('2fa')">Attiva l'Autenticazione a Due Fattori tramite App Authenticator</button>
          </div>
        </div>
      </div>
    </div>
    @elseif ($user->enabled_two_factor==2 && auth()->user()->two_factor_secret)
    <div style="" class="p-message p-component p-message-info p-message-outlined" role="alert" aria-live="assertive" aria-atomic="true" data-p="info" data-pc-name="message" pc0_13="" data-pc-section="root">
      <div class="p-message-content" data-p="info" data-pc-section="content">
        <div class="p-message-text grid gap-2" data-p="info" data-pc-section="text">
          <div class="col-12">
            Autenticazione a Due Fattori tramite app Authenticator attivata!<br>
            Scannerizza il seguente QR con la tua App di autenticazione preferita:
          </div>
          <div class="col-12">
            {!! auth()->user()->twoFactorQrCodeSvg() !!}
            {!!  decrypt(auth()->user()->two_factor_secret) !!}
          </div>
        </div>
      </div>
    </div>
    @endif
  </div>
</x-layout>
