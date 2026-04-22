<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang</label>
    <input type="text" name="nama_barang"
           value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
           class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_barang') border-red-500 @enderror">
    @error('nama_barang')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Barang</label>
    <input type="text" name="kode_barang"
           value="{{ old('kode_barang', $barang->kode_barang ?? '') }}"
           class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('kode_barang') border-red-500 @enderror">
    @error('kode_barang')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
    <input type="text" name="kategori"
           value="{{ old('kategori', $barang->kategori ?? '') }}"
           class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('kategori') border-red-500 @enderror">
    @error('kategori')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
    <input type="number" name="jumlah" min="0"
           value="{{ old('jumlah', $barang->jumlah ?? '') }}"
           class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('jumlah') border-red-500 @enderror">
    @error('jumlah')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
    <select name="kondisi"
            class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('kondisi') border-red-500 @enderror">
        <option value="Baik"   {{ old('kondisi', $barang->kondisi ?? '') == 'Baik'  ? 'selected' : '' }}>Baik</option>
        <option value="Rusak"  {{ old('kondisi', $barang->kondisi ?? '') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
    </select>
    @error('kondisi')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
