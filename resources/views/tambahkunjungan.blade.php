<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mantap.css') }}">
    <title>Tambah Kunjungan</title>
</head>
<body>
    @include('navbar')
    <div class="form-page">
        <a href="{{ route('kunjungan.index') }}">Kembali</a>

        <h1>Tambah Kunjungan</h1>

        <form action="{{ route('kunjungan.store') }}" method="POST">
            @csrf

            <label for="siswa_id">Nama Siswa</label>
            <select id="siswa_id" name="siswa_id">
                <option value="">Pilih Siswa</option>
                @foreach ($siswas as $siswa)
                    <option value="{{ $siswa->id }}" {{ (string) old('siswa_id') === (string) $siswa->id ? 'selected' : '' }}>{{ $siswa->nama }}</option>
                @endforeach
            </select>

            @error('siswa_id')
                <p class="error-message">{{ $message }}</p>
            @enderror

            <label for="obat_id">Nama Obat</label>
            <select id="obat_id" name="obat_id">
                <option value="">Pilih Obat</option>
                @foreach ($obats as $obat)
                    <option value="{{ $obat->id }}" {{ (string) old('obat_id') === (string) $obat->id ? 'selected' : '' }} {{ $obat->jumlah_stok < 1 ? 'disabled' : '' }}>
                        {{ $obat->nama_obat }} (Stok: {{ $obat->jumlah_stok }})
                    </option>
                @endforeach
            </select>

            @error('obat_id')
                <p class="error-message">{{ $message }}</p>
            @enderror

            <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
            <input id="tanggal_kunjungan" type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan') }}" required>

            @error('tanggal_kunjungan')
                <p class="error-message">{{ $message }}</p>
            @enderror

            <label for="keluhan">Keluhan</label>
            <textarea id="keluhan" name="keluhan" required>{{ old('keluhan') }}</textarea>

            @error('keluhan')
                <p class="error-message">{{ $message }}</p>
            @enderror

            <label for="jumlah_obat">Jumlah Obat</label>
            <input id="jumlah_obat" type="number" name="jumlah_obat" value="{{ old('jumlah_obat') }}" min="1" required>
            @error('jumlah_obat')
                <p class="error-message">{{ $message }}</p>
            @enderror

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>