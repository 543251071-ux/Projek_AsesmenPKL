<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Dashboard</title>
</head>
<body>
    @include('navbar')
    <table>
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Obat</th>
                <th>Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($siswas as $siswa)
                
                <tr>
                    <td>{{ $siswa->nama }}</td>
                    <td>{{ $siswa->kelas }}</td>
                    <td>{{ $siswa->jurusan }}</td>
                    <td>{{ $siswa->jenis_kelamin }}</td>
                    <td>{{ $siswa->nomor_telepon }}</td>
                </tr>
            @endforeach
        </tbody>
</body>
</html>