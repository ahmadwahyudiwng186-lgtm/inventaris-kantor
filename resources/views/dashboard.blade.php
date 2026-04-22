@extends('layouts.app')
@section('content')

<h2 class="text-3xl font-bold text-slate-800 mb-6">Dashboard Inventaris</h2>

<div class="grid md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-blue-500">
        <p class="text-gray-500 text-sm uppercase tracking-wide">Total Barang</p>
        <h3 class="text-4xl font-bold text-slate-800 mt-1">{{ $totalBarang }}</h3>
    </div>
    <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-green-500">
        <p class="text-gray-500 text-sm uppercase tracking-wide">Kondisi Baik</p>
        <h3 class="text-4xl font-bold text-green-600 mt-1">{{ $barangBaik }}</h3>
    </div>
    <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-red-500">
        <p class="text-gray-500 text-sm uppercase tracking-wide">Rusak</p>
        <h3 class="text-4xl font-bold text-red-600 mt-1">{{ $barangRusak }}</h3>
    </div>
</div>

<div class="bg-white rounded-2xl shadow p-6">
    <h3 class="text-lg font-semibold mb-4 text-slate-700">Akses Cepat</h3>
    <div class="flex gap-4">
        <a href="{{ route('barang.index') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl transition">
            📋 Lihat Data Barang
        </a>
        <a href="{{ route('barang.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl transition">
            + Tambah Barang
        </a>
    </div>
</div>

@endsection
