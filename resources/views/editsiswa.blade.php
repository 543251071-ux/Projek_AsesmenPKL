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
        <a href="{{ route('siswa.index') }}">Kembali ke daftar siswa</a>

        <h1>Edit Siswa</h1>

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="nama">Nama</label>
            <input id="nama" type="text" name="nama" value="{{ $siswa->nama }}">

            <label for="kelas">Kelas</label>
            <input id="kelas" type="text" name="kelas" value="{{ $siswa->kelas }}" required>

            <label for="jurusan">Jurusan</label>
            <input id="jurusan" type="text" name="jurusan" value="{{ $siswa->jurusan }}" required>

            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="Pria" {{ $siswa->jenis_kelamin === 'Pria' ? 'selected' : '' }}>Pria</option>
                <option value="Wanita" {{ $siswa->jenis_kelamin === 'Wanita' ? 'selected' : '' }}>Wanita</option>
            </select>

            <label for="nomor_telepon">Nomor Telepon</label>
            <input id="nomor_telepon" type="text" name="nomor_telepon" value="{{ $siswa->nomor_telepon }}" required>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
