@extends('layouts.app')
@section('content')

<div class="mb-6">
    <a href="{{ route('pegawai.index') }}"
       class="text-slate-500 hover:text-slate-700 text-sm">
       ← Kembali
    </a>

    <h2 class="text-3xl font-bold text-slate-800 mt-2">
        Tambah Pegawai
    </h2>
</div>

<div class="bg-white p-6 rounded-2xl shadow max-w-2xl">
    <form action="{{ route('pegawai.store') }}" method="POST" class="space-y-4">
        @csrf

        @include('pegawai.form')

        <div class="flex gap-3 pt-2">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl transition">
                💾 Simpan
            </button>

            <a href="{{ route('pegawai.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-xl transition">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
