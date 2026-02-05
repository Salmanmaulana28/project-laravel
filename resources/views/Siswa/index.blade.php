<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa</title>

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
    <h1 class="text-center">Data Siswa</h1>

    <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">
        +Tambah Siswa
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No.</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>No Telp</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $dt)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $dt->nis }}</td>
                <td>{{ $dt->nama }}</td>

                <td>
                    {{ optional($dt->kelas)->nama_kelas ?? '-' }}
                </td>

                <td>
                    @if($dt->jenis_kelamin == 'L')
                        Laki-laki
                    @elseif($dt->jenis_kelamin == 'P')
                        Perempuan
                    @else
                        -
                    @endif
                </td>

                <td>{{ $dt->alamat }}</td>
                <td>{{ $dt->no_telp }}</td>

                <td>
                    <a href="{{ route('siswa.edit', $dt->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('siswa.destroy', $dt->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">
                    Data siswa belum ada
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
