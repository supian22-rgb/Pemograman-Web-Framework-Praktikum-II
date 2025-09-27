@extends('layouts.app')

@section('content')
    <h1>Edit Matakuliah</h1>

    <form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="kode_mk" class="form-label">Kode MK</label>
            <input type="text" name="kode_mk" class="form-control" value="{{ $matakuliah->kode_mk }}" required>
        </div>

        <div class="mb-3">
            <label for="nama_mk" class="form-label">Nama MK</label>
            <input type="text" name="nama_mk" class="form-control" value="{{ $matakuliah->nama_mk }}" required>
        </div>

        <div class="mb-3">
            <label for="sks" class="form-label">SKS</label>
            <input type="number" name="sks" class="form-control" value="{{ $matakuliah->sks }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection
