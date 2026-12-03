<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="{{ asset('css/mantap.css') }}">
</head>
<body>
    @include('navbar')
    <div class="form-page">
        <a href="{{ route('obat.index') }}">Kembali ke daftar obat</a>

        <h1>Edit Obat</h1>

        <form action="{{ route('obat.update', $obat->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="nama_obat">Nama Obat</label>
            <input id="nama_obat" type="text" name="nama_obat" value="{{ $obat->nama_obat }}">

            <label for="kategori">Kategori</label>
            <input id="kategori" type="text" name="kategori" value="{{ $obat->kategori }}" required>

            <label for="jumlah_stok">Jumlah Stok</label>
            <input id="jumlah_stok" type="number" name="jumlah_stok" value="{{ $obat->jumlah_stok }}" min="0" required>

            <label for="satuan">Satuan</label>
            <input id="satuan" type="text" name="satuan" value="{{ $obat->satuan }}" required>

            <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
            <input id="tanggal_kadaluarsa" type="date" name="tanggal_kadaluarsa" value="{{ $obat->tanggal_kadaluarsa }}" required>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
