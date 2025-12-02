@vite('resources/js/app.js')
<x-layout page="login">
    <main class="h-100 container-fluid custom-imgbg">
        <div class="justify-center items-center flex h-100">
            <div class="p-8 flex items-center justify-center">


                <div class="p-card">
                    <div class="p-card-header">
                        <img class="mb-4 mx-auto rounded w-100" src="{{ Storage::url('public/img/caly_300.png') }}"
                            alt="">
                        <h1 class="p-card-title mb-4">@lang('translations.login.title')</h1>
                    </div>

                    <div class="p-card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger w-100">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('error_message'))
                            <div class="row justify-content-center mt-3">
                                <div class="col-10">

                                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                        <div class="mx-2">
                                            {{ session('error_message') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @php
                            $cookieLocaleValue = request()->cookie('locale', 'en');
                        @endphp

                        <form action="{{ route('login') }}" method="post">
                            @csrf

                            <div class="form-floating mb-3 w-100">
                                <input type="email" name="email" id="email"
                                    class="w-100 p-inputtext form-control" placeholder="john.doe@me.com"
                                    value="{{ old('email') }}">
                                <label for="email">@lang('translations.login.email')</label>

                            </div>
                            <div class="form-floating mb-3 w-100">
                                <input type="password" name="password" id="password"
                                    class="w-100 p-inputtext form-control" placeholder="Password">
                                <label for="password">@lang('translations.login.password')</label>
                            </div>

                            <!-- Select Lingua -->
                            <div class="form-floating mb-3 w-100">
                                <select name="locale" id="locale" class="w-100 p-inputtext form-control">
                                    <option value="en" {{ $cookieLocaleValue === 'en' ? 'selected' : '' }}>
                                        English</option>
                                    <option value="it" {{ $cookieLocaleValue === 'it' ? 'selected' : '' }}>
                                        Italiano</option>
                                </select>
                                <label for="locale">@lang('translations.login.language')</label>
                            </div>

                            <a href="{{ route('password.request') }}">@lang('translations.login.forgot')</a>
                            <br><br>
                            <button type="submit" class="p-button p-button-primary w-100 caly300Loader">@lang('translations.login.submit') <i
                                    class="bi bi-box-arrow-in-right"></i>
                            </button>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .h-100 {
                height: 100%
            }


            :root {
                --primary-color: #2196f3;
                --primary-color-hover: #1976d2;
                --primary-color-text: #ffffff;

                --surface-a: #ffffff;
                --surface-b: #f8f9fa;
                --surface-c: #e9ecef;
                --surface-d: #dee2e6;
                --surface-e: #ced4da;

                --text-color: #495057;
                --text-color-secondary: #6c757d;

                --border-radius: 6px;
                --transition-duration: 0.2s;

                --font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            }

            body {
                font-family: var(--font-family);
                background-color: var(--surface-a);
                color: var(--text-color);
                margin: 0;
                padding: 0;
            }

            /* Button */
            .p-button {
                background-color: var(--primary-color);
                border: none;
                color: var(--primary-color-text);
                padding: 0.5rem 1rem;
                border-radius: var(--border-radius);
                transition: background-color var(--transition-duration);
                cursor: pointer;
                align-items: center;
                text-align: center;
                font-weight: bold;
            }

            .p-button:hover {
                background-color: var(--primary-color-hover);
            }

            .p-button:focus {
                outline: 2px solid #90caf9;
                outline-offset: 2px;
            }

            .p-button .pi {
                margin-right: 0.5rem;
            }

            /* Input */
            .p-inputtext {
                padding: 0.5rem;
                border: 1px solid var(--surface-d);
                border-radius: var(--border-radius);
                color: var(--text-color);
                transition: border-color var(--transition-duration);
            }

            .p-inputtext:focus {
                border-color: var(--primary-color);
                outline: none;
            }

            /* Card */
            .p-card {
                background: var(--surface-b);
                border: 1px solid var(--surface-d);
                border-radius: var(--border-radius);
                padding: 1rem;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            }

            .p-card .p-card-header {
                font-weight: bold;
                margin-bottom: 0.75rem;
            }

            .p-card .p-card-body {
                font-size: 0.95rem;
                color: var(--text-color);
            }

            .p-card-title {
                font-size: 1.25rem;
                font-weight: 600;
                color: var(--text-color);
                margin-bottom: 0.5rem;
                line-height: 1.4;
            }


            /*FORM*/
            :root {
                --pv-border-width: 1px;
                --pv-body-bg: var(--surface-a);
                --pv-body-color: var(--text-color);
                --pv-body-color-rgb: 73, 80, 87;
                /* equivalente a #495057 */
                --pv-border-radius: var(--border-radius);
            }

            .form-floating {
                position: relative;
            }

            .form-floating>.p-inputtext,
            .form-floating>.p-inputtext:focus {
                height: calc(3.5rem + calc(var(--pv-border-width) * 2));
                min-height: calc(3.5rem + calc(var(--pv-border-width) * 2));
                line-height: 1.25;
                padding: 1rem 0.75rem;
                background-color: var(--pv-body-bg);
                border: 1px solid var(--surface-d);
                border-radius: var(--pv-border-radius);
                color: var(--pv-body-color);
                transition: all 0.2s ease;
            }

            .form-floating>.p-inputtext::placeholder {
                color: transparent;
            }

            .form-floating>label {
                position: absolute;
                top: 0;
                left: 0;
                z-index: 2;
                height: 100%;
                padding: 1rem 0.75rem;
                overflow: hidden;
                text-align: start;
                text-overflow: ellipsis;
                white-space: nowrap;
                pointer-events: none;
                transform-origin: 0 0;
                transition: opacity 0.1s ease-in-out, transform 0.1s ease-in-out;
                color: var(--text-color-secondary);
            }

            /* Quando l’input ha focus o contiene testo */
            .form-floating>.p-inputtext:focus~label,
            .form-floating>.p-inputtext:not(:placeholder-shown)~label {
                transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
                color: var(--primary-color);
            }

            /* Etichetta sfondo (overlay effetto pulito) */
            .form-floating>.p-inputtext:focus~label::after,
            .form-floating>.p-inputtext:not(:placeholder-shown)~label::after {
                content: "";
                position: absolute;
                inset: 1rem 0.375rem;
                z-index: -1;
                height: 1.5em;
                /*background-color: var(--pv-body-bg);*/
                border-radius: var(--pv-border-radius);
            }

            /* Disabilitati */
            .form-floating> :disabled~label {
                color: #6c757d;
            }

            .form-floating> :disabled~label::after {
                background-color: var(--surface-c);
            }


            label {
                display: inline-block;
            }


            .t-center {
                text-align: center;
            }


            .custom-imgbg {
                background-image: url('{{ asset('storage/img/bg_c300_65e1b7d285d56.jpg') }}');
                background-size: cover;
                background-position: center;
            }

            .alert {
                padding: 1rem 1.25rem;
                border-radius: var(--border-radius);
                border: 1px solid transparent;
                margin-bottom: 1rem;
                font-size: 0.95rem;
                position: relative;
            }

            .alert-danger {
                background-color: #f8d7da;
                border-color: #f5c2c7;
                color: #842029;
            }
        </style>

        {{-- Cambia lingua: salva il valore nel cookie lato server e ricarica la pagina per applicare la traduzione --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const localeSelect = document.getElementById('locale');

                if (localeSelect) {
                    localeSelect.addEventListener('change', function() {
                        const selectedLocale = this.value;

                        // Reindirizza alla rotta che imposta il cookie lato server
                        window.location.href = `/set-locale/${selectedLocale}`;
                    });
                }
            });
        </script>

    </main>
</x-layout>
