@extends('layout.master')
@section('title', 'Tambah Peminjaman')

@section('content')
<a href="{{ route('peminjaman.index') }}" class="back-link">← Kembali ke Daftar Peminjaman</a>

<div class="form-card" style="max-width:660px">
    <div class="form-title">Tambah Peminjaman Baru</div>

    <form action="{{ route('peminjaman.store') }}" method="POST" id="formPeminjaman">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
                <label class="form-label">Siswa</label>
                <select name="siswa_id" class="form-control @error('siswa_id') is-invalid @enderror">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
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
                        <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->judul }} <span style="color:#999">(stok: {{ $b->stok }})</span>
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
                    <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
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
                    value="{{ old('tanggal_pinjam', $minDate) }}"
                    max="{{ $maxDate }}"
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
                    value="{{ old('batas_kembali', $maxDate) }}"
                    min="{{ $minDate }}"
                    max="{{ $maxDate }}">
                @error('batas_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div id="dendaInfo" style="font-size:0.76rem;color:var(--muted);margin-top:4px">
                    Denda Rp 3.000/hari jika terlambat
                </div>
            </div>
        </div>

        {{-- Info box --}}
        <div style="background:var(--paper);border:1px solid var(--border);border-radius:7px;
                    padding:12px 14px;margin-bottom:20px;font-size:0.82rem;color:var(--muted)">
            ℹ️ Batas kembali maksimal <strong>7 hari</strong> dari tanggal pinjam.
            Denda Rp 3.000/hari mulai H+1 setelah batas kembali.
        </div>

        <input type="hidden" name="status" value="dipinjam">

        <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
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

    // Reset ke max kalau nilai sekarang melebihi max baru
    if (!batasInput.value || batasInput.value > fmt(maxDate)) {
        batasInput.value = fmt(maxDate);
    }
}

// Jalankan sekali saat load
updateMaxBatas();
</script>
@endsection