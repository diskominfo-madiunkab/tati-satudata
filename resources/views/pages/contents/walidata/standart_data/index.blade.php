@extends('pages.main.layout')

@section('content')
<div class="pagetitle">
    <h1>Master Standar Data</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/d_walidata">Dashboard</a></li>
            <li class="breadcrumb-item active">Master Standar Data</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <!-- KPI Summary Row -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card info-card sales-card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Standar Data</h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary text-white">
                            <i class="bi bi-database"></i>
                        </div>
                        <div class="ps-3">
                            <h6>{{ number_format($totalStandar) }}</h6>
                            <span class="text-muted small pt-2">Standar Valid &amp; Unik</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card info-card revenue-card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Standar Berkodifikasi</h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success text-white">
                            <i class="bi bi-upc-scan"></i>
                        </div>
                        <div class="ps-3">
                            <h6>{{ number_format($totalDenganKode) }}</h6>
                            <span class="text-success small pt-1 fw-bold">Memiliki Kode Standar</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card info-card customers-card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Referensi SDSN BPS</h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-info text-white">
                            <i class="bi bi-globe"></i>
                        </div>
                        <div class="ps-3">
                            <h6>Aktif</h6>
                            <span class="text-muted small pt-2">Terintegrasi DNA BPS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body pt-3">
                    @php
                        $activeSdsnTab = request()->has('sdsn_page') || request()->has('sdsn_search') || request('tab') === 'sdsn';
                    @endphp
                    <!-- Default Tabs -->
                    <ul class="nav nav-tabs nav-tabs-bordered" id="standarTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ !$activeSdsnTab ? 'active' : '' }}" id="daerah-tab" data-bs-toggle="tab" data-bs-target="#tab-daerah" type="button" role="tab">
                                <i class="bi bi-hdd-stack me-1"></i> Database Standar Data Daerah
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeSdsnTab ? 'active' : '' }}" id="sdsn-tab" data-bs-toggle="tab" data-bs-target="#tab-sdsn" type="button" role="tab">
                                <i class="bi bi-cloud-arrow-down me-1"></i> Referensi SDSN BPS (DNA)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content pt-3">
                        <!-- Tab 1: Database Standar Data Daerah -->
                        <div class="tab-pane fade {{ !$activeSdsnTab ? 'show active' : '' }}" id="tab-daerah" role="tabpanel">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <form action="{{ route('walidata.standar-data.index') }}" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1" style="max-width: 680px;">
                                    <div class="input-group flex-grow-1" style="min-width: 240px;">
                                        <input type="text" name="search" class="form-control" placeholder="Cari konsep, definisi, kode, ukuran..." value="{{ request('search') }}">
                                        <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
                                        @if(request('search') || (($filter ?? 'valid') !== 'valid'))
                                            <a href="{{ route('walidata.standar-data.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x"></i> Reset</a>
                                        @endif
                                    </div>
                                    <select name="filter" class="form-select" style="width: auto; min-width: 185px;" onchange="this.form.submit()">
                                        <option value="valid" {{ ($filter ?? 'valid') === 'valid' ? 'selected' : '' }}>Standar Valid &amp; Unik</option>
                                        <option value="coded" {{ ($filter ?? 'valid') === 'coded' ? 'selected' : '' }}>Berkode Standar Saja</option>
                                        <option value="all" {{ ($filter ?? 'valid') === 'all' ? 'selected' : '' }}>Semua Baris (Mentah)</option>
                                    </select>
                                </form>

                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahStandar">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Standar Data
                                </button>
                            </div>

                            <!-- Desktop Table View -->
                            <div class="table-responsive d-none d-lg-block border rounded-3">
                                <table class="table table-hover align-top mb-0 walidata-sdsn-table">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 48px;">No</th>
                                            <th class="text-center" style="width: 120px;">Kode Standar</th>
                                            <th style="width: 20%; min-width: 185px;">Konsep</th>
                                            <th style="width: 30%; min-width: 240px;">Definisi</th>
                                            <th style="width: 15%; min-width: 140px;">Klasifikasi</th>
                                            <th class="text-center" style="width: 95px;">Ukuran</th>
                                            <th class="text-center" style="width: 105px;">Satuan</th>
                                            <th class="text-center" style="width: 96px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($standarData as $idx => $item)
                                        @php
                                            $kodeVal = trim((string) ($item->kode ?? ''));
                                            $ukuranVal = trim((string) ($item->ukuran ?? ''));
                                            $satuanVal = trim((string) ($item->satuan ?? ''));
                                            $klasifikasiVal = trim((string) ($item->klasifikasi ?? ''));
                                            $definisiVal = trim((string) ($item->definisi ?? ''));
                                        @endphp
                                            <tr>
                                                <td class="text-center text-muted small fw-medium">{{ $standarData->firstItem() + $idx }}</td>
                                                <td class="text-center">
                                                    @if($kodeVal !== '' && $kodeVal !== '-')
                                                        <span class="wsdsn-code-pill">{{ $kodeVal }}</span>
                                                    @else
                                                        <span class="text-muted small">-</span>
                                                    @endif
                                                </td>
                                                <td class="fw-semibold text-dark" style="font-size: 0.88rem; line-height: 1.45;">{{ $item->konsep }}</td>
                                                <td class="small text-secondary" style="line-height: 1.55;">
                                                    {{ $definisiVal !== '' && $definisiVal !== '-' ? Str::limit($definisiVal, 160) : '-' }}
                                                </td>
                                                <td>
                                                    @if($klasifikasiVal !== '' && $klasifikasiVal !== '-')
                                                        <span class="badge bg-light text-secondary border fw-normal text-wrap text-start lh-sm px-2 py-1">{{ $klasifikasiVal }}</span>
                                                    @else
                                                        <span class="text-muted small">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($ukuranVal !== '' && $ukuranVal !== '-')
                                                        <span class="badge bg-light text-dark border fw-medium text-capitalize px-2 py-1">{{ $ukuranVal }}</span>
                                                    @else
                                                        <span class="text-muted small">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($satuanVal !== '' && $satuanVal !== '-')
                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-medium text-capitalize px-2 py-1">{{ $satuanVal }}</span>
                                                    @else
                                                        <span class="text-muted small">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-inline-flex align-items-center gap-1">
                                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                            onclick="editStandar({{ json_encode($item) }})"
                                                            title="Edit Standar Data">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                            onclick="confirmDelete({{ $item->id }}, '{{ addslashes($item->konsep) }}')"
                                                            title="Hapus Standar Data">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-5 text-muted">
                                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                                    Tidak ada data standar ditemukan.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Mobile & Tablet Responsive Card View -->
                            <div class="d-lg-none">
                                @forelse($standarData as $idx => $item)
                                @php
                                    $kodeVal = trim((string) ($item->kode ?? ''));
                                    $ukuranVal = trim((string) ($item->ukuran ?? ''));
                                    $satuanVal = trim((string) ($item->satuan ?? ''));
                                    $klasifikasiVal = trim((string) ($item->klasifikasi ?? ''));
                                    $definisiVal = trim((string) ($item->definisi ?? ''));
                                @endphp
                                <div class="wsdsn-mobile-card">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-muted small fw-semibold">#{{ $standarData->firstItem() + $idx }}</span>
                                            @if($kodeVal !== '' && $kodeVal !== '-')
                                                <span class="wsdsn-code-pill">{{ $kodeVal }}</span>
                                            @endif
                                        </div>
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                onclick="editStandar({{ json_encode($item) }})"
                                                title="Edit Standar Data">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="confirmDelete({{ $item->id }}, '{{ addslashes($item->konsep) }}')"
                                                title="Hapus Standar Data">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="fw-bold text-dark mb-2" style="line-height: 1.4;">{{ $item->konsep }}</div>
                                    <div class="mb-2">
                                        <div class="wsdsn-mobile-label">Definisi</div>
                                        <div class="small text-secondary" style="line-height: 1.55;">
                                            {{ $definisiVal !== '' && $definisiVal !== '-' ? Str::limit($definisiVal, 200) : '-' }}
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 pt-1">
                                        @if($klasifikasiVal !== '' && $klasifikasiVal !== '-')
                                            <span class="badge bg-light text-secondary border fw-normal">Klasifikasi: {{ $klasifikasiVal }}</span>
                                        @endif
                                        @if($ukuranVal !== '' && $ukuranVal !== '-')
                                            <span class="badge bg-light text-dark border fw-medium text-capitalize">{{ $ukuranVal }}</span>
                                        @endif
                                        @if($satuanVal !== '' && $satuanVal !== '-')
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-medium text-capitalize">{{ $satuanVal }}</span>
                                        @endif
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-4 text-muted border rounded-3">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Tidak ada data standar ditemukan.
                                </div>
                                @endforelse
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                                <div class="text-muted small">
                                    Menampilkan {{ $standarData->firstItem() ?? 0 }} s.d. {{ $standarData->lastItem() ?? 0 }} dari {{ $standarData->total() }} Standar Data
                                </div>
                                <div>
                                    {{ $standarData->links() }}
                                </div>
                            </div>
                        </div>

                        <!-- Tab 2: Referensi SDSN BPS -->
                        <div class="tab-pane fade {{ $activeSdsnTab ? 'show active' : '' }}" id="tab-sdsn" role="tabpanel">
                            @php
                                $parseWalidataSdsnList = function (?string $raw): array {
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
                                .walidata-sdsn-table thead th {
                                    font-size: 0.74rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.04em;
                                    font-weight: 700;
                                    color: #334155;
                                    padding: 0.85rem 0.75rem;
                                    white-space: nowrap;
                                    background-color: #f8fafc;
                                    border-bottom: 2px solid #e2e8f0;
                                }
                                .walidata-sdsn-table tbody td {
                                    padding: 0.85rem 0.75rem;
                                    border-color: #eef2f6;
                                    line-height: 1.5;
                                }
                                .walidata-sdsn-table tbody tr:hover {
                                    background-color: #f8fafc;
                                }
                                .wsdsn-code-pill {
                                    display: inline-block;
                                    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                                    font-size: 0.78rem;
                                    font-weight: 600;
                                    letter-spacing: 0.02em;
                                    padding: 0.28rem 0.58rem;
                                    border-radius: 0.4rem;
                                    background-color: #eff6ff;
                                    color: #1d4ed8;
                                    border: 1px solid #bfdbfe;
                                    white-space: nowrap;
                                }
                                .wsdsn-chip-list {
                                    display: flex;
                                    flex-direction: column;
                                    gap: 0.35rem;
                                }
                                .wsdsn-chip-item {
                                    display: flex;
                                    align-items: flex-start;
                                    gap: 0.4rem;
                                    font-size: 0.82rem;
                                    line-height: 1.4;
                                    color: #334155;
                                }
                                .wsdsn-subcode {
                                    display: inline-block;
                                    flex-shrink: 0;
                                    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                                    font-size: 0.7rem;
                                    font-weight: 600;
                                    padding: 0.1rem 0.38rem;
                                    border-radius: 0.28rem;
                                    background-color: #f1f5f9;
                                    color: #475569;
                                    border: 1px solid #e2e8f0;
                                    margin-top: 1px;
                                }
                                .wsdsn-subcode-konsep {
                                    background-color: #ecfdf5;
                                    color: #047857;
                                    border-color: #a7f3d0;
                                }
                                .wsdsn-mobile-card {
                                    padding: 1rem;
                                    border: 1px solid #e2e8f0;
                                    border-radius: 0.5rem;
                                    background-color: #fff;
                                    margin-bottom: 0.75rem;
                                }
                                .wsdsn-mobile-label {
                                    font-size: 0.7rem;
                                    font-weight: 700;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                    color: #64748b;
                                    margin-bottom: 0.25rem;
                                }
                            </style>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <form action="{{ route('walidata.standar-data.index') }}" method="GET" class="d-flex gap-2 flex-grow-1" style="max-width: 520px;">
                                    <input type="hidden" name="tab" value="sdsn">
                                    <div class="input-group">
                                        <input type="text" name="sdsn_search" class="form-control" placeholder="Cari kode SDS atau nama standar data..." value="{{ $sdsnSearch ?? '' }}">
                                        <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
                                        @if(!empty($sdsnSearch))
                                            <a href="{{ route('walidata.standar-data.index', ['tab' => 'sdsn']) }}" class="btn btn-outline-secondary"><i class="bi bi-x"></i> Reset</a>
                                        @endif
                                    </div>
                                </form>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-2">
                                        Total API SDSN: {{ number_format($sdsnTotal ?? 0, 0, ',', '.') }}
                                    </span>
                                    <a href="https://dna.web.bps.go.id/docs?api-docs.json" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Dokumentasi DNA BPS
                                    </a>
                                </div>
                            </div>

                            <!-- Desktop Table View -->
                            <div class="table-responsive d-none d-lg-block border rounded-3">
                                <table class="table table-hover align-top mb-0 walidata-sdsn-table">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 48px;">No</th>
                                            <th class="text-center" style="width: 112px;">Kode SDS</th>
                                            <th style="width: 17%; min-width: 170px;">Nama Data</th>
                                            <th style="width: 14%; min-width: 145px;">Konsep</th>
                                            <th style="width: 24%; min-width: 220px;">Definisi</th>
                                            <th style="width: 22%; min-width: 210px;">Klasifikasi Penyajian</th>
                                            <th class="text-center" style="width: 90px;">Ukuran</th>
                                            <th class="text-center" style="width: 90px;">Satuan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse(($sdsnData ?? []) as $idx => $sdsnItem)
                                        @php
                                            $sdsnNo = ((($sdsnPage ?? 1) - 1) * 15) + $idx + 1;
                                            $kodeSds = $sdsnItem['kode_sds'] ?? ($sdsnItem['code'] ?? '-');
                                            $namaData = $sdsnItem['nama_data'] ?? ($sdsnItem['data_name'] ?? '-');
                                            $konsepItems = $parseWalidataSdsnList($sdsnItem['konsep'] ?? ($sdsnItem['concept'] ?? ''));
                                            $definisi = trim((string) ($sdsnItem['definisi'] ?? ($sdsnItem['definition'] ?? '-')));
                                            $klasifikasiItems = $parseWalidataSdsnList($sdsnItem['klasifikasi_penyajian'] ?? ($sdsnItem['klasifikasi'] ?? ''));
                                            $ukuran = trim((string) ($sdsnItem['ukuran'] ?? '-'));
                                            $satuan = trim((string) ($sdsnItem['satuan'] ?? '-'));
                                        @endphp
                                        <tr>
                                            <td class="text-center text-muted small fw-medium">{{ $sdsnNo }}</td>
                                            <td class="text-center">
                                                <span class="wsdsn-code-pill">{{ $kodeSds }}</span>
                                            </td>
                                            <td class="fw-semibold text-dark text-capitalize" style="font-size: 0.88rem;">{{ $namaData }}</td>
                                            <td>
                                                @if(count($konsepItems) > 0)
                                                    <div class="wsdsn-chip-list">
                                                        @foreach($konsepItems as $kItem)
                                                        <div class="wsdsn-chip-item">
                                                            @if($kItem['code'])
                                                                <span class="wsdsn-subcode wsdsn-subcode-konsep">{{ $kItem['code'] }}</span>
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
                                                    <div class="wsdsn-chip-list">
                                                        @foreach($klasifikasiItems as $klItem)
                                                        <div class="wsdsn-chip-item">
                                                            @if($klItem['code'])
                                                                <span class="wsdsn-subcode">{{ $klItem['code'] }}</span>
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
                                            <td colspan="8" class="text-center py-4 text-muted">
                                                <i class="bi bi-cloud-slash fs-3 d-block mb-2"></i>
                                                Data Referensi SDSN BPS tidak ditemukan atau koneksi API sedang tidak tersedia.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Mobile & Tablet Responsive Card View -->
                            <div class="d-lg-none">
                                @forelse(($sdsnData ?? []) as $idx => $sdsnItem)
                                @php
                                    $sdsnNo = ((($sdsnPage ?? 1) - 1) * 15) + $idx + 1;
                                    $kodeSds = $sdsnItem['kode_sds'] ?? ($sdsnItem['code'] ?? '-');
                                    $namaData = $sdsnItem['nama_data'] ?? ($sdsnItem['data_name'] ?? '-');
                                    $konsepItems = $parseWalidataSdsnList($sdsnItem['konsep'] ?? ($sdsnItem['concept'] ?? ''));
                                    $definisi = trim((string) ($sdsnItem['definisi'] ?? ($sdsnItem['definition'] ?? '-')));
                                    $klasifikasiItems = $parseWalidataSdsnList($sdsnItem['klasifikasi_penyajian'] ?? ($sdsnItem['klasifikasi'] ?? ''));
                                    $ukuran = trim((string) ($sdsnItem['ukuran'] ?? '-'));
                                    $satuan = trim((string) ($sdsnItem['satuan'] ?? '-'));
                                @endphp
                                <div class="wsdsn-mobile-card">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-muted small fw-semibold">#{{ $sdsnNo }}</span>
                                            <span class="wsdsn-code-pill">{{ $kodeSds }}</span>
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
                                    <div class="fw-bold text-dark text-capitalize mb-2">{{ $namaData }}</div>
                                    <div class="mb-2">
                                        <div class="wsdsn-mobile-label">Definisi</div>
                                        <div class="small text-secondary" style="line-height: 1.55;">{{ $definisi !== '' ? $definisi : '-' }}</div>
                                    </div>
                                    <div class="row g-2 pt-1">
                                        <div class="col-12 col-sm-5">
                                            <div class="wsdsn-mobile-label">Konsep</div>
                                            @if(count($konsepItems) > 0)
                                                <div class="wsdsn-chip-list">
                                                    @foreach($konsepItems as $kItem)
                                                    <div class="wsdsn-chip-item">
                                                        @if($kItem['code'])
                                                            <span class="wsdsn-subcode wsdsn-subcode-konsep">{{ $kItem['code'] }}</span>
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
                                            <div class="wsdsn-mobile-label">Klasifikasi Penyajian</div>
                                            @if(count($klasifikasiItems) > 0)
                                                <div class="wsdsn-chip-list">
                                                    @foreach($klasifikasiItems as $klItem)
                                                    <div class="wsdsn-chip-item">
                                                        @if($klItem['code'])
                                                            <span class="wsdsn-subcode">{{ $klItem['code'] }}</span>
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
                                <div class="text-center py-4 text-muted border rounded-3">
                                    <i class="bi bi-cloud-slash fs-3 d-block mb-2"></i>
                                    Data Referensi SDSN BPS tidak ditemukan atau koneksi API sedang tidak tersedia.
                                </div>
                                @endforelse
                            </div>

                            @if(($sdsnLastPage ?? 1) > 1)
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                                <div class="text-muted small">
                                    Halaman <strong>{{ $sdsnPage ?? 1 }}</strong> dari <strong>{{ $sdsnLastPage ?? 1 }}</strong> (Total: {{ number_format($sdsnTotal ?? 0, 0, ',', '.') }} data)
                                </div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0">
                                        @if(($sdsnPage ?? 1) > 1)
                                            <li class="page-item"><a class="page-link" href="{{ route('walidata.standar-data.index', ['tab' => 'sdsn', 'sdsn_search' => $sdsnSearch ?? '', 'sdsn_page' => ($sdsnPage ?? 1) - 1]) }}">&laquo; Sebelumnya</a></li>
                                        @else
                                            <li class="page-item disabled"><span class="page-link">&laquo; Sebelumnya</span></li>
                                        @endif
                                        <li class="page-item active"><span class="page-link">{{ $sdsnPage ?? 1 }}</span></li>
                                        @if(($sdsnPage ?? 1) < ($sdsnLastPage ?? 1))
                                            <li class="page-item"><a class="page-link" href="{{ route('walidata.standar-data.index', ['tab' => 'sdsn', 'sdsn_search' => $sdsnSearch ?? '', 'sdsn_page' => ($sdsnPage ?? 1) + 1]) }}">Berikutnya &raquo;</a></li>
                                        @else
                                            <li class="page-item disabled"><span class="page-link">Berikutnya &raquo;</span></li>
                                        @endif
                                    </ul>
                                </nav>
                            </div>
                            @endif
                        </div>
                    </div><!-- End Tab Content -->
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Tambah Standar Data -->
<div class="modal fade" id="modalTambahStandar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('walidata.standar-data.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-1"></i> Tambah Master Standar Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Kode Standar Data</label>
                        <div class="col-sm-9">
                            <input type="text" name="kode" class="form-control" placeholder="Contoh: STD-001 / Kode SDSN BPS">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Konsep <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="konsep" class="form-control" required placeholder="Nama / Konsep Data">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Definisi</label>
                        <div class="col-sm-9">
                            <textarea name="definisi" class="form-control" rows="4" placeholder="Uraian definisi operasional standar data"></textarea>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Ukuran</label>
                        <div class="col-sm-9">
                            <input type="text" name="ukuran" class="form-control" placeholder="Contoh: Jumlah, Rasio, Persentase, Nilai">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Satuan</label>
                        <div class="col-sm-9">
                            <input type="text" name="satuan" class="form-control" placeholder="Contoh: Jiwa, Orang, Unit, Ton, Km, %">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Klasifikasi Penyajian</label>
                        <div class="col-sm-9">
                            <input type="text" name="klasifikasi" class="form-control" placeholder="Contoh: Kelompok Umur, Jenis Kelamin, Wilayah">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Standar Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Standar Data -->
<div class="modal fade" id="modalEditStandar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="formEditStandar" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-1"></i> Edit Master Standar Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Kode Standar Data</label>
                        <div class="col-sm-9">
                            <input type="text" name="kode" id="edit_kode" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Konsep <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="konsep" id="edit_konsep" class="form-control" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Definisi</label>
                        <div class="col-sm-9">
                            <textarea name="definisi" id="edit_definisi" class="form-control" rows="4"></textarea>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Ukuran</label>
                        <div class="col-sm-9">
                            <input type="text" name="ukuran" id="edit_ukuran" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Satuan</label>
                        <div class="col-sm-9">
                            <input type="text" name="satuan" id="edit_satuan" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Klasifikasi Penyajian</label>
                        <div class="col-sm-9">
                            <input type="text" name="klasifikasi" id="edit_klasifikasi" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Perbarui Standar Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Form Delete Standar Data (Hidden) -->
<form id="formDeleteStandar" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
function editStandar(item) {
    document.getElementById('formEditStandar').action = '/data_walidata/standar-data/' + item.id + '/update';
    document.getElementById('edit_kode').value = item.kode || '';
    document.getElementById('edit_konsep').value = item.konsep || '';
    document.getElementById('edit_definisi').value = item.definisi || '';
    document.getElementById('edit_ukuran').value = item.ukuran || '';
    document.getElementById('edit_satuan').value = item.satuan || '';
    document.getElementById('edit_klasifikasi').value = item.klasifikasi || '';
    
    var modal = new bootstrap.Modal(document.getElementById('modalEditStandar'));
    modal.show();
}

function confirmDelete(id, nama) {
    if (confirm('Apakah Anda yakin ingin menghapus Standar Data "' + nama + '"?')) {
        var form = document.getElementById('formDeleteStandar');
        form.action = '/data_walidata/standar-data/' + id + '/destroy';
        form.submit();
    }
}
</script>
@endsection
