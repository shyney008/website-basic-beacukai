@extends('layouts.app')

@section('title', 'Form Buku Tamu - Bea Cukai')

@section('content')

<section class="page-heading">
    <div>
        <span class="eyebrow">PELAYANAN PENGUNJUNG</span>
        <h1>Form Buku Tamu</h1>
        <p>Silakan lengkapi data diri Anda sebelum melakukan kunjungan.</p>
    </div>

    <div style="display: flex; align-items: center; gap: 0.75rem;">
        @auth
            <a href="{{ route('tamu.index') }}" class="btn-secondary">
                ← Kembali ke Daftar Kunjungan
            </a>
        @endauth

        <div class="heading-icon">✎</div>
    </div>
</section>

<div class="form-card">

    <div class="card-heading">
        <div>
            <h2>Data Pengunjung</h2>
            <p>Pastikan informasi yang dimasukkan sudah benar.</p>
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

    <form action="{{ route('tamu.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label for="nama">Nama Lengkap <span>*</span></label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="form-group">
                <label for="instansi">Instansi / Perusahaan <span>*</span></label>
                <input
                    type="text"
                    id="instansi"
                    name="instansi"
                    value="{{ old('instansi') }}"
                    placeholder="Nama instansi atau perusahaan"
                    required
                >
            </div>

            <div class="form-group full-width">
                <label for="keperluan">Keperluan Kunjungan <span>*</span></label>
                <textarea
                    id="keperluan"
                    name="keperluan"
                    rows="4"
                    placeholder="Jelaskan maksud dan tujuan kunjungan Anda..."
                    required
                >{{ old('keperluan') }}</textarea>
            </div>

            <div class="form-group full-width">
                <label for="seksi_tujuan">Seksi Tujuan <span>*</span></label>

                <select id="seksi_tujuan" name="seksi_tujuan" required>
                    <option value="">-- Pilih Seksi Tujuan --</option>

                    <option value="Pelayanan Kepabeanan"
                        {{ old('seksi_tujuan') == 'Pelayanan Kepabeanan' ? 'selected' : '' }}>
                        Pelayanan Kepabeanan
                    </option>

                    <option value="Pelayanan Cukai"
                        {{ old('seksi_tujuan') == 'Pelayanan Cukai' ? 'selected' : '' }}>
                        Pelayanan Cukai
                    </option>

                    <option value="Pengawasan"
                        {{ old('seksi_tujuan') == 'Pengawasan' ? 'selected' : '' }}>
                        Pengawasan
                    </option>

                    <option value="Kepatuhan Internal"
                        {{ old('seksi_tujuan') == 'Kepatuhan Internal' ? 'selected' : '' }}>
                        Kepatuhan Internal
                    </option>

                    <option value="Lainnya"
                        {{ old('seksi_tujuan') == 'Lainnya' ? 'selected' : '' }}>
                        Lainnya
                    </option>
                </select>
            </div>

        </div>

        <div class="form-note">
            <span>ⓘ</span>
            Data yang Anda isi akan digunakan untuk keperluan administrasi kunjungan.
        </div>

        <div class="form-actions">
            <button type="reset" class="btn-secondary">
                Reset Form
            </button>

            <button type="submit" class="btn-primary">
                Simpan Data →
            </button>
        </div>

    </form>
</div>

@endsection