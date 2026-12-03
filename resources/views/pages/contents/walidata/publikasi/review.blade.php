@extends('pages.main.layout')
@section('title', 'Review Publikasi Data - ' . $data->nama_data)

@php
    $pub = $data->publikasi;
    $pubTitle = optional($pub)->title ?: $data->nama_data;
    $pubDescription = trim((string) optional($pub)->description);
    $pubVisibility = (int) optional($pub)->visibility === 1;

    $selectedOrgName = null;
    if (!empty(optional($pub)->org_id) && is_array($orgs)) {
        foreach ($orgs as $org) {
            if (($org['id'] ?? null) == $pub->org_id) {
                $selectedOrgName = $org['display_name'] ?? ($org['name'] ?? null);
                break;
            }
        }
    }

    $selectedGroupName = null;
    $groupList = is_array($group) ? ($group['result'] ?? []) : [];
    if (!empty(optional($pub)->group_id) && is_array($groupList)) {
        foreach ($groupList as $gp) {
            if (($gp['id'] ?? null) == $pub->group_id) {
                $selectedGroupName = $gp['display_name'] ?? ($gp['name'] ?? null);
                break;
            }
        }
    }

    $tagList = collect(explode(',', (string) optional($pub)->tags))
        ->map(fn ($t) => trim($t))
        ->filter()
        ->values()
        ->all();

    // Prepare unified preview tables array (from $tables or fallback to $data->data_grid_json)
    $reviewTables = [];
    if (!empty($tables) && count($tables) > 0) {
        foreach ($tables as $tIdx => $tableData) {
            $tbl = $tableData['table'];
            $sortedHeaders = $tableData['headers']->sortBy('urutan_menyamping')->values();
            $hList = $sortedHeaders->pluck('header')->values()->all();
            $rList = [];
            foreach ($tableData['rows']->values() as $r) {
                $rowVals = [];
                foreach ($sortedHeaders as $h) {
                    $cell = $r->firstWhere('id_header', $h->id);
                    $rowVals[] = $cell ? (string) $cell->isi : '-';
                }
                $rList[] = $rowVals;
            }
            $reviewTables[] = [
                'title' => $tbl->namatabel ?? ($data->nama_data . ' #' . ($tIdx + 1)),
                'headers' => $hList,
                'rows' => $rList,
            ];
        }
    } elseif (!empty($data->data_grid_json)) {
        $decodedGrid = json_decode($data->data_grid_json, true);
        if (is_array($decodedGrid) && !empty($decodedGrid['headers']) && !empty($decodedGrid['rows'])) {
            $reviewTables[] = [
                'title' => $decodedGrid['nama_tabel'] ?? $data->nama_data,
                'headers' => array_values($decodedGrid['headers']),
                'rows' => array_values($decodedGrid['rows']),
            ];
        }
    }

    $totalPreviewRows = collect($reviewTables)->sum(fn ($t) => count($t['rows']));
    $berkasCount = $data->berkas ? $data->berkas->count() : 0;

    $checkOrg = !empty($selectedOrgName);
    $checkMeta = !empty($pubTitle) && $pubDescription !== '';
    $checkGroup = !empty($selectedGroupName);
    $checkData = ($totalPreviewRows > 0 || $berkasCount > 0);
    $allReady = $checkOrg && $checkGroup && $checkData;

    $isSiapPublikasi = $data->status_id == \App\Models\Data::STATUS_SIAP_PUBLIKASI;
    $isTerpublikasi = $data->status_id == \App\Models\Data::STATUS_TERPUBLIKASI;
    $backUrl = $isTerpublikasi ? route('publikasi.terpublikasi') : route('publikasi.index');
@endphp

