<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Kantor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white p-6">
        <h1 class="text-2xl font-bold mb-8">Inventaris</h1>

        <nav class="space-y-3">
            <a href="{{ route('dashboard') }}" class="block hover:text-cyan-300">
                Dashboard
            </a>

            <a href="{{ route('barang.index') }}" class="block hover:text-cyan-300">
                Data Barang
            </a>
            <a href="{{ route('pegawai.index') }}" class="block hover:text-cyan-300">
                Data Pegawai
            </a>
        </nav>
    </aside>

    <!-- Content -->
    <main class="flex-1 p-8">
        @yield('content')
    </main>

</div>

</body>
</html>
