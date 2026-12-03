<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obat</title>
    <link rel="stylesheet" href="{{ asset('css/mantap.css') }}">
</head>
<body>
    @include('navbar')
    <div class="table_siswa">
    <a href="{{ route('kunjungan.create') }}">Tambah Kunjungan</a>
    <table>
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>Nama Obat</th>
                <th>Tanggal Kunjungan</th>
                <th>Keluhan</th>
                <th>Jumlah Obat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kunjungan as $kunjungan)
                
                <tr>
                    <td>{{ $kunjungan->siswa->nama }}</td>
                    <td>{{ $kunjungan->obat->nama_obat }}</td>
                    <td>{{ $kunjungan->tanggal_kunjungan }}</td>
                    <td>{{ $kunjungan->keluhan }}</td>
                    <td>{{ $kunjungan->jumlah_obat }}</td>
                    <td>
                        <form action="{{ route('kunjungan.destroy', $kunjungan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                        <a href="{{ route('kunjungan.edit', $kunjungan->id) }}" class="btn-edit">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</body>
</html>