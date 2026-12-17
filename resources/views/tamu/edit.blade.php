@extends('layouts.app')

@section('title', 'Edit Data Kunjungan - Bea Cukai')

@section('content')

<section class="page-heading">
    <div>
        <span class="eyebrow">ADMINISTRASI PENGUNJUNG</span>
        <h1>Edit Data Kunjungan</h1>
        <p>Perbarui data kunjungan atau hapus jika terdapat kesalahan input.</p>
    </div>

    <a href="{{ route('tamu.index') }}" class="btn-secondary">
        ← Kembali ke Daftar Kunjungan
    </a>
</section>

<div class="form-card">

    <div class="card-heading">
        <div>
            <h2>Data Pengunjung: {{ $tamu->nama }}</h2>
            <p>Ubah informasi yang diperlukan lalu simpan perubahan.</p>
        </div>
        <span class="required-note">* Wajib diisi</span>
    </div>

    @if($errors->any())
        <div class="alert error">
            <strong>Periksa kembali data Anda:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tamu.update', $tamu->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <label for="nama">Nama Lengkap <span>*</span></label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $tamu->nama) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="instansi">Instansi / Perusahaan <span>*</span></label>
                <input
                    type="text"
                    id="instansi"
                    name="instansi"
                    value="{{ old('instansi', $tamu->instansi) }}"
                    required
                >
            </div>

            <div class="form-group full-width">
                <label for="keperluan">Keperluan Kunjungan <span>*</span></label>
                <textarea
                    id="keperluan"
                    name="keperluan"
                    rows="4"
                    required
                >{{ old('keperluan', $tamu->keperluan) }}</textarea>
            </div>

            <div class="form-group">
                <label for="seksi_tujuan">Seksi Tujuan <span>*</span></label>
                <select id="seksi_tujuan" name="seksi_tujuan" required>
                    @foreach(['Pelayanan Kepabeanan', 'Pelayanan Cukai', 'Pengawasan', 'Kepatuhan Internal', 'Lainnya'] as $seksi)
                        <option value="{{ $seksi }}" {{ old('seksi_tujuan', $tamu->seksi_tujuan) == $seksi ? 'selected' : '' }}>
                            {{ $seksi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status <span>*</span></label>
                <select id="status" name="status" required>
                    @foreach(['Menunggu', 'Dilayani', 'Selesai'] as $st)
                        <option value="{{ $st }}" {{ old('status', $tamu->status) == $st ? 'selected' : '' }}>
                            {{ $st }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="form-actions" style="justify-content: space-between;">
            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>

    {{-- Form Hapus Terpisah --}}
    <hr style="margin: 1.5rem 0; border: 0; border-top: 1px solid #e2e8f0;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <span style="color: #64748b; font-size: 0.9rem;">Data yang dihapus tidak dapat dikembalikan.</span>
        <form action="{{ route('tamu.destroy', $tamu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data kunjungan {{ $tamu->nama }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" style="background: #ef4444; color: #fff; border: none; padding: 0.65rem 1.25rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                Hapus Data
            </button>
        </form>
    </div>

</div>

@endsection