<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col md:flex-row">
    <!-- Sidebar Navigasi Utama -->
    <aside class="w-full md:w-64 bg-slate-900 text-white flex flex-col justify-between p-5">
        <div>
            <h2 class="text-xl font-bold tracking-wide mb-1">🧺 LaundryApp</h2>
            <p class="text-xs text-slate-400 mb-6 uppercase">Role: {{ auth()->user()->role }}</p>
            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
                    Rekap Transaksi Laundry
                </a>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('layanan.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('layanan.*') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
                    Data Layanan
                </a>
                @endif
            </nav>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-6">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-slate-800 rounded-lg">
                Keluar (Logout)
            </button>
        </form>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-6 md:p-8">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>