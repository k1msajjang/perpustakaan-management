@extends('layout.master')
@section('title', 'Edit Peminjaman')

@section('content')
<a href="{{ route('peminjaman.index') }}" class="back-link">← Kembali ke Daftar Peminjaman</a>

<div class="form-card" style="max-width:660px">
    <div class="form-title">Edit Peminjaman</div>

    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
        @csrf @method('PUT')

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Siswa</label>
                <select name="siswa_id" class="form-control @error('siswa_id') is-invalid @enderror">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->id }}"
                            {{ old('siswa_id', $peminjaman->siswa_id) == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }} ({{ $s->nis }})
                        </option>
                    @endforeach
                </select>
                @error('siswa_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Buku</label>
                <select name="buku_id" class="form-control @error('buku_id') is-invalid @enderror">
                    <option value="">-- Pilih Buku --</option>
                    @foreach($buku as $b)
                        <option value="{{ $b->id }}"
                            {{ old('buku_id', $peminjaman->buku_id) == $b->id ? 'selected' : '' }}>
                            {{ $b->judul }}
                        </option>
                    @endforeach
                </select>
                @error('buku_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Petugas</label>
            <select name="user_id" class="form-control @error('user_id') is-invalid @enderror">
                <option value="">-- Pilih Petugas --</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}"
                        {{ old('user_id', $peminjaman->user_id) == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} ({{ ucfirst($u->role) }})
                    </option>
                @endforeach
            </select>
            @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" id="tanggalPinjam"
                    class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                    value="{{ old('tanggal_pinjam', \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('Y-m-d')) }}"
                    onchange="updateMaxBatas()">
                @error('tanggal_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">
                    Batas Kembali
                    <span style="color:var(--muted);font-weight:400">(maks. 7 hari)</span>
                </label>
                <input type="date" name="batas_kembali" id="batasKembali"
                    class="form-control @error('batas_kembali') is-invalid @enderror"
                    value="{{ old('batas_kembali', \Carbon\Carbon::parse($peminjaman->batas_kembali)->format('Y-m-d')) }}"
                    min="{{ $minDate }}"
                    max="{{ $maxDate }}">
                @error('batas_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control @error('status') is-invalid @enderror">
                <option value="dipinjam"     {{ old('status', $peminjaman->status) === 'dipinjam'     ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ old('status', $peminjaman->status) === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        @if($peminjaman->denda > 0)
        <div style="background:#fff8f8;border:1px solid #ffd0cc;border-radius:7px;
                    padding:12px 14px;margin-bottom:20px;font-size:0.82rem;">
            <strong style="color:var(--accent)">
                Denda saat ini: {{ \App\Services\DendaService::formatRupiah($peminjaman->denda) }}
            </strong>
            <span style="color:var(--muted)"> — {{ \App\Services\DendaService::hariTerlambat($peminjaman) }} hari terlambat</span>
        </div>
        @endif

        <div style="display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">Update Peminjaman</button>
            <a href="{{ route('peminjaman.index') }}" class="btn" style="background:#f0f0f0;color:#333">Batal</a>
        </div>
    </form>
</div>

<script>
function updateMaxBatas() {
    const pinjam = document.getElementById('tanggalPinjam').value;
    if (!pinjam) return;

    const pinjamDate = new Date(pinjam);
    const maxDate    = new Date(pinjamDate);
    maxDate.setDate(maxDate.getDate() + 7);

    const fmt = d => d.toISOString().split('T')[0];

    const batasInput = document.getElementById('batasKembali');
    batasInput.min = fmt(pinjamDate);
    batasInput.max = fmt(maxDate);

    if (batasInput.value > fmt(maxDate)) {
        batasInput.value = fmt(maxDate);
    }
}

updateMaxBatas();
</script>
@endsection