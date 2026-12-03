@extends('guest.layout')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="page-banner-content text-center">
            <div class="page-banner-pill">
                <i class="fas fa-barcode text-info"></i> Satu Data Kabupaten Madiun
            </div>
            <h1 class="page-banner-title">Kode Referensi</h1>
            <p class="page-banner-subtitle">Menampilkan Kode Referensi Wilayah, Puskesmas dan Kode Referensi Indikator Pembangunan</p>
        </div>
    </div>
</div>

<section class="kode-referensi-area pt-50 pb-70 bg-light">
    <div class="container">
        <br>
        <!-- Navigation Tabs (5 Tab Terpisah) -->
        <ul class="nav nav-pills nav-fill mb-4 mt-2 bg-white p-2 rounded-3 shadow-sm gap-1" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $tab == 'wilayah' ? 'active' : '' }}" href="{{ route('guest.kode-referensi', ['tab' => 'wilayah']) }}">
                    <i class="fas fa-map-marked-alt me-1"></i> Kode Wilayah Kecamatan (15)
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $tab == 'desa' ? 'active' : '' }}" href="{{ route('guest.kode-referensi', ['tab' => 'desa']) }}">
                    <i class="fas fa-city me-1"></i> Kode Wilayah Desa / Kelurahan
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $tab == 'puskesmas' ? 'active' : '' }}" href="{{ route('guest.kode-referensi', ['tab' => 'puskesmas']) }}">
                    <i class="fas fa-hospital me-1"></i> Kode Referensi Puskesmas
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $tab == 'ip' ? 'active' : '' }}" href="{{ route('guest.kode-referensi', ['tab' => 'ip']) }}">
                    <i class="fas fa-chart-bar me-1"></i> Kode Referensi IP
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $tab == 'sdsn' ? 'active' : '' }}" href="{{ route('guest.kode-referensi', ['tab' => 'sdsn']) }}">
                    <i class="fas fa-book me-1"></i> SDSN
                </a>
            </li>
        </ul>

        <!-- Search Bar -->
        <div class="card shadow-sm border-0 mb-4 rounded-3">
            <div class="card-body p-3">
                <form action="{{ route('guest.kode-referensi') }}" method="GET" class="d-flex gap-2">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <input type="text" name="search" class="form-control" placeholder="{{ $tab == 'sdsn' ? 'Cari standar data SDSN BPS (nama data, konsep, definisi)...' : ($tab == 'ip' ? 'Cari kode atau nama indikator pembangunan...' : 'Cari nama atau kode referensi...') }}" value="{{ $search }}">
                    <button type="submit" class="btn btn-primary px-4"><i class="fas fa-search me-1"></i> Cari</button>
                    @if($search)
                        <a href="{{ route('guest.kode-referensi', ['tab' => $tab]) }}" class="btn btn-outline-secondary"><i class="fas fa-redo"></i></a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Tab 1: Kecamatan -->
        @if($tab == 'wilayah')
        <div class="card border-0 border-start border-4 border-success shadow-sm rounded-3 mb-4 bg-white">
            <div class="card-body py-3 px-4">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success flex-shrink-0" style="width: 46px; height: 46px;">
                            <i class="fas fa-balance-scale fs-5"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold text-success mb-2" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                                Dasar Hukum Acuan
                            </div>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-1 text-dark" style="font-size: 0.9rem;">
                                <li class="d-flex align-items-center gap-2">
                                    <i class="fas fa-check-circle text-success flex-shrink-0" style="font-size: 0.78rem;"></i>
                                    <span class="fw-medium">Peraturan Menteri Dalam Negeri Nomor 58 Tahun 2021</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <i class="fas fa-check-circle text-success flex-shrink-0" style="font-size: 0.78rem;"></i>
                                    <span class="fw-medium">Keputusan Menteri Dalam Negeri Nomor 100.1.1-6117 Tahun 2022</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="pt-2 pt-lg-0 ps-lg-3 flex-shrink-0">
                        <a href="https://data.go.id/reference" target="_blank" rel="noopener noreferrer"
                           class="d-inline-flex align-items-center gap-2 text-decoration-none px-3 py-2 rounded-3 bg-success-subtle border border-success-subtle text-success-emphasis">
                            <i class="fas fa-globe text-success"></i>
                            <div class="lh-sm">
                                <div class="text-muted" style="font-size: 0.7rem;">Sumber</div>
                                <div class="fw-semibold text-success" style="font-size: 0.85rem;">
                                    data.go.id/reference <i class="fas fa-external-link-alt ms-1" style="font-size: 0.7rem;"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-map-marker-alt text-primary me-2"></i>Daftar Kode Wilayah Kecamatan (Kabupaten Madiun - 35.19)</h5>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Total: {{ count($districts) }} Kecamatan</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 60px;" class="text-center">No</th>
                            <th class="text-center" style="width: 130px;">Kode Kab/Kota</th>
                            <th class="text-center" style="width: 120px;">Kode Provinsi</th>
                            <th class="text-center" style="width: 160px;">Kode Kecamatan</th>
                            <th>Nama Kecamatan</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($districts as $index => $district)
                        <tr>
                            <td class="text-center text-muted">{{ $index + 1 }}</td>
                            <td class="text-center font-monospace small">{{ $district->kode_kabkota ?? '35.19' }}</td>
                            <td class="text-center font-monospace small">{{ $district->kode_provinsi ?? '35' }}</td>
                            <td class="text-center"><span class="badge bg-primary font-monospace fs-6">{{ $district->code }}</span></td>
                            <td class="fw-bold text-dark">{{ $district->name }}</td>
                            <td class="text-center"><span class="badge bg-success">Standar Nasional</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Data kecamatan tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Tab 2: Desa / Kelurahan -->
        @if($tab == 'desa')
        <div class="card border-0 border-start border-4 border-success shadow-sm rounded-3 mb-4 bg-white">
            <div class="card-body py-3 px-4">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success flex-shrink-0" style="width: 46px; height: 46px;">
                            <i class="fas fa-balance-scale fs-5"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold text-success mb-2" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                                Dasar Hukum Acuan
                            </div>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-1 text-dark" style="font-size: 0.9rem;">
                                <li class="d-flex align-items-center gap-2">
                                    <i class="fas fa-check-circle text-success flex-shrink-0" style="font-size: 0.78rem;"></i>
                                    <span class="fw-medium">Peraturan Menteri Dalam Negeri Nomor 58 Tahun 2021</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <i class="fas fa-check-circle text-success flex-shrink-0" style="font-size: 0.78rem;"></i>
                                    <span class="fw-medium">Keputusan Menteri Dalam Negeri Nomor 100.1.1-6117 Tahun 2022</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="pt-2 pt-lg-0 ps-lg-3 flex-shrink-0">
                        <a href="https://data.go.id/reference" target="_blank" rel="noopener noreferrer"
                           class="d-inline-flex align-items-center gap-2 text-decoration-none px-3 py-2 rounded-3 bg-success-subtle border border-success-subtle text-success-emphasis">
                            <i class="fas fa-globe text-success"></i>
                            <div class="lh-sm">
                                <div class="text-muted" style="font-size: 0.7rem;">Sumber</div>
                                <div class="fw-semibold text-success" style="font-size: 0.85rem;">
                                    data.go.id/reference <i class="fas fa-external-link-alt ms-1" style="font-size: 0.7rem;"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-home text-primary me-2"></i>Daftar Kode Wilayah Desa / Kelurahan</h5>
                <span class="badge bg-secondary">Total: {{ $villages->total() }} Desa/Kelurahan</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 60px;" class="text-center">No</th>
                            <th class="text-center" style="width: 180px;">Kode Wilayah</th>
                            <th>Nama Desa / Kelurahan</th>
                            <th>Kecamatan</th>
                            <th class="text-center">Tipe</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($villages as $index => $village)
                        @php
                            $cleanVillageCode = preg_replace('/\D/', '', (string) $village->code);
                            $digit7 = substr($cleanVillageCode, 6, 1);
                            $tipeWilayah = $digit7 === '1' ? 'Kelurahan' : ($digit7 === '2' ? 'Desa' : 'Desa / Kelurahan');
                            $kecName = ucwords(strtolower(str_ireplace('KEBON SARI', 'Kebonsari', (string) ($village->district_name ?? '-'))));
                        @endphp
                        <tr>
                            <td class="text-center text-muted">{{ $villages->firstItem() + $index }}</td>
                            <td class="text-center"><span class="badge bg-secondary font-monospace">{{ $village->code }}</span></td>
                            <td class="fw-bold text-dark">{{ $village->name }}</td>
                            <td class="text-muted"><span class="badge bg-light text-dark border">{{ $kecName }}</span></td>
                            <td class="text-center">
                                <span class="badge {{ $tipeWilayah === 'Kelurahan' ? 'bg-primary' : 'bg-info text-dark' }}">{{ $tipeWilayah }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Data desa/kelurahan tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($villages->hasPages())
                <div class="card-footer bg-white p-3 d-flex justify-content-center">
                    {{ $villages->withQueryString()->links() }}
                </div>
            @endif
        </div>
        @endif

        <!-- Tab 3: Puskesmas -->
        @if($tab == 'puskesmas')
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-start gap-3">
            <div class="bg-success text-white rounded-3 p-2 px-3 mt-1"><i class="fas fa-balance-scale"></i></div>
            <div>
                <div class="text-uppercase fw-bold small text-success mb-1">Dasar Hukum Acuan</div>
                <div class="small text-dark">
                    Keputusan Menteri Kesehatan RI Nomor <strong>HK.01.07/MENKES/2099/2023</strong> tentang Data Pusat Kesehatan Masyarakat Teregistrasi (26 Puskesmas di Kabupaten Madiun).
                </div>
            </div>
        </div>
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-clinic-medical text-primary me-2"></i>Daftar Kode Referensi Puskesmas Kabupaten Madiun</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 60px;" class="text-center">No</th>
                            <th class="text-center" style="width: 160px;">Kode Faskes (Kemenkes)</th>
                            <th>Nama Puskesmas</th>
                            <th>Kecamatan</th>
                            <th class="text-center">Jenis Layanan</th>
                            <th>Alamat / Wilayah Kerja</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($puskesmas as $index => $item)
                        <tr>
                            <td class="text-center text-muted">{{ $index + 1 }}</td>
                            <td class="text-center"><span class="badge bg-danger font-monospace">{{ $item['kode'] }}</span></td>
                            <td class="fw-bold text-dark">{{ $item['nama'] }}</td>
                            <td><span class="badge bg-light text-dark border">Kec. {{ $item['kecamatan'] }}</span></td>
                            <td class="text-center">
                                <span class="badge {{ $item['tipe'] == 'Rawat Inap' ? 'bg-success' : 'bg-primary' }}">
                                    {{ $item['tipe'] }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $item['alamat'] }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Data puskesmas tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Tab 4: Kode Referensi Indikator Pembangunan (Bappenas data.go.id/reference) -->
        @if($tab == 'ip')
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-start gap-3">
            <div class="bg-success text-white rounded-3 p-2 px-3 mt-1"><i class="fas fa-balance-scale"></i></div>
            <div>
                <div class="text-uppercase fw-bold small text-success mb-1">Dasar Hukum Acuan</div>
                <div class="small text-dark">
                    {{ $ipMeta['regulation'] }} &bull; Tanggal Rilis: <strong>{{ $ipMeta['release_date'] }}</strong> (Sumber API: <code>data.go.id/reference</code>).
                </div>
            </div>
        </div>
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden mb-4">
            <div class="card-header bg-white py-3 border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-chart-bar text-primary me-2"></i>Kode Referensi Indikator Pembangunan (Bappenas)
                    </h5>
                    <small class="text-muted">Tarikan langsung dari API Portal Satu Data Indonesia (data.go.id/reference)</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                        <i class="fas fa-sync-alt me-1"></i> API data.go.id
                    </span>
                    <span class="badge bg-secondary">Total: {{ number_format($ipTotal, 0, ',', '.') }} Indikator</span>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 50px;" class="text-center">No</th>
                            <th class="text-center" style="width: 130px;">Kode Indikator</th>
                            <th style="min-width: 220px;">Nama Indikator</th>
                            <th class="text-center" style="width: 110px;">Parent/Child</th>
                            <th style="min-width: 280px;">Definisi</th>
                            <th style="min-width: 240px;">Rumus Perhitungan</th>
                            <th class="text-center" style="width: 110px;">Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ipData as $index => $item)
                        @php
                            $rowNumIp = (($ipPage - 1) * 15) + $index + 1;
                        @endphp
                        <tr>
                            <td class="text-center text-muted small">{{ $rowNumIp }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">{{ $item['KodeIndikator'] ?? '-' }}</span>
                            </td>
                            <td class="fw-bold text-dark small">{{ $item['NamaIndikator'] ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge {{ ($item['Parent/Child'] ?? '') === 'Parent' ? 'bg-info text-dark' : 'bg-light text-dark border' }}">
                                    {{ $item['Parent/Child'] ?? '-' }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $item['Definisi'] ?? '-' }}</td>
                            <td class="small text-muted">{{ $item['RumusPerhitungan'] ?? '-' }}</td>
                            <td class="text-center"><span class="badge bg-light text-dark border">{{ $item['Satuan'] ?? '-' }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-search fa-2x mb-2 text-muted"></i>
                                <p class="mb-0">Data Kode Referensi Indikator Pembangunan tidak ditemukan atau koneksi API sedang tidak tersedia.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($ipLastPage > 1)
            <div class="card-footer bg-white p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="small text-muted">
                    Menampilkan halaman <strong>{{ $ipPage }}</strong> dari <strong>{{ $ipLastPage }}</strong> (Total: {{ number_format($ipTotal, 0, ',', '.') }} data)
                </span>
                <nav aria-label="IP Pagination">
                    <ul class="pagination pagination-sm mb-0">
                        @if($ipPage > 1)
                        <li class="page-item">
                            <a class="page-link" href="{{ route('guest.kode-referensi', ['tab' => 'ip', 'search' => $search, 'ip_page' => $ipPage - 1]) }}">&laquo; Sebelumnya</a>
                        </li>
                        @else
                        <li class="page-item disabled"><span class="page-link">&laquo; Sebelumnya</span></li>
                        @endif

                        <li class="page-item active"><span class="page-link">{{ $ipPage }}</span></li>

                        @if($ipPage < $ipLastPage)
                        <li class="page-item">
                            <a class="page-link" href="{{ route('guest.kode-referensi', ['tab' => 'ip', 'search' => $search, 'ip_page' => $ipPage + 1]) }}">Berikutnya &raquo;</a>
                        </li>
                        @else
                        <li class="page-item disabled"><span class="page-link">Berikutnya &raquo;</span></li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif
        </div>
        @endif

        <!-- Tab 5: Standar Data Statistik Nasional (SDSN BPS) -->
        @if($tab == 'sdsn')
        <div class="card border-0 border-start border-4 border-success shadow-sm rounded-3 mb-4 bg-white">
            <div class="card-body py-3 px-4">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success flex-shrink-0" style="width: 46px; height: 46px;">
                            <i class="fas fa-database fs-5"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold text-success mb-2" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                                Sumber Data
                            </div>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-1 text-dark" style="font-size: 0.9rem;">
                                <li class="d-flex align-items-center gap-2">
                                    <i class="fas fa-check-circle text-success flex-shrink-0" style="font-size: 0.78rem;"></i>
                                    <span class="fw-medium">Badan Pusat Statistik (BPS) — Data Nucleus for Analytics (DNA BPS)</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <i class="fas fa-check-circle text-success flex-shrink-0" style="font-size: 0.78rem;"></i>
                                    <span class="fw-medium">Keputusan Kepala BPS Nomor 846 Tahun 2024 tentang Standar Data Statistik Nasional (SDSN)</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="pt-2 pt-lg-0 ps-lg-3 flex-shrink-0">
                        <a href="https://dna.web.bps.go.id" target="_blank" rel="noopener noreferrer"
                           class="d-inline-flex align-items-center gap-2 text-decoration-none px-3 py-2 rounded-3 bg-success-subtle border border-success-subtle text-success-emphasis">
                            <i class="fas fa-globe text-success"></i>
                            <div class="lh-sm">
                                <div class="text-muted" style="font-size: 0.7rem;">Sumber API</div>
                                <div class="fw-semibold text-success" style="font-size: 0.85rem;">
                                    dna.web.bps.go.id <i class="fas fa-external-link-alt ms-1" style="font-size: 0.7rem;"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @php
            $parseSdsnCodedList = function (?string $raw): array {
                $raw = trim((string) $raw);
                if ($raw === '' || $raw === '-') {
                    return [];
                }
                $parts = preg_split('/\r\n|\r|\n|;/', $raw);
                $items = [];
                foreach ($parts as $part) {
                    $part = trim($part, " \t\n\r\0\x0B;");
                    if ($part === '') {
                        continue;
                    }
                    if (preg_match('/^\[([^\]]+)\]\s*(.+)$/', $part, $m)) {
                        $items[] = [
                            'code' => trim($m[1]),
                            'label' => trim($m[2]),
                        ];
                    } else {
                        $items[] = [
                            'code' => null,
                            'label' => $part,
                        ];
                    }
                }
                return $items;
            };
        @endphp
        <style>
            .sdsn-table thead th {
                font-size: 0.76rem;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                font-weight: 600;
                padding: 0.85rem 0.75rem;
                white-space: nowrap;
                border-bottom: 0;
            }
            .sdsn-table tbody td {
                padding: 0.9rem 0.75rem;
                border-color: #eef2f6;
                line-height: 1.5;
            }
            .sdsn-table tbody tr:hover {
                background-color: #f8fafc;
            }
            .sdsn-code-pill {
                display: inline-block;
                font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                font-size: 0.78rem;
                font-weight: 600;
                letter-spacing: 0.02em;
                padding: 0.3rem 0.6rem;
                border-radius: 0.45rem;
                background-color: #eff6ff;
                color: #1d4ed8;
                border: 1px solid #bfdbfe;
                white-space: nowrap;
            }
            .sdsn-chip-list {
                display: flex;
                flex-direction: column;
                gap: 0.35rem;
            }
            .sdsn-chip-item {
                display: flex;
                align-items: flex-start;
                gap: 0.4rem;
                font-size: 0.82rem;
                line-height: 1.4;
                color: #334155;
            }
            .sdsn-subcode {
                display: inline-block;
                flex-shrink: 0;
                font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                font-size: 0.7rem;
                font-weight: 600;
                padding: 0.12rem 0.4rem;
                border-radius: 0.3rem;
                background-color: #f1f5f9;
                color: #475569;
                border: 1px solid #e2e8f0;
                margin-top: 1px;
            }
            .sdsn-subcode-konsep {
                background-color: #ecfdf5;
                color: #047857;
                border-color: #a7f3d0;
            }
            .sdsn-mobile-card {
                padding: 1rem 1.15rem;
                border-bottom: 1px solid #eef2f6;
            }
            .sdsn-mobile-card:last-child {
                border-bottom: 0;
            }
            .sdsn-mobile-label {
                font-size: 0.7rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #64748b;
                margin-bottom: 0.25rem;
            }
        </style>
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden mb-4">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-database text-primary me-2"></i>Standar Data Statistik Nasional (SDSN BPS)
                    </h5>
                    <small class="text-muted">Tarikan langsung dari API DNA BPS Republik Indonesia (dna.web.bps.go.id)</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                        <i class="fas fa-check-circle me-1"></i> Terintegrasi API Live
                    </span>
                    <span class="badge bg-secondary">Total: {{ number_format($sdsnTotal, 0, ',', '.') }} Standar Data</span>
                </div>
            </div>

            <!-- Desktop Table View -->
            <div class="table-responsive d-none d-lg-block">
                <table class="table table-hover align-top mb-0 sdsn-table">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 48px;" class="text-center">No</th>
                            <th style="width: 115px;" class="text-center">Kode SDS</th>
                            <th style="width: 18%; min-width: 175px;">Nama Data</th>
                            <th style="width: 14%; min-width: 150px;">Konsep</th>
                            <th style="width: 24%; min-width: 220px;">Definisi</th>
                            <th style="width: 22%; min-width: 210px;">Klasifikasi Penyajian</th>
                            <th style="width: 90px;" class="text-center">Ukuran</th>
                            <th style="width: 90px;" class="text-center">Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sdsnData as $index => $item)
                        @php
                            $rowNum = (($sdsnPage - 1) * 15) + $index + 1;
                            $kodesds = $item['kode_sds'] ?? ($item['code'] ?? '-');
                            $namadata = $item['nama_data'] ?? ($item['data_name'] ?? '-');
                            $konsepItems = $parseSdsnCodedList($item['konsep'] ?? ($item['concept'] ?? ''));
                            $definisi = trim((string) ($item['definisi'] ?? ($item['definition'] ?? '-')));
                            $klasifikasiItems = $parseSdsnCodedList($item['klasifikasi_penyajian'] ?? ($item['klasifikasi'] ?? ''));
                            $ukuran = trim((string) ($item['ukuran'] ?? '-'));
                            $satuan = trim((string) ($item['satuan'] ?? '-'));
                        @endphp
                        <tr>
                            <td class="text-center text-muted small fw-medium">{{ $rowNum }}</td>
                            <td class="text-center">
                                <span class="sdsn-code-pill">{{ $kodesds }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark text-capitalize" style="font-size: 0.9rem;">{{ $namadata }}</div>
                            </td>
                            <td>
                                @if(count($konsepItems) > 0)
                                    <div class="sdsn-chip-list">
                                        @foreach($konsepItems as $kItem)
                                        <div class="sdsn-chip-item">
                                            @if($kItem['code'])
                                                <span class="sdsn-subcode sdsn-subcode-konsep">{{ $kItem['code'] }}</span>
                                            @endif
                                            <span class="text-capitalize">{{ $kItem['label'] }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="small text-secondary" style="line-height: 1.55;">{{ $definisi !== '' ? $definisi : '-' }}</td>
                            <td>
                                @if(count($klasifikasiItems) > 0)
                                    <div class="sdsn-chip-list">
                                        @foreach($klasifikasiItems as $klItem)
                                        <div class="sdsn-chip-item">
                                            @if($klItem['code'])
                                                <span class="sdsn-subcode">{{ $klItem['code'] }}</span>
                                            @endif
                                            <span class="text-capitalize">{{ $klItem['label'] }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($ukuran !== '' && $ukuran !== '-')
                                    <span class="badge bg-light text-dark border fw-medium text-capitalize px-2 py-1">{{ $ukuran }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($satuan !== '' && $satuan !== '-')
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-medium text-capitalize px-2 py-1">{{ $satuan }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-search fa-2x mb-2 text-muted"></i>
                                <p class="mb-0">Standar data SDSN tidak ditemukan untuk kriteria pencarian ini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile & Tablet Responsive Card View -->
            <div class="d-lg-none">
                @forelse($sdsnData as $index => $item)
                @php
                    $rowNum = (($sdsnPage - 1) * 15) + $index + 1;
                    $kodesds = $item['kode_sds'] ?? ($item['code'] ?? '-');
                    $namadata = $item['nama_data'] ?? ($item['data_name'] ?? '-');
                    $konsepItems = $parseSdsnCodedList($item['konsep'] ?? ($item['concept'] ?? ''));
                    $definisi = trim((string) ($item['definisi'] ?? ($item['definition'] ?? '-')));
                    $klasifikasiItems = $parseSdsnCodedList($item['klasifikasi_penyajian'] ?? ($item['klasifikasi'] ?? ''));
                    $ukuran = trim((string) ($item['ukuran'] ?? '-'));
                    $satuan = trim((string) ($item['satuan'] ?? '-'));
                @endphp
                <div class="sdsn-mobile-card bg-white">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small fw-semibold">#{{ $rowNum }}</span>
                            <span class="sdsn-code-pill">{{ $kodesds }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            @if($ukuran !== '' && $ukuran !== '-')
                                <span class="badge bg-light text-dark border fw-medium text-capitalize">{{ $ukuran }}</span>
                            @endif
                            @if($satuan !== '' && $satuan !== '-')
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-medium text-capitalize">{{ $satuan }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="fw-bold text-dark text-capitalize mb-2" style="font-size: 0.96rem;">{{ $namadata }}</div>

                    <div class="mb-2">
                        <div class="sdsn-mobile-label">Definisi</div>
                        <div class="small text-secondary" style="line-height: 1.55;">{{ $definisi !== '' ? $definisi : '-' }}</div>
                    </div>

                    <div class="row g-2 pt-1">
                        <div class="col-12 col-sm-5">
                            <div class="sdsn-mobile-label">Konsep</div>
                            @if(count($konsepItems) > 0)
                                <div class="sdsn-chip-list">
                                    @foreach($konsepItems as $kItem)
                                    <div class="sdsn-chip-item">
                                        @if($kItem['code'])
                                            <span class="sdsn-subcode sdsn-subcode-konsep">{{ $kItem['code'] }}</span>
                                        @endif
                                        <span class="text-capitalize">{{ $kItem['label'] }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </div>
                        <div class="col-12 col-sm-7">
                            <div class="sdsn-mobile-label">Klasifikasi Penyajian</div>
                            @if(count($klasifikasiItems) > 0)
                                <div class="sdsn-chip-list">
                                    @foreach($klasifikasiItems as $klItem)
                                    <div class="sdsn-chip-item">
                                        @if($klItem['code'])
                                            <span class="sdsn-subcode">{{ $klItem['code'] }}</span>
                                        @endif
                                        <span class="text-capitalize">{{ $klItem['label'] }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5 text-muted px-3">
                    <i class="fas fa-search fa-2x mb-2 text-muted"></i>
                    <p class="mb-0">Standar data SDSN tidak ditemukan untuk kriteria pencarian ini.</p>
                </div>
                @endforelse
            </div>

            @if($sdsnLastPage > 1)
            <div class="card-footer bg-white p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="small text-muted">
                    Menampilkan halaman <strong>{{ $sdsnPage }}</strong> dari <strong>{{ $sdsnLastPage }}</strong> (Total: {{ number_format($sdsnTotal, 0, ',', '.') }} data)
                </span>
                <nav aria-label="SDSN Pagination">
                    <ul class="pagination pagination-sm mb-0">
                        @if($sdsnPage > 1)
                        <li class="page-item">
                            <a class="page-link" href="{{ route('guest.kode-referensi', ['tab' => 'sdsn', 'search' => $search, 'sdsn_page' => $sdsnPage - 1]) }}">&laquo; Sebelumnya</a>
                        </li>
                        @else
                        <li class="page-item disabled"><span class="page-link">&laquo; Sebelumnya</span></li>
                        @endif

                        <li class="page-item active"><span class="page-link">{{ $sdsnPage }}</span></li>

                        @if($sdsnPage < $sdsnLastPage)
                        <li class="page-item">
                            <a class="page-link" href="{{ route('guest.kode-referensi', ['tab' => 'sdsn', 'search' => $search, 'sdsn_page' => $sdsnPage + 1]) }}">Berikutnya &raquo;</a>
                        </li>
                        @else
                        <li class="page-item disabled"><span class="page-link">Berikutnya &raquo;</span></li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif
        </div>
        @endif
    </div>
</section>
@endsection
