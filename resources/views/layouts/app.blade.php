<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
      x-init="$watch('darkMode', value => {
            localStorage.setItem('darkMode', value);
            document.documentElement.classList.toggle('dark', value);
        });
        document.documentElement.classList.toggle('dark', darkMode);">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-slate-950 dark:text-gray-100">
    <div class="min-h-screen">
        @include('layouts.navigation')

        {{-- Flash message --}}
        @if(session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="rounded-xl bg-green-50 border border-green-200 text-green-800 px-4 py-3 dark:bg-green-900/30 dark:border-green-800 dark:text-green-200">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @isset($header)
            <header class="bg-white/80 backdrop-blur shadow-sm dark:bg-slate-900/80 border-b border-gray-100 dark:border-slate-800">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="py-8 relative">
            {{-- background glow --}}
            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                <div class="absolute -top-24 -right-24 h-80 w-80 rounded-full bg-blue-500/10 blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-purple-500/10 blur-3xl"></div>
            </div>

            <div class="relative">
                {{ $slot }}
            </div>
        </main>

        <footer class="border-t bg-white dark:bg-slate-900 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-sm text-gray-500 dark:text-gray-400 flex justify-between">
                <span>Ironquill</span>
                <span>© {{ date('Y') }} Your Name</span>
            </div>
        </footer>
    </div>
</body>
</html>