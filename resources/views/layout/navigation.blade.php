<x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
Dashboard
</x-nav-link>

<x-nav-link :href="route('barang.index')" :active="request()->routeIs('barang.*')">
Data Barang
</x-nav-link>

<x-nav-link :href="route('pegawai.index')" :active="request()->routeIs('pegawai.*')">
Data Pegawai
</x-nav-link>