@section('content')
    @include('sweetalert::alert')

    <style>
        .pub-review-card {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            background: #ffffff;
            overflow: hidden;
        }
        .pub-review-card-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.9rem 1.25rem;
        }
        .pub-meta-label {
            font-size: 0.74rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 0.25rem;
        }
        .pub-meta-value {
            font-size: 0.92rem;
            font-weight: 500;
            color: #0f172a;
            line-height: 1.45;
        }
        .pub-desc-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 1rem 1.15rem;
            color: #1e293b;
            font-size: 0.9rem;
            line-height: 1.65;
            white-space: pre-line;
        }
        .pub-tag-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .pub-checklist-item {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            padding: 0.55rem 0;
            border-bottom: 1px dashed #e2e8f0;
            font-size: 0.85rem;
        }
        .pub-checklist-item:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }
        .pub-file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            background: #ffffff;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .pub-file-item:hover {
            border-color: #93c5fd;
            background: #f8fafc;
        }
        .pub-sticky-sidebar {
            position: sticky;
            top: 84px;
        }
        .pub-toolbar {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.7rem 0.9rem;
        }
        .pub-scroll-box {
            max-height: 460px;
            overflow: auto;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
        }
        .pub-data-table {
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 0;
        }
        .pub-data-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background-color: #eff6ff;
            color: #1e293b;
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0.65rem 0.75rem;
            border-bottom: 2px solid #bfdbfe;
            white-space: nowrap;
        }
        .pub-data-table tbody td {
            font-size: 0.83rem;
            padding: 0.52rem 0.75rem;
            border-bottom: 1px solid #eef2f6;
            color: #334155;
            vertical-align: middle;
        }
        .pub-data-table tbody tr:hover {
            background-color: #f8fafc;
        }
        .pub-publish-btn {
            background-color: #16a34a;
            border-color: #16a34a;
            color: #ffffff;
            min-height: 46px;
            transition: background-color 0.15s ease, transform 0.1s ease;
        }
        .pub-publish-btn:hover,
        .pub-publish-btn:focus {
            background-color: #15803d;
            border-color: #15803d;
            color: #ffffff;
        }
        @media (prefers-reduced-motion: reduce) {
            .pub-file-item, .pub-publish-btn {
                transition: none;
            }
        }
    </style>

    <div class="pagetitle">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h1>Review Publikasi Data</h1>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ $backUrl }}">Penyebarluasan Data</a></li>
                        <li class="breadcrumb-item active">{{ Str::limit($data->nama_data, 55) }}</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center gap-2">
                @if ($isTerpublikasi)
                    <span class="badge bg-success text-white px-3 py-2">
                        <i class="bi bi-globe2 me-1"></i> Terpublikasi
                    </span>
                @elseif ($isSiapPublikasi)
                    <span class="badge bg-primary text-white px-3 py-2">
                        <i class="bi bi-clock-history me-1"></i> Siap Publikasi
                    </span>
                @endif
                <a href="{{ $backUrl }}" class="btn btn-sm btn-outline-secondary px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div><!-- End Page Title -->

    <section class="section mt-3">
        <!-- Step Navigation Card -->
        <div class="pub-review-card mb-3">
            <div class="card-body py-2 px-3">
                @include('pages.contents.walidata.publikasi.tab-header')
            </div>
        </div>

        <form method="POST" action="{{ route('publikasi.publish', $data->id) }}" id="formPublikasi">
            @csrf
            <div class="row g-3 align-items-start">
                <!-- Left Column: Dataset Summary, Table Preview, Attachments -->
                <div class="col-lg-8">
                    <!-- 1. Ringkasan Informasi Dataset & CKAN -->
                    <div class="pub-review-card mb-3">
                        <div class="pub-review-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-check-fill text-primary fs-5"></i>
                                <h6 class="fw-bold text-dark mb-0">Ringkasan Metadata Publikasi (CKAN)</h6>
                            </div>
                            @if ($isSiapPublikasi)
                                <a href="{{ route('publikasi.dataset', $data->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i> Ubah Informasi
                                </a>
                            @endif
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    @if ($pubVisibility)
                                        <span class="badge bg-success text-white">
                                            <i class="bi bi-unlock-fill me-1"></i> Visibilitas: Publik
                                        </span>
                                    @else
                                        <span class="badge bg-secondary text-white">
                                            <i class="bi bi-lock-fill me-1"></i> Visibilitas: Private
                                        </span>
                                    @endif
                                    @if (!empty($data->tahun))
                                        <span class="badge bg-light text-dark border">Tahun {{ $data->tahun }}</span>
                                    @endif
                                    @if (!empty($data->jenis_data))
                                        <span class="badge bg-info text-dark">{{ $data->jenis_data }}</span>
                                    @endif
                                </div>
                                <h4 class="fw-bold text-dark mb-1" style="line-height: 1.35;">{{ $pubTitle }}</h4>
                                @if ($pubTitle !== $data->nama_data)
                                    <div class="small text-muted">Nama Data Internal: <span class="text-dark fw-semibold">{{ $data->nama_data }}</span></div>
                                @endif
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="pub-meta-label">Organisasi / OPD (CKAN)</div>
                                    <div class="pub-meta-value">
                                        @if ($selectedOrgName)
                                            <i class="bi bi-building text-primary me-1"></i>{{ $selectedOrgName }}
                                        @else
                                            <span class="text-danger fw-semibold"><i class="bi bi-exclamation-circle me-1"></i>Belum dipilih</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="pub-meta-label">Group / Topik CKAN</div>
                                    <div class="pub-meta-value">
                                        @if ($selectedGroupName)
                                            <i class="bi bi-folder2-open text-primary me-1"></i>{{ $selectedGroupName }}
                                        @else
                                            <span class="text-danger fw-semibold"><i class="bi bi-exclamation-circle me-1"></i>Belum dipilih</span>
                                        @endif
                                    </div>
                                </div>
                                @if ($data->is_from_walidata)
                                    <div class="col-md-6">
                                        <div class="pub-meta-label">Kode Indikator E-Walidata</div>
                                        <div class="pub-meta-value font-monospace">{{ $data->kodeindikator ?: '-' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="pub-meta-label">Value Tahunan E-Walidata</div>
                                        <div class="pub-meta-value">{{ $data->value_sipd ?: '-' }}</div>
                                    </div>
                                @endif
                                <div class="col-12">
                                    <div class="pub-meta-label">Tags / Kata Kunci</div>
                                    @if (count($tagList) > 0)
                                        <div class="d-flex flex-wrap gap-2 mt-1">
                                            @foreach ($tagList as $tag)
                                                <span class="pub-tag-chip"><i class="bi bi-tag-fill"></i> {{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="small text-muted fst-italic">Belum ada tag ditambahkan.</div>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <div class="pub-meta-label">Deskripsi Dataset</div>
                                @if ($pubDescription !== '')
                                    <div class="pub-desc-box">{{ $pubDescription }}</div>
                                @else
                                    <div class="pub-desc-box text-muted fst-italic">Belum ada deskripsi dataset.</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- 2. Pratinjau Tabel Data (Responsive & Paginated) -->
                    <div class="pub-review-card mb-3">
                        <div class="pub-review-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-table text-primary fs-5"></i>
                                <h6 class="fw-bold text-dark mb-0">Pratinjau Tabel Data</h6>
                            </div>
                            <span class="badge bg-primary text-white" id="pubTotalRowsBadge">{{ number_format($totalPreviewRows, 0, ',', '.') }} baris</span>
                        </div>
                        <div class="card-body p-4">
                            @if (count($reviewTables) > 0)
                                <div class="pub-toolbar mb-3">
                                    <div class="row g-2 align-items-center">
                                        @if (count($reviewTables) > 1)
                                            <div class="col-md-4">
                                                <select id="pubTableSelect" class="form-select form-select-sm" aria-label="Pilih Tabel">
                                                    @foreach ($reviewTables as $rtIdx => $rt)
                                                        <option value="{{ $rtIdx }}">{{ $rt['title'] }} ({{ count($rt['rows']) }} baris)</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif
                                        <div class="col-md-5">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                                <input type="text" id="pubSearchInput" class="form-control" placeholder="Cari wilayah, tahun, kategori, atau nilai..." aria-label="Cari data tabel">
                                            </div>
                                        </div>
                                        <div class="col-auto d-none" id="pubYearWrap">
                                            <select id="pubYearFilter" class="form-select form-select-sm" style="width: auto;" aria-label="Filter Tahun">
                                                <option value="">Semua Tahun</option>
                                            </select>
                                        </div>
                                        <div class="col-auto ms-auto d-flex align-items-center gap-2">
                                            <label for="pubPerPage" class="small text-muted mb-0">Tampil:</label>
                                            <select id="pubPerPage" class="form-select form-select-sm" style="width: auto;">
                                                <option value="10" selected>10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="999999">Semua</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="pub-scroll-box">
                                    <table class="table table-hover pub-data-table" id="pubDataTable">
                                        <thead id="pubThead"></thead>
                                        <tbody id="pubTbody"></tbody>
                                    </table>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                                    <div class="small text-muted" id="pubInfoText">Menampilkan data...</div>
                                    <nav aria-label="Navigasi halaman pratinjau tabel">
                                        <ul class="pagination pagination-sm mb-0" id="pubPagination"></ul>
                                    </nav>
                                </div>
                            @else
                                <div class="text-center py-4 text-muted">
                                    <i class="bi bi-table fs-2 d-block mb-2 text-secondary"></i>
                                    <p class="small mb-0">Belum ada pratinjau tabel visual. Data publikasi akan bersumber dari berkas lampiran yang terunggah.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- 3. Berkas Lampiran CKAN -->
                    <div class="pub-review-card mb-3">
                        <div class="pub-review-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-paperclip text-primary fs-5"></i>
                                <h6 class="fw-bold text-dark mb-0">Berkas Lampiran ke CKAN</h6>
                            </div>
                            <span class="badge bg-secondary text-white">{{ $berkasCount }} berkas</span>
                        </div>
                        <div class="card-body p-4">
                            @if ($berkasCount > 0)
                                <div class="d-flex flex-column gap-2">
                                    @foreach ($data->berkas as $berkas)
                                        @php
                                            $exists = !empty($berkas->path) && Storage::exists($berkas->path);
                                            $humanSize = $exists ? \App\Models\Berkas::humanFileSize(Storage::size($berkas->path)) : null;
                                        @endphp
                                        <div class="pub-file-item">
                                            <div class="d-flex align-items-center gap-3 min-w-0">
                                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-light border text-success flex-shrink-0" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-file-earmark-spreadsheet-fill fs-5"></i>
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="fw-semibold text-dark text-truncate">{{ $berkas->name ?? 'Berkas Data' }}</div>
                                                    <div class="small text-muted d-flex flex-wrap gap-2">
                                                        @if ($humanSize)
                                                            <span><i class="bi bi-hdd me-1"></i>{{ $humanSize }}</span>
                                                        @else
                                                            <span class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i>File fisik tidak ditemukan</span>
                                                        @endif
                                                        <span><i class="bi bi-calendar3 me-1"></i>{{ $berkas->created_at ? $berkas->created_at->format('d/m/Y H:i') : '-' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="{{ route('filepreview', ['payload' => Crypt::encryptString($berkas->path)]) }}"
                                                target="_blank" class="btn btn-sm btn-outline-primary flex-shrink-0">
                                                <i class="bi bi-download me-1"></i> Unduh
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif ($totalPreviewRows > 0)
                                <div class="alert alert-info mb-0 small d-flex align-items-center gap-2">
                                    <i class="bi bi-info-circle-fill fs-5 flex-shrink-0"></i>
                                    <span>Berkas Excel (<code>.xlsx</code>) akan dibuat secara otomatis dari tabel data portal saat proses publikasi ke CKAN dijalankan.</span>
                                </div>
                            @else
                                <div class="alert alert-warning mb-0 small d-flex align-items-center gap-2">
                                    <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                                    <span>Belum ada berkas lampiran maupun data tabel yang tersimpan untuk dataset ini.</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column: Sticky Publish Readiness & Action Panel -->
                <div class="col-lg-4">
                    <div class="pub-sticky-sidebar">
                        <div class="pub-review-card mb-3">
                            <div class="pub-review-card-header">
                                <h6 class="fw-bold text-dark mb-0">
                                    <i class="bi bi-shield-check text-success me-1"></i> Kesiapan Publikasi
                                </h6>
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <div class="pub-checklist-item">
                                        <i class="bi {{ $checkOrg ? 'bi-check-circle-fill text-success' : 'bi-exclamation-circle-fill text-danger' }} fs-6 flex-shrink-0 mt-1"></i>
                                        <div>
                                            <div class="fw-semibold text-dark">Organisasi CKAN</div>
                                            <div class="small text-muted">{{ $checkOrg ? $selectedOrgName : 'Belum dipilih pada tab Organisasi' }}</div>
                                        </div>
                                    </div>
                                    <div class="pub-checklist-item">
                                        <i class="bi {{ $checkGroup ? 'bi-check-circle-fill text-success' : 'bi-exclamation-circle-fill text-danger' }} fs-6 flex-shrink-0 mt-1"></i>
                                        <div>
                                            <div class="fw-semibold text-dark">Group &amp; Visibilitas</div>
                                            <div class="small text-muted">
                                                {{ $checkGroup ? $selectedGroupName : 'Group belum dipilih' }} &bull; {{ $pubVisibility ? 'Publik' : 'Private' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pub-checklist-item">
                                        <i class="bi {{ $checkMeta ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-warning' }} fs-6 flex-shrink-0 mt-1"></i>
                                        <div>
                                            <div class="fw-semibold text-dark">Judul &amp; Deskripsi</div>
                                            <div class="small text-muted">{{ $checkMeta ? 'Judul dan deskripsi tersedia' : 'Deskripsi masih kosong (disarankan diisi)' }}</div>
                                        </div>
                                    </div>
                                    <div class="pub-checklist-item">
                                        <i class="bi {{ $checkData ? 'bi-check-circle-fill text-success' : 'bi-exclamation-circle-fill text-danger' }} fs-6 flex-shrink-0 mt-1"></i>
                                        <div>
                                            <div class="fw-semibold text-dark">Sumber Data / Berkas</div>
                                            <div class="small text-muted">
                                                {{ number_format($totalPreviewRows, 0, ',', '.') }} baris tabel &bull; {{ $berkasCount }} berkas
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if ($isSiapPublikasi)
                                    @if (!$allReady)
                                        <div class="alert alert-warning small py-2 px-3 mb-3">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                            Lengkapi item bertanda merah terlebih dahulu sebelum mempublikasikan dataset.
                                        </div>
                                    @endif

                                    <button type="button" class="btn pub-publish-btn w-100 fw-semibold mb-2" id="btnConfirmation" {{ !$allReady ? 'disabled' : '' }}>
                                        <i class="bi bi-cloud-upload-fill me-2"></i> Publikasikan ke CKAN
                                    </button>
                                    <p class="small text-muted text-center mb-3" style="font-size: 0.78rem;">
                                        Dataset dan berkas akan otomatis disinkronkan ke Katalog Data (CKAN).
                                    </p>
                                @elseif ($isTerpublikasi)
                                    <div class="alert alert-success small py-2 px-3 mb-3 d-flex align-items-center gap-2">
                                        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                                        <span>Dataset ini sudah berstatus <strong>Terpublikasi</strong> di Katalog Data CKAN.</span>
                                    </div>
                                @endif

                                <a href="{{ $backUrl }}" class="btn btn-outline-secondary btn-sm w-100">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Publikasi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reviewTables = @json($reviewTables);
            const datasetTitle = @json($pubTitle);

            // Publish confirmation with loading state
            const btnConfirm = document.getElementById('btnConfirmation');
            if (btnConfirm) {
                btnConfirm.addEventListener('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'question',
                        title: 'Publikasikan Dataset ke CKAN?',
                        html: '<div class="small text-muted">Dataset <strong>' + String(datasetTitle).replace(/</g, '&lt;') + '</strong> beserta berkas lampirannya akan diunggah ke Katalog Data (CKAN).</div>',
                        showCancelButton: true,
                        confirmButtonColor: '#16a34a',
                        confirmButtonText: 'Ya, Publikasikan',
                        cancelButtonText: 'Batal',
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            btnConfirm.disabled = true;
                            btnConfirm.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Mempublikasikan...';
                            document.getElementById('formPublikasi').submit();
                        }
                    });
                });
            }

            if (!reviewTables.length) return;

            let activeIdx = 0;
            let currentPage = 1;
            let tahunColIdx = -1;

            function escapeHtml(s) {
                return String(s == null ? '' : s)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function initYearFilter(tbl) {
                tahunColIdx = -1;
                tbl.headers.forEach((h, i) => {
                    if (String(h || '').trim().toLowerCase() === 'tahun') tahunColIdx = i;
                });

                const yearWrap = document.getElementById('pubYearWrap');
                const yearSel = document.getElementById('pubYearFilter');
                if (!yearWrap || !yearSel) return;

                if (tahunColIdx < 0) {
                    yearWrap.classList.add('d-none');
                    yearSel.innerHTML = '<option value="">Semua Tahun</option>';
                    return;
                }

                const years = new Set();
                tbl.rows.forEach(r => {
                    const y = String(r[tahunColIdx] ?? '').trim();
                    if (/^\d{4}$/.test(y)) years.add(y);
                });

                if (years.size > 1) {
                    const sorted = Array.from(years).sort((a, b) => Number(b) - Number(a));
                    yearSel.innerHTML = '<option value="">Semua Tahun</option>' +
                        sorted.map(y => '<option value="' + escapeHtml(y) + '">' + escapeHtml(y) + '</option>').join('');
                    yearWrap.classList.remove('d-none');
                } else {
                    yearWrap.classList.add('d-none');
                    yearSel.innerHTML = '<option value="">Semua Tahun</option>';
                }
            }

            function renderTable(resetPage = false) {
                if (resetPage) currentPage = 1;
                const tbl = reviewTables[activeIdx];
                if (!tbl) return;

                const q = (document.getElementById('pubSearchInput')?.value || '').trim().toLowerCase();
                const yearVal = document.getElementById('pubYearFilter')?.value || '';
                const perPage = parseInt(document.getElementById('pubPerPage')?.value || '10', 10);

                const filtered = tbl.rows.filter(r => {
                    if (yearVal && tahunColIdx >= 0) {
                        if (String(r[tahunColIdx] ?? '').trim() !== yearVal) return false;
                    }
                    if (q) {
                        return r.some(c => String(c ?? '').toLowerCase().includes(q));
                    }
                    return true;
                });

                // Render header
                let theadHtml = '<tr><th class="text-center" style="width: 48px;">No</th>';
                tbl.headers.forEach(h => {
                    theadHtml += '<th>' + escapeHtml(h) + '</th>';
                });
                theadHtml += '</tr>';
                document.getElementById('pubThead').innerHTML = theadHtml;

                // Paginate
                const total = filtered.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));
                if (currentPage > totalPages) currentPage = totalPages;
                const start = (currentPage - 1) * perPage;
                const pageRows = filtered.slice(start, start + perPage);

                if (pageRows.length === 0) {
                    document.getElementById('pubTbody').innerHTML =
                        '<tr><td colspan="' + (tbl.headers.length + 1) + '" class="text-center py-4 text-muted">Tidak ada baris yang cocok dengan filter.</td></tr>';
                } else {
                    let tbodyHtml = '';
                    pageRows.forEach((r, idx) => {
                        tbodyHtml += '<tr><td class="text-center text-muted">' + (start + idx + 1) + '</td>';
                        for (let cIdx = 0; cIdx < tbl.headers.length; cIdx++) {
                            const c = (Array.isArray(r) && cIdx < r.length) ? r[cIdx] : '';
                            const hLower = String(tbl.headers[cIdx] || '').toLowerCase();
                            const isMono = hLower.includes('kode') || hLower === 'tahun';
                            tbodyHtml += '<td class="' + (isMono ? 'font-monospace' : '') + '">' + escapeHtml(c !== '' ? c : '-') + '</td>';
                        }
                        tbodyHtml += '</tr>';
                    });
                    document.getElementById('pubTbody').innerHTML = tbodyHtml;
                }

                const end = Math.min(start + pageRows.length, total);
                document.getElementById('pubInfoText').innerHTML = total === 0
                    ? 'Menampilkan 0 data'
                    : 'Menampilkan <strong>' + (start + 1).toLocaleString('id-ID') + '–' + end.toLocaleString('id-ID') + '</strong> dari <strong>' + total.toLocaleString('id-ID') + '</strong> baris';

                const pagEl = document.getElementById('pubPagination');
                if (totalPages <= 1) {
                    pagEl.innerHTML = '';
                } else {
                    let pagHtml = '<li class="page-item ' + (currentPage === 1 ? 'disabled' : '') + '"><a class="page-link" href="#" data-page="' + (currentPage - 1) + '">&laquo;</a></li>';
                    const ws = Math.max(1, currentPage - 2);
                    const we = Math.min(totalPages, currentPage + 2);
                    if (ws > 1) {
                        pagHtml += '<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>';
                        if (ws > 2) pagHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    for (let p = ws; p <= we; p++) {
                        pagHtml += '<li class="page-item ' + (p === currentPage ? 'active' : '') + '"><a class="page-link" href="#" data-page="' + p + '">' + p + '</a></li>';
                    }
                    if (we < totalPages) {
                        if (we < totalPages - 1) pagHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        pagHtml += '<li class="page-item"><a class="page-link" href="#" data-page="' + totalPages + '">' + totalPages + '</a></li>';
                    }
                    pagHtml += '<li class="page-item ' + (currentPage === totalPages ? 'disabled' : '') + '"><a class="page-link" href="#" data-page="' + (currentPage + 1) + '">&raquo;</a></li>';
                    pagEl.innerHTML = pagHtml;
                }
            }

            document.getElementById('pubSearchInput')?.addEventListener('input', () => renderTable(true));
            document.getElementById('pubYearFilter')?.addEventListener('change', () => renderTable(true));
            document.getElementById('pubPerPage')?.addEventListener('change', () => renderTable(true));
            document.getElementById('pubTableSelect')?.addEventListener('change', function() {
                activeIdx = parseInt(this.value, 10) || 0;
                initYearFilter(reviewTables[activeIdx]);
                renderTable(true);
            });
            document.getElementById('pubPagination')?.addEventListener('click', function(e) {
                const a = e.target.closest('a[data-page]');
                if (!a) return;
                e.preventDefault();
                const targetPage = parseInt(a.getAttribute('data-page'), 10);
                if (!isNaN(targetPage) && targetPage >= 1) {
                    currentPage = targetPage;
                    renderTable(false);
                }
            });

            initYearFilter(reviewTables[activeIdx]);
            renderTable(true);
        });
    </script>
@endpush
