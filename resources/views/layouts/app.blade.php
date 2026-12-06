<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rubrik Penilaian Seminar PKL SMK')</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">

    <header class="bg-emerald-700 text-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-4 flex flex-wrap gap-3 items-center justify-between">
            <a href="{{ route('penilaian.create') }}" class="font-bold text-lg">
                Rubrik PKL SMK
            </a>

            <nav class="flex gap-4 text-sm">
                <a href="{{ route('rubrik.index') }}" class="hover:underline">
                    Rubrik
                </a>

                <a href="{{ route('penilaian.create') }}" class="hover:underline">
                    Input Nilai
                </a>

                <a href="{{ route('rekap.index') }}" class="hover:underline">
                    Rekap
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-8">
        @yield('content')
    </main>

</body>
</html>