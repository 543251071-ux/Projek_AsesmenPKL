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
    <a href="{{ route('obat.create') }}">Tambah Obat</a>
    <table>
        <thead>
            <tr>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Jumlah Stok</th>
                <th>Satuan</th>
                <th>Tanggal Kadaluarsa</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($obat as $obat)
                
                <tr>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->kategori }}</td>
                    <td>{{ $obat->jumlah_stok }}</td>
                    <td>{{ $obat->satuan }}</td>
                    <td>{{ $obat->tanggal_kadaluarsa }}</td>
                    <td>
                        <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                        <a href="{{ route('obat.edit', $obat->id) }}" class="btn-edit">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</body>
</html>