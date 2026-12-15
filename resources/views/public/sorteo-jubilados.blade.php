<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Registro Sorteo Jubilados y Pensionados — {{ config('app.name', 'Sección 8') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/c19500af63.js" crossorigin="anonymous"></script>

    <!-- Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 min-h-screen flex flex-col">
    <!-- Barra superior pública -->
    <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-sm shrink-0">
                    <i class="fa-solid fa-ticket text-lg"></i>
                </span>
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white leading-tight">
                        SNTSS Sección VIII Chihuahua
                    </h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Registro Directo — Sorteo de Jubilados y Pensionados
                    </p>
                </div>
            </div>

            <a
                href="{{ route('login') }}"
                class="text-xs font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 whitespace-nowrap"
            >
                <i class="fa-solid fa-right-to-bracket mr-1"></i>Iniciar sesión
            </a>
        </div>
    </header>

    <!-- Contenido principal -->
    <main class="flex-1 py-8 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto">
            @livewire('user.sorteo-jubilados-form', ['isPublic' => true])
        </div>
    </main>

    <!-- Pie -->
    <footer class="py-4 text-center text-xs text-gray-500 dark:text-gray-400">
        SNTSS Sección VIII Chihuahua &bull; Registro oficial para el Sorteo de Jubilados y Pensionados
    </footer>

    @livewireScripts
</body>

</html>
