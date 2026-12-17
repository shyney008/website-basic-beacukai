@extends('layouts.app')

@section('title', 'Rekap Kunjungan - Bea Cukai')

@section('content')

<section class="page-heading">
    <div>
        <span class="eyebrow">LAPORAN & STATISTIK</span>
        <h1>Rekap Kunjungan Tamu</h1>
        <p>Ringkasan data pengunjung berdasarkan periode tanggal dan seksi tujuan.</p>
    </div>

    <a href="{{ route('tamu.index') }}" class="btn-secondary">
        Daftar Kunjungan
    </a>
</section>

{{-- Statistik Ringkasan --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">♙</div>
        <div>
            <p>Total Kunjungan</p>
            <h2>{{ $totalKunjungan ?? 0 }}</h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">◷</div>
        <div>
            <p>Menunggu</p>
            <h2>{{ $totalMenunggu ?? 0 }}</h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">◉</div>
        <div>
            <p>Sedang Dilayani</p>
            <h2>{{ $totalDilayani ?? 0 }}</h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">✓</div>
        <div>
            <p>Selesai</p>
            <h2>{{ $totalSelesai ?? 0 }}</h2>
        </div>
    </div>
</div>

{{-- Rekap per Seksi Tujuan --}}
<div class="table-card" style="margin-bottom: 1.5rem;">
    <div class="table-heading">
        <div>
            <h2>Rekap per Seksi Tujuan</h2>
            <p>Distribusi kunjungan tamu ke masing-masing unit layanan.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Seksi Tujuan</th>
                    <th>Jumlah Kunjungan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapPerSeksi ?? [] as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $item->seksi_tujuan ?? 'Tidak Ditentukan' }}</strong></td>
                        <td>{{ $item->total }} tamu</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty-state">
                            <strong>Belum ada data rekap seksi</strong>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Detail Kunjungan & Filter --}}
<div class="table-card">
    <div class="table-heading">
        <div>
            <h2>Rincian Data Kunjungan</h2>
            <p>Filter data berdasarkan rentang tanggal atau seksi tujuan.</p>
        </div>
    </div>

    <form action="{{ route('tamu.rekap') }}" method="GET" class="filter-form">
        <input type="date" name="dari" value="{{ request('dari') }}" aria-label="Dari tanggal">
        <input type="date" name="sampai" value="{{ request('sampai') }}" aria-label="Sampai tanggal">

        <select name="seksi_tujuan">
            <option value="">Semua Seksi Tujuan</option>
            @foreach($daftarSeksi ?? [] as $seksi)
                <option value="{{ $seksi }}" {{ request('seksi_tujuan') == $seksi ? 'selected' : '' }}>
                    {{ $seksi }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('tamu.rekap') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pengunjung</th>
                    <th>Instansi</th>
                    <th>Keperluan</th>
                    <th>Seksi Tujuan</th>
                    <th>Waktu Kunjungan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tamus ?? [] as $index => $tamu)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $tamu->nama }}</strong></td>
                        <td>{{ $tamu->instansi }}</td>
                        <td>{{ $tamu->keperluan }}</td>
                        <td>{{ $tamu->seksi_tujuan }}</td>
                        <td>{{ $tamu->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>
                            @php
                                $statusClass = match($tamu->status) {
                                    'Menunggu' => 'waiting',
                                    'Dilayani' => 'serving',
                                    'Selesai' => 'completed',
                                    default => 'waiting'
                                };
                            @endphp
                            <span class="status-badge {{ $statusClass }}">{{ $tamu->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            <strong>Belum ada data kunjungan pada periode ini</strong>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection