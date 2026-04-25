@extends('layouts.app')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-slate-800">Data Pegawai</h2>
    <a href="{{ route('pegawai.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl transition">
        + Tambah Pegawai
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded-lg mb-4">
        ✅ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 p-3 rounded-lg mb-4">
        ❌ {{ session('error') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow overflow-hidden">
    @if($pegawai->isEmpty())
        <div class="text-center py-12 text-gray-400">
            <p class="text-lg">Belum ada data pegawai.</p>
            <a href="{{ route('pegawai.create') }}" class="text-blue-500 hover:underline">
                Tambah sekarang
            </a>
        </div>
    @else
        <table class="w-full text-sm">
            <thead class="bg-slate-800 text-white">
                <tr>
                    <th class="p-3 text-left">No</th>
                    <th class="p-3 text-left">Nama Pegawai</th>
                    <th class="p-3 text-left">Jabatan</th>
                    <th class="p-3 text-left">No HP</th>
                    <th class="p-3 text-left">Alamat</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pegawai as $item)
                <tr class="border-b hover:bg-slate-50">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3 font-medium">{{ $item->nama_pegawai }}</td>
                    <td class="p-3">{{ $item->jabatan }}</td>
                    <td class="p-3">{{ $item->no_hp }}</td>
                    <td class="p-3">{{ $item->alamat }}</td>
                    <td class="p-3 text-center space-x-2">
                        <a href="{{ route('pegawai.edit', $item->id) }}"
                           class="inline-block bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg text-xs">
                            ✏️ Edit
                        </a>

                        <form action="{{ route('pegawai.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus data {{ $item->nama_pegawai }}?')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-xs">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
