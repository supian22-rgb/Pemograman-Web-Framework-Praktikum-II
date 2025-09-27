<!-- resources/views/dosen/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Dosen</h1>
    <form action="{{ route('dosen.update', $dosen->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama:</label>
            <input type="text" class="form-control" name="nama" value="{{ old('nama', $dosen->nama) }}">
        </div>

        <div class="mb-3">
            <label>NIDN:</label>
            <input type="text" class="form-control" name="nidn" value="{{ old('nidn', $dosen->nidn) }}">
        </div>

             <div class="mb-3"> 
                <label class="form-label">jabatan</label><br> 
                <div class="form-check form-check-inline"> 
                    <input class="form-check-input" type="radio" 
name="jabatan" id="Dosen" value="Dosen" required> 
                    <label class="form-check-label" for="Dosen">Dosen
                    </label> 
                </div> 
                <div class="form-check form-check-inline"> 
                    <input class="form-check-input" type="radio" 
name="jabatan" id="lektor" value="Lektor"> 
                    <label class="form-check-label" 
for="lektor">Lektor</label> 
                </div> 
                <div class="form-check form-check-inline"> 
                    <input class="form-check-input" type="radio" 
name="jabatan" id="gurubesar" value="Gurubesar"> 
                    <label class="form-check-label" 
for="gurubesar">Guru Besar</label> 
                </div> 

            </div> 
            <div class="mb-3"> 
                <label for="email" class="form-label">Email</label> 
                <input type="text" class="form-control" name="email" value="{{ old('email', $dosen->email) }}"
name="email" required> 
            </div> 
             <div class="mb-3"> 
                <label for="telepon" class="form-label">Telepon</label> 
                <input type="text" class="form-control" name="telepon" value="{{ old('telepon', $dosen->telepon) }}"
name="telepon" required> 
            </div> 


        <button type="submit">Update</button>
    </form>
</div>
@endsection
