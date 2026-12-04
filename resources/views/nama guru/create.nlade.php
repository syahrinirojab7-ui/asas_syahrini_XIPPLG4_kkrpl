@extends('layouts.app')

@section('title', 'Tambah Guru')

@section('content')
<div class="container mt-4">

    <h2>Tambah Data Guru</h2>
    <p>Silakan isi formulir berikut.</p>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('guru.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip" class="form-control"
                           value="{{ old('nip') }}" required>
                    @error('nip')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Guru</label>
                    <input type="text" name="nama_guru" class="form-control"
                           value="{{ old('nama_guru') }}" required>
                    @error('nama_guru')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran (ID Mapel)</label>
                    <input type="number" name="id_mapel" class="form-control"
                           value="{{ old('id_mapel') }}">
                    @error('id_mapel')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control"
                           value="{{ old('tempat_lahir') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control"
                           value="{{ old('tanggal_lahir') }}">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>

                <a href="{{ route('guru.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
