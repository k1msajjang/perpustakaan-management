@extends('layout.master')
@section('title', 'Edit Kategori')

@section('content')
<a href="{{ route('kategori.index') }}" class="back-link">← Kembali ke Daftar Kategori</a>

<div class="form-card">
    <div class="form-title">Edit Kategori</div>
    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror" value="{{ old('nama_kategori', $kategori->nama_kategori) }}">
            @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Keterangan <span style="color:var(--muted)">(opsional)</span></label>
            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan', $kategori->keterangan) }}</textarea>
            @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div style="display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">Update Kategori</button>
            <a href="{{ route('kategori.index') }}" class="btn" style="background:#f0f0f0;color:#333">Batal</a>
        </div>
    </form>
</div>
@endsection