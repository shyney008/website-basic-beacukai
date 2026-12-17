@extends('layouts.app')

@section('title', 'Daftar Kunjungan - Bea Cukai')

@section('content')

    <section class="page-heading">
        <div>
            <span class="eyebrow">ADMINISTRASI PENGUNJUNG</span>
            <h1>Daftar Kunjungan</h1>
            <p>Kelola dan pantau seluruh data kunjungan tamu.</p>
        </div>

        <a href="{{ route('tamu.create') }}" class="btn-primary">
            Tambah Tamu
        </a>
    </section>

    {{-- Statistik --}}

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon blue">♙</div>
            <div>
                <p>Total Pengunjung Hari Ini</p>
                <h2>{{ $totalHariIni ?? 0 }}</h2>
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

    {{-- Tabel pengunjung --}}

    <div class="table-card">

        <div class="table-heading">
            <div>
                <h2>Data Pengunjung</h2>
                <p>Daftar tamu yang melakukan kunjungan.</p>
            </div>
        </div>

        <form action="{{ route('tamu.index') }}" method="GET" class="filter-form">

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau instansi...">

            <select name="status">
                <option value="">Semua Status</option>
                <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>
                <option value="Dilayani" {{ request('status') == 'Dilayani' ? 'selected' : '' }}>
                    Dilayani
                </option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
            </select>

            <button type="submit" class="btn-primary">Cari</button>

            <a href="{{ route('tamu.index') }}" class="btn-secondary">
                Reset
            </a>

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
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tamus ?? [] as $index => $tamu)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <a href="{{ route('tamu.edit', $tamu->id) }}" style="color: inherit; text-decoration: none;">
                                    <strong>{{ $tamu->nama }}</strong>
                                </a>
                            </td>

                            <td>{{ $tamu->instansi }}</td>

                            <td>{{ $tamu->keperluan }}</td>

                            <td>{{ $tamu->seksi_tujuan }}</td>

                            <td>
                                {{ $tamu->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td>
                                @php
                                    $statusClass = match ($tamu->status) {
                                        'Menunggu' => 'waiting',
                                        'Dilayani' => 'serving',
                                        'Selesai' => 'completed',
                                        default => 'waiting'
                                    };
                                @endphp

                                <span class="status-badge {{ $statusClass }}">
                                    {{ $tamu->status }}
                                </span>
                            </td>

                            <td>
                                <form action="{{ route('tamu.updateStatus', $tamu->id) }}" method="POST" class="status-form">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" aria-label="Ubah status kunjungan">
                                        <option value="Menunggu" {{ $tamu->status == 'Menunggu' ? 'selected' : '' }}>
                                            Menunggu
                                        </option>

                                        <option value="Dilayani" {{ $tamu->status == 'Dilayani' ? 'selected' : '' }}>
                                            Dilayani
                                        </option>

                                        <option value="Selesai" {{ $tamu->status == 'Selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>
                                    </select>

                                    <button type="submit" class="btn-small">
                                        Ubah
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-state">
                                <div>♧</div>
                                <strong>Belum ada data kunjungan</strong>
                                <p>Data pengunjung akan muncul di sini setelah tersedia.</p>
                            </td>
                        </tr>

                    @endforelse 

                </tbody>
            </table>

        </div>

        @if(isset($tamus) && method_exists($tamus, 'links'))
            <div class="pagination">
                {{ $tamus->links() }}
            </div>
        @endif

    </div>

@endsection