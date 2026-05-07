@extends('layout.master')
@section('title', 'Edit Siswa')

@section('content')
<a href="{{ route('siswa.index') }}" class="back-link">← Kembali ke Daftar Siswa</a>

<div class="form-card">
    <div class="form-title">Edit Siswa</div>
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $siswa->nama) }}">
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label class="form-label">NIS</label>
            <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis', $siswa->nis) }}">
            @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control @error('kelas') is-invalid @enderror" value="{{ old('kelas', $siswa->kelas) }}">
                @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror" value="{{ old('jurusan', $siswa->jurusan) }}">
                @error('jurusan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div style="display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">Update Siswa</button>
            <a href="{{ route('siswa.index') }}" class="btn" style="background:#f0f0f0;color:#333">Batal</a>
        </div>
    </form>
</div>
@endsection