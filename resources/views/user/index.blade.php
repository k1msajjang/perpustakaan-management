@extends('layout.master')
@section('title', 'User')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar User</div>
        <a href="{{ route('user.create') }}" class="btn btn-primary">+ Tambah User</a>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr>
                    <td style="color:var(--muted);font-size:0.8rem">{{ $i + 1 }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div style="width:32px;height:32px;background:var(--ink);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.75rem;font-weight:600;flex-shrink:0">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div>
                                <strong>{{ $u->name }}</strong>
                                @if($u->siswa)
                                    <div style="font-size:0.75rem;color:var(--muted)">NIS: {{ $u->siswa->nis }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @if($u->role === 'admin')
                            <span class="badge badge-red">Admin</span>
                        @elseif($u->role === 'petugas')
                            <span class="badge" style="background:#f0f4ff;color:#3b5bdb">Petugas</span>
                        @else
                            <span class="badge badge-gray">Siswa</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('user.edit', $u->id) }}" class="btn btn-edit btn-sm">Edit</a>
                            <form action="{{ route('user.destroy', $u->id) }}" method="POST"
                                onsubmit="return confirm('Hapus user {{ $u->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:var(--muted);padding:40px">
                        Belum ada user.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
