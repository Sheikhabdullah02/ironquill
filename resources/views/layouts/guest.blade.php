<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 px-4">
    {{-- background blobs --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-blue-600/20 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-purple-600/20 blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-4xl grid md:grid-cols-2 overflow-hidden rounded-2xl shadow-2xl">
        {{-- Left: form --}}
        <div class="bg-white p-8 md:p-10">
            <a href="{{ route('posts.index') }}" class="text-lg font-bold text-gray-900">
                Ironquill
            </a>
            <p class="text-sm text-gray-500 mt-1 mb-6">Sign in to manage posts securely.</p>

            {{ $slot }}
        </div>

        {{-- Right: branding --}}
        <div class="hidden md:flex flex-col justify-between p-10 text-white bg-gradient-to-br from-gray-900 to-gray-700">
            <div>
                <h2 class="text-2xl font-bold">Modern & Secure</h2>
                <p class="mt-3 text-white/80">
                    CSRF, validation, ORM, and access control.
                </p>
                <div class="mt-6 space-y-2 text-sm text-white/80">
                    <div>• SQL injection resistant</div>
                    <div>• XSS mitigated by escaping</div>
                    <div>• CSRF protected forms</div>
                    <div>• Ownership checks for edits/deletes</div>
                </div>
            </div>

            <div class="text-xs text-white/60">© {{ date('Y') }} Ironquill</div>
        </div>
    </div>
</div>

</body>
</html>