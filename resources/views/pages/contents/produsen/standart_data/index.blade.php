@extends('pages.main.layout')

@section('content')
<div class="pagetitle">
    <h1>Master Standar Data</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/d_produsen">Dashboard</a></li>
            <li class="breadcrumb-item active">Master Standar Data</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <!-- Info Banner -->
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card info-card sales-card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Database Standar Data</h5>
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
        <div class="col-md-6">
            <div class="card info-card revenue-card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Standar Berkodifikasi</h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success text-white">
                            <i class="bi bi-upc-scan"></i>
                        </div>
                        <div class="ps-3">
                            <h6>{{ number_format($totalDenganKode) }}</h6>
                            <span class="text-success small pt-1 fw-bold">Memiliki Kode Standar BPS/Daerah</span>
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
                    <div class="alert alert-light border d-flex align-items-center mb-3">
                        <i class="bi bi-info-circle text-primary fs-4 me-3"></i>
                        <div class="small">
                            <strong>Referensi Standar Data Statistik:</strong> Gunakan tabel standar data ini sebagai acuan pengisian konsep, definisi, ukuran, satuan, dan klasifikasi penyajian saat menyusun Usulan/Perencanaan Data bagi Perangkat Daerah Anda.
                        </div>
                    </div>

                    <style>
                        .produsen-std-table thead th {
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
                        .produsen-std-table tbody td {
                            padding: 0.85rem 0.75rem;
                            border-color: #eef2f6;
                            line-height: 1.5;
                        }
                        .produsen-std-table tbody tr:hover {
                            background-color: #f8fafc;
                        }
                        .pstd-code-pill {
                            display: inline-block;
                            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                            font-size: 0.78rem;
                            font-weight: 600;
                            padding: 0.26rem 0.56rem;
                            border-radius: 0.4rem;
                            background-color: #eff6ff;
                            color: #1d4ed8;
                            border: 1px solid #bfdbfe;
                            white-space: nowrap;
                        }
                        .pstd-mobile-card {
                            padding: 1rem;
                            border: 1px solid #e2e8f0;
                            border-radius: 0.5rem;
                            background-color: #fff;
                            margin-bottom: 0.75rem;
                        }
                        .pstd-mobile-label {
                            font-size: 0.7rem;
                            font-weight: 700;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                            color: #64748b;
                            margin-bottom: 0.25rem;
                        }
                    </style>

                    <!-- Search & Filter Form -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <form action="{{ route('produsen.standar-data.index') }}" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1" style="max-width: 680px;">
                            <div class="input-group flex-grow-1" style="min-width: 240px;">
                                <input type="text" name="search" class="form-control" placeholder="Cari konsep, definisi, ukuran, satuan..." value="{{ request('search') }}">
                                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
                                @if(request('search') || (($filter ?? 'valid') !== 'valid'))
                                    <a href="{{ route('produsen.standar-data.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x"></i> Reset</a>
                                @endif
                            </div>
                            <select name="filter" class="form-select" style="width: auto; min-width: 185px;" onchange="this.form.submit()">
                                <option value="valid" {{ ($filter ?? 'valid') === 'valid' ? 'selected' : '' }}>Standar Valid &amp; Unik</option>
                                <option value="coded" {{ ($filter ?? 'valid') === 'coded' ? 'selected' : '' }}>Berkode Standar Saja</option>
                                <option value="all" {{ ($filter ?? 'valid') === 'all' ? 'selected' : '' }}>Semua Baris (Mentah)</option>
                            </select>
                        </form>
                    </div>

                    <!-- Desktop Table View -->
                    <div class="table-responsive d-none d-lg-block border rounded-3">
                        <table class="table table-hover align-top mb-0 produsen-std-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 48px;">No</th>
                                    <th class="text-center" style="width: 120px;">Kode Standar</th>
                                    <th style="width: 20%; min-width: 185px;">Konsep</th>
                                    <th style="width: 30%; min-width: 240px;">Definisi</th>
                                    <th style="width: 15%; min-width: 140px;">Klasifikasi</th>
                                    <th class="text-center" style="width: 95px;">Ukuran</th>
                                    <th class="text-center" style="width: 105px;">Satuan</th>
                                    <th class="text-center" style="width: 72px;">Detail</th>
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
                                                <span class="pstd-code-pill">{{ $kodeVal }}</span>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold text-dark" style="font-size: 0.88rem; line-height: 1.45;">{{ $item->konsep }}</td>
                                        <td class="small text-secondary" style="line-height: 1.55;">
                                            {{ $definisiVal !== '' && $definisiVal !== '-' ? Str::limit($definisiVal, 150) : '-' }}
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
                                            <button type="button" class="btn btn-sm btn-outline-info"
                                                onclick="showDetailStandar({{ json_encode($item) }})"
                                                title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                            Tidak ada standar data ditemukan.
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
                        <div class="pstd-mobile-card">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="text-muted small fw-semibold">#{{ $standarData->firstItem() + $idx }}</span>
                                    @if($kodeVal !== '' && $kodeVal !== '-')
                                        <span class="pstd-code-pill">{{ $kodeVal }}</span>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-info"
                                    onclick="showDetailStandar({{ json_encode($item) }})"
                                    title="Lihat Detail">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </button>
                            </div>
                            <div class="fw-bold text-dark mb-2" style="line-height: 1.4;">{{ $item->konsep }}</div>
                            <div class="mb-2">
                                <div class="pstd-mobile-label">Definisi</div>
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
                            Tidak ada standar data ditemukan.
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
            </div>
        </div>
    </div>
</section>

<!-- Modal Detail Standar Data (Read-Only) -->
<div class="modal fade" id="modalDetailStandar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-info-circle me-1"></i> Rincian Standar Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <label class="col-sm-3 fw-bold">Kode Standar</label>
                    <div class="col-sm-9" id="detail_kode">-</div>
                </div>
                <div class="row mb-2">
                    <label class="col-sm-3 fw-bold">Konsep</label>
                    <div class="col-sm-9 fw-semibold text-primary" id="detail_konsep">-</div>
                </div>
                <div class="row mb-2">
                    <label class="col-sm-3 fw-bold">Definisi</label>
                    <div class="col-sm-9" id="detail_definisi" style="white-space: pre-line;">-</div>
                </div>
                <div class="row mb-2">
                    <label class="col-sm-3 fw-bold">Ukuran</label>
                    <div class="col-sm-9" id="detail_ukuran">-</div>
                </div>
                <div class="row mb-2">
                    <label class="col-sm-3 fw-bold">Satuan</label>
                    <div class="col-sm-9" id="detail_satuan">-</div>
                </div>
                <div class="row mb-2">
                    <label class="col-sm-3 fw-bold">Klasifikasi Penyajian</label>
                    <div class="col-sm-9" id="detail_klasifikasi">-</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function showDetailStandar(item) {
    document.getElementById('detail_kode').innerHTML = item.kode ? '<span class="badge bg-secondary font-monospace">' + item.kode + '</span>' : '-';
    document.getElementById('detail_konsep').textContent = item.konsep || '-';
    document.getElementById('detail_definisi').textContent = item.definisi || '-';
    document.getElementById('detail_ukuran').textContent = item.ukuran || '-';
    document.getElementById('detail_satuan').textContent = item.satuan || '-';
    document.getElementById('detail_klasifikasi').textContent = item.klasifikasi || '-';
    
    var modal = new bootstrap.Modal(document.getElementById('modalDetailStandar'));
    modal.show();
}
</script>
@endsection
