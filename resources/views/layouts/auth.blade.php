<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $title ?? 'Keamanan Akun' }} - fafakomputer.</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md my-6">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden">
            <div class="bg-[#0A1120] px-8 py-6 text-center relative overflow-hidden">
                <div class="pointer-events-none absolute -top-12 left-1/2 -translate-x-1/2 w-56 h-24 bg-[#1D4ED8]/30 blur-2xl rounded-full"></div>
                <div class="relative z-10">
                    <span class="text-2xl font-extrabold tracking-tight text-white inline-flex items-center">
                        <span>fafakomputer</span><span class="text-[#3B82F6]">.</span>
                    </span>
                    <p class="text-xs text-slate-400 mt-1 font-medium">{{ $subtitle ?? 'Keamanan Akun' }}</p>
                </div>
            </div>

            <div class="p-8">
                @if ($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700 font-medium" role="alert">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-700 font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
