<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Daftar Dosen</title> 
    <link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
rel="stylesheet"> 
</head> 
<div class="container mt-4">
  <!-- Header dan Navigasi -->
  <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
    <h3 class="m-0">Sistem Data Akademik</h3>
    <ul class="nav nav-tabs border-0">
      <li class="nav-item">
        <a class="nav-link" href="/mahasiswa">Mahasiswa</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="/dosen">Dosen</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/matakuliah">Mata Kuliah</a>
      </li>
    </ul>
  </div>
<body> 
    <div class="container mt-5"> 
        <h2>Daftar Data Dosen</h2> 
        <hr> 
 
        <a href="{{ route('dosen.create') }}" class="btn btn-primary mb
3">Tambah Dosen</a> 
 
        {{-- Pesan sukses --}} 
        @if (session('success')) 
            <div class="alert alert-success"> 
                {{ session('success') }} 
            </div> 
        @endif 
 
        <table class="table table-bordered"> 
            <thead class="table-dark"> 
                <tr> 
                    <th>No</th> 
                    <th>Nama</th> 
                    <th>NIDN</th> 
                    <th>Jabatan</th> 
                    <th>Email</th> 
                    <th>Telepon</th>
                    <th>Action</th> 
                </tr> 
            </thead> 
            <tbody> 
                @forelse ($dosens as $dosen) 
                    <tr> 
                        <td>{{ $loop->iteration }}</td> 
                        <td>{{ $dosen->nama }}</td> 
                        <td>{{ $dosen->nidn }}</td> 
                        <td>{{ $dosen->jabatan }}</td> 
                        <td>{{ $dosen->email }}</td> 
                        <td>{{ $dosen->telepon }}</td>
                        <td>
                            <a href="{{ route('dosen.edit', $dosen->id) }}">Edit</a> |
                            <form action="{{ route('dosen.destroy', $dosen->id) }}" method="POST" style="display:inline;">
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