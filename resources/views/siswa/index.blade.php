<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Siswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h1 {
            margin-bottom: 20px;
        }

        .tambah {
            display: inline-block;
            margin-bottom: 20px;
        }

        table {
            border-collapse: collapse;
            width: 600px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .aksi {
            white-space: nowrap;
        }

        .aksi form {
            display: inline;
        }

        .aksi a {
            margin-right: 5px;
        }

        .aksi button {
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h1>Data Siswa</h1>

    <a href="/siswa/create" class="tambah">
        Tambah Siswa
    </a>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach($siswas as $siswa)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $siswa->nama }}
                </td>

                <td>
                    {{ $siswa->kelas }}
                </td>

                <td class="aksi">

                    <a href="/siswa/{{ $siswa->id }}/edit">
                        Edit
                    </a>

                    <form
                        action="/siswa/{{ $siswa->id }}"
                        method="POST"
                    >

                        @csrf

                        @method('DELETE')

                        <button type="submit">
                            Hapus
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</body>

</html>