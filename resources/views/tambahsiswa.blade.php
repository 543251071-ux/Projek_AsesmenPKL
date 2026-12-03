<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mantap.css') }}">
    <title>Tambah Siswa</title>
</head>
<body>
    @include('navbar')
    <div class="form-page">
        <a href="{{ route('siswa.index') }}">Kembali</a>

        <h1>Tambah Siswa</h1>

        <form action="{{ route('siswa.store') }}" method="POST">
            @csrf

            <label for="nama">Nama Siswa</label>
            <input id="nama" type="text" name="nama">

            <label for="kelas">Kelas</label>
            <input id="kelas" type="text" name="kelas">

            <label for="jurusan">Jurusan</label>
            <input id="jurusan" type="text" name="jurusan">

            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin">
                <option value="Pria">Pria</option>
                <option value="Wanita">Wanita</option>
            </select>

            <label for="nomor_telepon">Nomor Telepon</label>
            <input id="nomor_telepon" type="text" name="nomor_telepon">

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>