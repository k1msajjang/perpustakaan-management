@extends('layout.master')
@section('title', 'Edit User')

@section('content')
<a href="{{ route('user.index') }}" class="back-link">← Kembali ke Daftar User</a>

<div class="form-card">
    <div class="form-title">Edit User</div>

    {{-- Info badge role --}}
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;padding:14px 16px;background:var(--paper);border:1px solid var(--border);border-radius:8px">
        <div style="width:38px;height:38px;background:var(--ink);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.85rem;font-weight:600;flex-shrink:0">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div>
            <div style="font-weight:600;font-size:0.9rem">{{ $user->name }}</div>
            <div style="font-size:0.75rem;color:var(--muted)">{{ $user->email }}</div>
        </div>
        <div style="margin-left:auto">
            @if($user->role === 'admin')
                <span class="badge badge-red">Admin</span>
            @elseif($user->role === 'petugas')
                <span class="badge" style="background:#f0f4ff;color:#3b5bdb">Petugas</span>
            @else
                <span class="badge badge-gray">Siswa</span>
            @endif
        </div>
    </div>

    <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $user->name) }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $user->email) }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Role</label>
            <select name="role" class="form-control @error('role') is-invalid @enderror">
                <option value="admin"   {{ old('role', $user->role) === 'admin'   ? 'selected' : '' }}>Admin</option>
                <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="siswa"   {{ old('role', $user->role) === 'siswa'   ? 'selected' : '' }}>Siswa</option>
            </select>
            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password section --}}
        <div style="background:var(--paper);border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:20px">
            <p style="font-size:0.78rem;color:var(--muted);margin-bottom:12px">
                🔒 Kosongkan jika tidak ingin mengubah password.
            </p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Password Baru</label>
                    <input type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Min. 6 karakter">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password baru">
                </div>
            </div>
        </div>

        <div style="display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">Update User</button>
            <a href="{{ route('user.index') }}" class="btn" style="background:#f0f0f0;color:#333">Batal</a>
        </div>
    </form>
</div>
@endsection
