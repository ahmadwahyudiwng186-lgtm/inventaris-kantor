@extends('layouts.app')
@section('content')

<div class="mb-6">
    <a href="{{ route('pegawai.index') }}"
       class="text-slate-500 hover:text-slate-700 text-sm">
       ← Kembali
    </a>

    <h2 class="text-3xl font-bold text-slate-800 mt-2">
        Edit Pegawai
    </h2>
</div>

<div class="bg-white p-6 rounded-2xl shadow max-w-2xl">
    <form action="{{ route('pegawai.update', $pegawai->id) }}"
          method="POST"
          class="space-y-4">

        @csrf
        @method('PUT')

        @include('pegawai.form')

        <div class="flex gap-3 pt-2">
            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-xl transition">
                💾 Update
            </button>

            <a href="{{ route('pegawai.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-xl transition">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
