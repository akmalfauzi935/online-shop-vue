<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Siswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h1 {
            margin-bottom: 20px;
        }

        .form-box {
            width: 400px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        button {
            padding: 8px 15px;
            cursor: pointer;
        }

        .kembali {
            margin-left: 10px;
        }
    </style>
</head>

<body>

    <h1>Edit Siswa</h1>

    <div class="form-box">

        <form action="/siswa/{{ $siswa->id }}" method="POST">

            @csrf

            @method('PUT')

            <label>
                Nama
            </label>

            <input
                type="text"
                name="nama"
                value="{{ $siswa->nama }}"
                required
            >

            <label>
                Kelas
            </label>

            <input
                type="text"
                name="kelas"
                value="{{ $siswa->kelas }}"
                required
            >

            <button type="submit">
                Update
            </button>

            <a href="/siswa" class="kembali">
                Kembali
            </a>

        </form>

    </div>

</body>

</html>