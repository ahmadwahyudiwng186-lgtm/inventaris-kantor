@extends('layouts.app')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-slate-800">Data Barang</h2>
    <a href="{{ route('barang.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl transition">
        + Tambah Barang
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
    @if($barang->isEmpty())
        <div class="text-center py-12 text-gray-400">
            <p class="text-lg">Belum ada data barang.</p>
            <a href="{{ route('barang.create') }}" class="text-blue-500 hover:underline">Tambah sekarang</a>
        </div>
    @else
        <table class="w-full text-sm">
            <thead class="bg-slate-800 text-white">
                <tr>
                    <th class="p-3 text-left">No</th>
                    <th class="p-3 text-left">Nama Barang</th>
                    <th class="p-3 text-left">Kode</th>
                    <th class="p-3 text-left">Kategori</th>
                    <th class="p-3 text-center">Jumlah</th>
                    <th class="p-3 text-center">Kondisi</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barang as $item)
                <tr class="border-b hover:bg-slate-50">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3 font-medium">{{ $item->nama_barang }}</td>
                    <td class="p-3">{{ $item->kode_barang }}</td>
                    <td class="p-3">{{ $item->kategori }}</td>
                    <td class="p-3 text-center">{{ $item->jumlah }}</td>
                    <td class="p-3 text-center">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $item->kondisi === 'Baik' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $item->kondisi }}
                        </span>
                    </td>
                    <td class="p-3 text-center space-x-2">
                        <a href="{{ route('barang.edit', $item->id) }}"
                           class="inline-block bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg text-xs">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('barang.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus data {{ $item->nama_barang }}?')"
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
