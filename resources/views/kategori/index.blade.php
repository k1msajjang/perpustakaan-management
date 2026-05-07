@extends('layout.master')
@section('title', 'Kategori')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Kategori</div>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th>Jumlah Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $i => $k)
                <tr>
                    <td style="color:var(--muted);font-size:0.8rem">{{ $i + 1 }}</td>
                    <td><strong>{{ $k->nama_kategori }}</strong></td>
                    <td>{{ $k->keterangan ?? '-' }}</td>
                    <td><span class="badge badge-gray">{{ $k->bukus_count }} buku</span></td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-edit btn-sm">Edit</a>
                            <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:32px">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection