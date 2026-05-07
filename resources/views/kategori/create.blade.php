@extends('layout.master')
@section('title', 'Tambah Kategori')

@section('content')
<a href="{{ route('kategori.index') }}" class="back-link">← Kembali ke Daftar Kategori</a>

<div class="form-card">
    <div class="form-title">Tambah Kategori Baru</div>
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror" value="{{ old('nama_kategori') }}" placeholder="Cth: Fiksi, Sains, Sejarah">
            @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Keterangan <span style="color:var(--muted)">(opsional)</span></label>
            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3" placeholder="Deskripsi singkat kategori...">{{ old('keterangan') }}</textarea>
            @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
    </form>
</div>
@endsection