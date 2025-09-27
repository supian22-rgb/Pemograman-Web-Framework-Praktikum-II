<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Daftar Matakuliah</title> 
    <link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
rel="stylesheet"> 
</head> 
<div class="container mt-4">
  <!-- Header dan Navigasi -->
  <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
    <h3 class="m-0">Sistem Akademik Polbeng</h3>
    <ul class="nav nav-tabs border-0">
      <li class="nav-item">
        <a class="nav-link" href="/mahasiswa">Mahasiswa</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/dosen">Dosen</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="/matakuliah">Mata Kuliah</a>
      </li>
    </ul>
  </div>

<body> 
    <div class="container mt-5"> 
        <h2>Daftar Data Matakuliah</h2> 
        <hr> 
 
        <a href="{{ route('matakuliah.create') }}" class="btn btn-primary mb
3">Tambah Matakuliah</a> 
 
        {{-- Pesan sukses --}} 
        @if (session('success')) 
            <div class="alert alert-success"> 
                {{ session('success') }} 
            </div> 
        @endif 
 
        <table class="table table-bordered"> 
            <thead class="table-dark"> 
                <tr>
                    <th>NO</th> 
                    <th>Kode Matakuliah</th> 
                    <th>Nama Matakuliah</th> 
                    <th>SKS</th> 
                    <th>Semester</th>
                    <th>Action</th> 
                </tr> 
            </thead> 
            <tbody> 
                @forelse ($matakuliahs as $matakuliah) 
                    <tr> 
                        <td>{{ $loop->iteration }}</td> 
                        <td>{{ $matakuliah->kode_mk }}</td> 
                        <td>{{ $matakuliah->nama_mk }}</td>
                        <td>{{ $matakuliah->sks }}</td> 
                        <td>{{ $matakuliah->semester }}</td>
                        <td>
                            <a href="{{ route('matakuliah.edit', $matakuliah->id) }}">Edit</a> |
                            <form action="{{ route('matakuliah.destroy', $matakuliah->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link p-0 m-0 align-baseline"
                                        onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
 
                    </tr> 
                @empty 
                    <tr> 
                       <td colspan="7" class="text-center">Belum ada 
data.</td> 
                    </tr> 
                @endforelse 
            </tbody> 
        </table> 
    </div> 
</body>
</html> 