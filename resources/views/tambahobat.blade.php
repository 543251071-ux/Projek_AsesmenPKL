<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mantap.css') }}">
    <title>Tambah Obat</title>
</head>
<body>
    @include('navbar')
    <div class="form-page">
        <a href="{{ route('obat.index') }}">Kembali</a>

        <h1>Tambah Obat</h1>

        <form action="{{ route('obat.store') }}" method="POST">
            @csrf

            <label for="nama_obat">Nama Obat</label>
            <input id="nama_obat" type="text" name="nama_obat">

            <label for="kategori">Kategori</label>
            <input id="kategori" type="text" name="kategori">

            <label for="jumlah_stok">Jumlah Stok</label>
            <input id="jumlah_stok" type="number" name="jumlah_stok" min="0" required>

            <label for="satuan">Satuan</label>
            <input id="satuan" type="text" name="satuan">

            <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
            <input id="tanggal_kadaluarsa" type="date" name="tanggal_kadaluarsa">

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>