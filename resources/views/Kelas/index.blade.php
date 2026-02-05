<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title class>Data Kelas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link fw-semibold {{ request()->is('kelas*') ? 'active' : '' }}"
             href="{{ route('kelas.index') }}">
            Kelas
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold {{ request()->is('siswa*') ? 'active' : '' }}"
             href="{{ route('siswa.index') }}">
            Siswa
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <div class="border border-3 rounded p-4 bg-white">
    <h1 class="text-center">Data Kelas</h1>

    <a href="{{ route('kelas.create') }}" class="btn btn-primary mb-3">
        +Tambah Kelas
    </a>

    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark text-center">
        <tr>
          <th>No</th>
          <th>Nama Kelas</th>
          <th>Jurusan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($data as $dt)
        <tr>
          <td class="text-center">{{ $loop->iteration }}</td>
          <td>{{ $dt->nama_kelas }}</td>
          <td>{{ $dt->jurusan }}</td>
          <td class="text-center">
            <a href="{{ route('kelas.edit', $dt->id) }}"
               class="btn btn-warning btn-sm">
              Edit
            </a>

            <form action="{{ route('kelas.destroy', $dt->id) }}"
                  method="POST"
                  class="d-inline">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="btn btn-danger btn-sm"
                      onclick="return confirm('Yakin hapus data ini?')">
                Hapus
              </button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
