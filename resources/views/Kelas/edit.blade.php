<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="border border-3 rounded p-4 bg-white">
    <h3 class="text-center">Edit Data Kelas</h3>
<form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Kelas</label>
        <input
            type="text"
            name="nama_kelas"
            class="form-control"
            value="{{ $kelas->nama_kelas }}"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <input
            type="text"
            name="jurusan"
            class="form-control"
            value="{{ $kelas->jurusan }}"
            required>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>


</div>
</body>
</html>