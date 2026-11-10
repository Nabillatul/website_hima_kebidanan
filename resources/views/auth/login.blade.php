<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | HIMA Kebidanan UPTT</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hima.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            navy: {
                                900: '#1e2266', 950: '#0f1240', DEFAULT: '#1e2266',
                            },
                            pink: {
                                DEFAULT: '#e91e8c', 400: '#ff53b3',
                            },
                            cream: '#FFF8F0',
                        }
                    }
                }
            }
        </script>
        <script src="https://unpkg.com/lucide@latest"></script>
    @endif

    <style>
        .btn-navy { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background-color: #1e2266; color: white; font-weight: 600; border-radius: 0.75rem; transition: all 0.2s; }
        .btn-navy:hover { background-color: #2b31a7; }
    </style>
</head>
<body class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 min-h-screen flex items-center justify-center p-4">

    <!-- Card Login -->
    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl p-8 sm:p-10 relative overflow-hidden">
        <!-- Top decorative ribbon -->
        <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-pink via-pink-400 to-navy"></div>

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center gap-3 mb-4">
                <img src="{{ asset('images/logo-hima.png') }}" alt="Logo HIMA" class="h-14 w-14 object-contain">
                <img src="{{ asset('images/logo-vibidan.png') }}" alt="Logo Vibidan" class="h-14 w-14 object-contain">
            </div>
            <h1 class="text-2xl font-bold text-navy">Masuk Panel Admin</h1>
            <p class="text-xs text-gray-500 mt-1">Divisi Kominfo &bull; HIMA Kebidanan UPTT</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                <p class="font-semibold mb-1">Gagal masuk:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wider">Email Admin</label>
                <div class="relative">
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="admin@hima-kebidanan.test"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-2 focus:ring-navy/20 text-sm outline-none transition-all">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wider">Kata Sandi</label>
                <div class="relative">
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-2 focus:ring-navy/20 text-sm outline-none transition-all">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer text-gray-600">
                    <input type="checkbox" name="remember" class="rounded text-navy focus:ring-navy/20">
                    <span>Ingat saya di perangkat ini</span>
                </label>
            </div>

            <button type="submit" class="btn-navy w-full justify-center py-3 rounded-xl text-sm font-semibold shadow-lg shadow-navy/20">
                Masuk ke Panel
            </button>
        </form>

        <div class="mt-8 text-center border-t border-gray-100 pt-6">
            <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-navy transition-colors font-medium">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Website Utama</span>
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) { lucide.createIcons(); }
        });
    </script>
</body>
</html>
