@if ($errors->any())
<div class="bg-red-100 p-3 mb-4">
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
</div>
@endif
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pegawai</label>
    <input type="text" name="nama_pegawai"
           value="{{ old('nama_pegawai', $pegawai->nama_pegawai ?? '') }}"
           class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_pegawai') border-red-500 @enderror">
    @error('nama_pegawai')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
    <input type="text" name="nip"
           value="{{ old('nip', $pegawai->nip ?? '') }}"
           class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nip') border-red-500 @enderror">
    @error('nip')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
    <input type="text" name="jabatan"
           value="{{ old('jabatan', $pegawai->jabatan ?? '') }}"
           class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('jabatan') border-red-500 @enderror">
    @error('jabatan')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Departemen</label>
    <input type="text" name="departemen"
           value="{{ old('departemen', $pegawai->departemen ?? '') }}"
           class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('departemen') border-red-500 @enderror">
    @error('departemen')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
    <input type="text" name="no_hp"
           value="{{ old('no_hp', $pegawai->no_hp ?? '') }}"
           class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('no_hp') border-red-500 @enderror">
    @error('no_hp')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label>Alamat</label>
    <input type="text" name="alamat"
        value="{{ old('alamat', $pegawai->alamat ?? '') }}"
        class="w-full border p-2 rounded">
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Status Pegawai</label>
    <select name="status"
        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror">

        <option value="Aktif" {{ old('status', $pegawai->status ?? '') == 'Aktif' ? 'selected' : '' }}>
            Aktif
        </option>

        <option value="Nonaktif" {{ old('status', $pegawai->status ?? '') == 'Nonaktif' ? 'selected' : '' }}>
            Nonaktif
        </option>
    </select>

    @error('status')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
