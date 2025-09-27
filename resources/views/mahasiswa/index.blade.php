<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Daftar Mahasiswa</title> 
    <link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
rel="stylesheet"> 
</head> 
<div class="container mt-4">

  <!-- Header dan Navigasi -->

<body> 
    <div class="container mt-5"> 
        <h2>Daftar Data Mahasiswa</h2> 
        <hr> 
 
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary mb
3">Tambah Mahasiswa</a> 
 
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
                    <th>NIM</th> 
                    <th>Jenis Kelamin</th> 
                    <th>Prodi</th> 
                    <th>Angkatan</th> 
                    <th>Tgl Lahir</th> 
                </tr> 
            </thead> 
            <tbody> 
                @forelse ($mahasiswas as $mahasiswa) 
                    <tr> 
                        <td>{{ $loop->iteration }}</td> 
                        <td>{{ $mahasiswa->nama }}</td> 
                        <td>{{ $mahasiswa->nim }}</td> 
                        <td>{{ $mahasiswa->jenis_kelamin }}</td> 
                        <td>{{ $mahasiswa->prodi }}</td> 
                        <td>{{ $mahasiswa->tahun_angkatan }}</td> 
                        <td>{{ $mahasiswa->tanggal_lahir }}</td> 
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