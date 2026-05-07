@extends('layout.master')
@section('title', 'Tambah User')

@section('content')
<a href="{{ route('user.index') }}" class="back-link">← Kembali ke Daftar User</a>

<div class="form-card">
    <div class="form-title">Tambah User Baru</div>
    <form action="{{ route('user.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                placeholder="Nama lengkap user">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="email@contoh.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Role</label>
            <select name="role" class="form-control @error('role') is-invalid @enderror">
                <option value="">-- Pilih Role --</option>
                <option value="admin"   {{ old('role') === 'admin'   ? 'selected' : '' }}>Admin</option>
                <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="siswa"   {{ old('role') === 'siswa'   ? 'selected' : '' }}>Siswa</option>
            </select>
            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Min. 6 karakter">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan User</button>
    </form>
</div>
@endsection
