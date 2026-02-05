<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="border border-3 rounded p-4 bg-white">
    <h3 class="text-center">Edit Data Siswa</h3>

    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <input type="text" name="nama" class="form-control"
                   value="{{ $siswa->nama }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <select name="id_kelas" class="form-select" required>
                @foreach ($kelas as $kls)
                    <option value="{{ $kls->id }}"
                        {{ $siswa->id_kelas == $kls->id ? 'selected' : '' }}>
                        {{ $kls->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label><br>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio"
                       name="jenis_kelamin" value="L"
                       {{ $siswa->jenis_kelamin == 'L' ? 'checked' : '' }}>
                <label class="form-check-label">Laki-laki</label>
            </div>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio"
                       name="jenis_kelamin" value="P"
                       {{ $siswa->jenis_kelamin == 'P' ? 'checked' : '' }}>
                <label class="form-check-label">Perempuan</label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <input type="text" name="alamat" class="form-control"
                   value="{{ $siswa->alamat }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">No Telp</label>
            <input type="text" name="no_telp" class="form-control"
                   value="{{ $siswa->no_telp }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

</body>
</html>
