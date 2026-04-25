<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventaris Kantor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white p-6 flex flex-col">
        <h1 class="text-2xl font-bold mb-8">📦 Inventaris</h1>

        <nav class="space-y-3 flex-1">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('dashboard') ? 'bg-slate-700 text-cyan-300' : '' }}">
                🏠 Dashboard
            </a>
            <a href="{{ route('barang.index') }}"
               class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('barang.*') ? 'bg-slate-700 text-cyan-300' : '' }}">
                📋 Data Barang
            </a>
            <a href="{{ route('pegawai.index') }}"
               class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('pegawai.*') ? 'bg-slate-700 text-cyan-300' : '' }}">
                👥 Data Pegawai
            </a>
        </nav>

        <div class="border-t border-slate-700 pt-4 mt-4">
            <span class="text-slate-400 text-sm">{{ auth()->user()->name ?? '' }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block text-sm text-red-400 hover:text-red-300 mt-1">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Content -->
    <main class="flex-1 p-8 overflow-auto">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

</div>

</body>
</html>
