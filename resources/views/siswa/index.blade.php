<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
</head>
<body>

    <h1>Data Siswa</h1>

    <a href="/siswa/create">Tambah Siswa</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
        </tr>

        @foreach ($siswa as $data)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $data->nis }}</td>
            <td>{{ $data->nama }}</td>
            <td>{{ $data->kelas }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>
