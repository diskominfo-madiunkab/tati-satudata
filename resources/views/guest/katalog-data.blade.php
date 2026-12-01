@extends('guest.layout')

@push('style')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container {
        width: 100% !important;
    }
    .select2-container .select2-selection--single {
        height: 42px !important;
        border: 1px solid #adb5bd !important;
        border-radius: 6px !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
        padding-left: 12px !important;
        color: #212529 !important;
        font-size: 14px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 8px !important;
    }
    .select2-dropdown {
        border: 1px solid #adb5bd !important;
        border-radius: 6px !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        font-size: 14px;
        z-index: 1050;
    }
    .select2-search--dropdown .select2-search__field {
        border: 1px solid #ced4da !important;
        border-radius: 4px;
        padding: 6px 10px;
    }
    /* Pastikan dropdown memiliki bingkai jelas dan panah tunggal */
    .katalog-area .form-select {
        border: 1px solid #adb5bd !important;
        border-radius: 6px;
        background-color: #fff;
        height: 42px;
    }
    .katalog-area .form-control {
        border: 1px solid #adb5bd !important;
        border-radius: 6px;
        height: 42px;
    }
    .katalog-area .btn {
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .katalog-area .nice-select {
        display: none !important;
    }
    .katalog-area select.form-select {
        display: block !important;
    }
</style>
@endpush

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="page-banner-content text-center">
            <div class="page-banner-pill">
                <i class="fas fa-database text-info"></i> Satu Data Kabupaten Madiun
            </div>
            <h1 class="page-banner-title">Katalog Data</h1>
            <p class="page-banner-subtitle">Menampilkan Daftar Data Pemerintah Kabupaten Madiun</p>
        </div>
    </div>
</div>

<section class="katalog-area pt-50 pb-70 bg-light">
    <div class="container">
        <br>
        <!-- Filter Card -->
        <div class="card shadow-sm border-0 mb-4 mt-2 rounded-3">
            <div class="card-body p-4">
                <form action="{{ route('guest.katalog') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label fw-semibold text-muted small"><i class="fas fa-search me-1"></i> Cari Data</label>
                            <input type="text" name="search" class="form-control" placeholder="Kata kunci nama data atau OPD..." value="{{ request('search') }}">
                        </div>
                        <div class="col-lg-2 col-md-3 col-6">
                            <label class="form-label fw-semibold text-muted small"><i class="fas fa-calendar-alt me-1"></i> Tahun</label>
                            <select name="tahun" class="form-select">
                                <option value="">Semua Tahun</option>
                                @foreach($tahuns as $th)
                                    <option value="{{ $th->tahun }}" {{ request('tahun') == $th->tahun ? 'selected' : '' }}>{{ $th->tahun }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-5 col-md-6 col-12">
                            <label class="form-label fw-semibold text-muted small"><i class="fas fa-building me-1"></i> Produsen / OPD</label>
                            <select name="opd_id" class="form-select select2-searchable" data-placeholder="Semua OPD">
                                <option value="">Semua OPD</option>
                                @foreach($opds as $opd)
                                    <option value="{{ $opd->id }}" {{ request('opd_id') == $opd->id ? 'selected' : '' }}>{{ $opd->nama_opd }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1"></i> Cari</button>
                            <a href="{{ route('guest.katalog') }}" class="btn btn-outline-secondary" title="Reset"><i class="fas fa-redo"></i></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Count -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-muted small">Menampilkan <strong>{{ $katalog->total() }}</strong> total data</span>
        </div>

        <!-- Table Card -->
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" style="width: 50px;" class="text-center">No</th>
                            <th scope="col">Nama Data</th>
                            <th scope="col" style="min-width: 220px;">Definisi</th>
                            <th scope="col" class="text-center">Satuan</th>
                            <th scope="col">Produsen Data (OPD)</th>
                            <th scope="col" class="text-center">Tahun</th>
                            <th scope="col" class="text-center">Sumber Referensi</th>
                            <th scope="col" class="text-center">Status Terkini</th>
                            <th scope="col" class="text-center" style="width: 90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($katalog as $index => $item)
                        @php
                            $definisiVal = $item->definisi ?: ($item->indikator?->definisi ?: ($item->variabel?->definisi ?: ($item->standar?->definisi ?: '-')));
                            $satuanVal = $item->satuan ?: ($item->indikator?->satuan ?: ($item->variabel?->satuan ?: ($item->standar?->satuan ?: '-')));
                        @endphp
                        <tr>
                            <td class="text-center text-muted small">{{ $katalog->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->nama_data }}</div>
                                <div class="text-muted small">
                                    <span class="badge bg-light text-dark border">{{ $item->jenis_data ?: 'Data Sektoral' }}</span>
                                    @if($item->data_prioritas)
                                        <span class="badge bg-danger"><i class="fas fa-star me-1"></i> Prioritas</span>
                                    @endif
                                </div>
                            </td>
                            <td class="small text-muted" title="{{ $definisiVal }}">
                                {{ \Illuminate\Support\Str::limit($definisiVal, 110) }}
                            </td>
                            <td class="text-center small">
                                <span class="badge bg-light text-dark border">{{ $satuanVal }}</span>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $item->opd ? $item->opd->nama_opd : '-' }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $item->tahun }}</span>
                            </td>
                            <td class="text-center small">
                                <span class="badge bg-info text-dark">{{ $item->sumber_referensi ?: ($item->sumber_data ?: 'RPJMD') }}</span>
                            </td>
                            <td class="text-center">
                                @if($item->status_id == \App\Models\Data::STATUS_TERPUBLIKASI)
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Terpublikasi</span>
                                @elseif($item->status_id == \App\Models\Data::STATUS_SIAP_PUBLIKASI)
                                    <span class="badge bg-primary"><i class="fas fa-clock me-1"></i> Siap Publikasi</span>
                                @elseif($item->status_id == \App\Models\Data::STATUS_PROSES_VERIFIKASI)
                                    <span class="badge bg-warning text-dark"><i class="fas fa-search me-1"></i> Pemeriksaan</span>
                                @elseif($item->status_id == \App\Models\Data::STATUS_DRAFT)
                                    <span class="badge bg-secondary"><i class="fas fa-file me-1"></i> Perencanaan / Draft</span>
                                @else
                                    <span class="badge bg-light text-dark border">{{ $item->status ? $item->status->status : 'Proses' }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->status_id == \App\Models\Data::STATUS_TERPUBLIKASI)
                                    <a href="{{ route('dataset.show', $item->nama_data) }}" class="btn btn-sm btn-outline-primary" title="Lihat Dataset"><i class="fas fa-eye"></i></a>
                                @else
                                    <button class="btn btn-sm btn-light border text-muted" title="Data Internal (Belum Terpublikasi)"><i class="fas fa-lock"></i></button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 text-muted"></i>
                                <p class="mb-0">Tidak ada data katalog yang sesuai dengan filter pencarian.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($katalog->hasPages())
                <div class="card-footer bg-white p-3 d-flex justify-content-center">
                    {{ $katalog->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        try {
            $('.select2-searchable').niceSelect('destroy');
        } catch(e) {}
        $('.select2-searchable').select2({
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endpush
