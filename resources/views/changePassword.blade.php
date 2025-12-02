{{-- resources/views/changePassword.blade.php --}}
<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <title>Cambio Password</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <style>
        .imgChangePsw {
            width: 100%;
            height: 100vh;
            background-image: url('{{ asset('storage/img/bg_c300_65e1b7d285d56.jpg') }}');
            background-size: cover;
            background-position: center;
        }
    </style>
    <body class="imgChangePsw">
    <div id="app" class="flex align-items-center justify-content-center min-h-screen p-3">
        <div class="w-full sm:w-30rem p-4 bg-white rounded-xl shadow-2">
            <password-form />
        </div>
    </div>
</body>

</html>
