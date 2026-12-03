@extends('pages.main.layout')

@php
    // Prepare unified preview tables array (from $tables or fallback to $data->data_grid_json)
    $previewTables = [];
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
            $previewTables[] = [
                'title' => $tbl->namatabel ?? ('Pratinjau Tabel Data ' . ($tIdx + 1)),
                'headers' => $hList,
                'rows' => $rList,
            ];
        }
    } elseif (!empty($data->data_grid_json)) {
        $decodedGrid = json_decode($data->data_grid_json, true);
        if (is_array($decodedGrid) && !empty($decodedGrid['headers']) && !empty($decodedGrid['rows'])) {
            $previewTables[] = [
                'title' => $decodedGrid['nama_tabel'] ?? $data->nama_data,
                'headers' => array_values($decodedGrid['headers']),
                'rows' => array_values($decodedGrid['rows']),
            ];
        }
    }

    $rowVerifications = [];
    if ($data->relationLoaded('verifikasi')) {
        foreach ($data->verifikasi->where('category', 'berkas') as $vItem) {
            $rowVerifications[$vItem->field] = [
                'accepted' => (int) $vItem->accepted,
                'comment' => (string) ($vItem->comment ?? ''),
            ];
        }
    }

    $canVerify = $data->status_id == \App\Models\Data::STATUS_PROSES_VERIFIKASI;
    $firstDownloadUrl = !empty($existingBerkas) && isset($existingBerkas[0]['previewUrl']) ? $existingBerkas[0]['previewUrl'] : null;

    $backUrl = $data->status_id == 7
        ? (auth()->user()->hasAnyRole('produsen') ? url('/data_produsen/verifikasi/revisi') : url('/data_walidata/verifikasi/revisi'))
        : (auth()->user()->hasAnyRole('produsen') ? url('/data_produsen/verifikasi') : url('/data_walidata/verifikasi'));
@endphp

@section('content')
    <style>
        .verif-card {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .preview-scroll-box {
            max-height: 540px;
            overflow: auto;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
        }
        .preview-data-table {
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 0;
        }
        .preview-data-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background-color: #eff6ff;
            color: #1e293b;
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0.65rem 0.7rem;
            border-bottom: 2px solid #bfdbfe;
            white-space: nowrap;
        }
        .preview-data-table tbody td {
            font-size: 0.83rem;
            padding: 0.55rem 0.7rem;
            border-bottom: 1px solid #eef2f6;
            color: #334155;
            vertical-align: middle;
        }
        .preview-data-table tbody tr:hover {
            background-color: #f8fafc;
        }
        .preview-data-table tbody tr.row-revisi {
            background-color: #fef2f2;
        }
        .preview-data-table tbody tr.row-verified {
            background-color: #f0fdf4;
        }
        .preview-data-table tbody tr.row-historical {
            background-color: #f8fafc;
            color: #64748b;
        }
        .preview-toolbar {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.75rem 0.9rem;
        }
        .bulk-bar {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 0.5rem;
            padding: 0.6rem 0.9rem;
        }
    </style>

    <div class="pagetitle">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h1>Verifikasi Data</h1>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ $backUrl }}">Daftar Verifikasi Data</a></li>
                        <li class="breadcrumb-item active">{{ $data->nama_data }}</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center gap-2">
                @if ($firstDownloadUrl)
                    <a href="{{ $firstDownloadUrl }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Unduh Berkas
                    </a>
                @endif
                <a href="{{ $backUrl }}" class="btn btn-sm btn-outline-secondary px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div><!-- End Page Title -->

    <section class="section mt-3">
        <div class="row g-3">
            <div class="col-12">
                @if (($revisiNotes && $revisiNotes->isNotEmpty()) || ($comments && $comments->isNotEmpty()) || !empty($data->alasan))
                    <div class="alert alert-warning border-0 border-start border-4 border-warning shadow-sm rounded-3 mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="bi bi-chat-left-text-fill fs-5 me-2 text-warning"></i>
                            <strong class="text-dark">Catatan Revisi &amp; Riwayat Pemeriksaan</strong>
                        </div>
                        @if (!empty($data->alasan))
                            <div class="small ps-4"><strong>Catatan Utama:</strong> {{ $data->alasan }}</div>
                        @endif
                        @if ($revisiNotes && $revisiNotes->isNotEmpty())
                            <div class="small ps-4 mt-1">
                                <strong>Riwayat Catatan:</strong>
                                <ul class="mb-0 mt-1">
                                    @foreach ($revisiNotes as $note)
                                        <li><em>{{ \Carbon\Carbon::parse($note->created_at)->format('d/m/Y H:i') }}:</em> {{ $note->catatan }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Header Info Ringkas + Ringkasan Status Verifikasi -->
                <div class="card verif-card bg-white mb-3">
                    <div class="card-body py-3 px-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <h5 class="fw-bold text-dark mb-1">
                                    <i class="bi bi-table text-primary me-2"></i>{{ $data->nama_data }}
                                </h5>
                                <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                                    @if (!empty($data->tahun))
                                        <span class="badge bg-light text-dark border">Tahun {{ $data->tahun }}</span>
                                    @endif
                                    @if ($data->opd)
                                        <span><i class="bi bi-building me-1"></i>{{ $data->opd->nama_opd }}</span>
                                    @endif
                                    @if ($data->is_from_walidata && !empty($data->value_sipd))
                                        <span class="badge bg-info text-dark">Value E-Walidata: {{ $data->value_sipd }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2" id="verifSummaryBadges">
                                <span class="badge bg-success text-white px-3 py-2">
                                    <i class="bi bi-check-circle me-1"></i> Terverifikasi: <span id="sumVerified">0</span>
                                </span>
                                <span class="badge bg-danger text-white px-3 py-2">
                                    <i class="bi bi-x-circle me-1"></i> Revisi: <span id="sumRevisi">0</span>
                                </span>
                                <span class="badge bg-warning text-dark px-3 py-2">
                                    <i class="bi bi-clock me-1"></i> Belum Dicek: <span id="sumPending">0</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Card: Verifikasi Baris Data & Grafik -->
                @if (count($previewTables) > 0)
                <div class="card verif-card bg-white mb-3">
                    <div class="card-body p-4">
                        <ul class="nav nav-tabs nav-tabs-bordered mb-3" id="verifPreviewTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-preview-table-btn" data-bs-toggle="tab" data-bs-target="#tab-preview-table" type="button" role="tab">
                                    <i class="bi bi-list-check me-1"></i> Verifikasi Baris Data
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-preview-chart-btn" data-bs-toggle="tab" data-bs-target="#tab-preview-chart" type="button" role="tab">
                                    <i class="bi bi-bar-chart-line me-1"></i> Grafik
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Tab 1: Verifikasi Baris Data -->
                            <div class="tab-pane fade show active" id="tab-preview-table" role="tabpanel">
                                @if ($canVerify)
                                <div class="bulk-bar d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                                        <span class="small fw-semibold text-primary">
                                            <i class="bi bi-check2-square me-1"></i> Bulk:
                                        </span>
                                        <button type="button" class="btn btn-sm btn-success" id="btnBulkApprove" disabled>
                                            <i class="bi bi-check-all me-1"></i> Setujui Terpilih (<span id="selectedCountApprove">0</span>)
                                        </button>
                                        <div class="input-group input-group-sm" style="max-width: 390px;">
                                            <input type="text" id="bulkRevisiNote" class="form-control" placeholder="Catatan revisi untuk baris terpilih (opsional)...">
                                            <button type="button" class="btn btn-danger" id="btnBulkReject" disabled>
                                                <i class="bi bi-x-circle me-1"></i> Revisi Terpilih (<span id="selectedCountReject">0</span>)
                                            </button>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-success fw-semibold" id="btnApproveAllScope">
                                        <i class="bi bi-check2-all me-1"></i> Setujui Semua Baris
                                    </button>
                                </div>
                                @endif

                                <div class="preview-toolbar mb-3">
                                    <div class="row g-2 align-items-center">
                                        @if (count($previewTables) > 1)
                                            <div class="col-md-3">
                                                <select id="pvTableSelect" class="form-select form-select-sm">
                                                    @foreach ($previewTables as $ptIdx => $pt)
                                                        <option value="{{ $ptIdx }}">{{ $pt['title'] }} ({{ count($pt['rows']) }} baris)</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif
                                        <div class="col-md-4">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                                <input type="text" id="pvSearchInput" class="form-control" placeholder="Cari wilayah, tahun, kategori, atau nilai...">
                                            </div>
                                        </div>
                                        <div class="col-auto d-none" id="pvScopeWrap">
                                            <div class="btn-group btn-group-sm" role="group" id="pvScopeGroup">
                                                <button type="button" class="btn btn-primary active" data-scope="new" id="btnScopeNew">
                                                    Baris Baru / {{ $data->tahun }} (<span id="cntScopeNew">0</span>)
                                                </button>
                                                <button type="button" class="btn btn-outline-primary" data-scope="all" id="btnScopeAll">
                                                    Semua Tahun (<span id="cntScopeAll">0</span>)
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <select id="pvStatusFilter" class="form-select form-select-sm" style="width: auto;">
                                                <option value="">Semua Status</option>
                                                <option value="pending">Belum Dicek</option>
                                                <option value="verified">Terverifikasi</option>
                                                <option value="revisi">Revisi</option>
                                            </select>
                                        </div>
                                        <div class="col-auto ms-auto d-flex align-items-center gap-2">
                                            <label for="pvPerPage" class="small text-muted mb-0">Tampil:</label>
                                            <select id="pvPerPage" class="form-select form-select-sm" style="width: auto;">
                                                <option value="10">10</option>
                                                <option value="25" selected>25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="999999">Semua</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="preview-scroll-box">
                                    <table class="table table-hover preview-data-table" id="pvDataTable">
                                        <thead id="pvThead"></thead>
                                        <tbody id="pvTbody"></tbody>
                                    </table>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                                    <div class="small text-muted" id="pvInfoText">Menampilkan data...</div>
                                    <nav aria-label="Navigasi halaman tabel">
                                        <ul class="pagination pagination-sm mb-0" id="pvPagination"></ul>
                                    </nav>
                                </div>

                                @if ($canVerify)
                                <div class="mt-4 pt-3 border-top">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                        <label for="generalRevisiNote" class="form-label fw-bold text-dark mb-0 small">
                                            <i class="bi bi-chat-left-text-fill text-danger me-1"></i> Catatan Revisi Umum (Keseluruhan Dataset)
                                        </label>
                                        <span class="small text-muted">Untuk revisi baris tertentu, klik tombol <strong>Revisi</strong> pada baris atau centang beberapa baris lalu klik <strong>Revisi Terpilih</strong>.</span>
                                    </div>
                                    <div class="row g-2 align-items-start">
                                        <div class="col-md-9">
                                            <textarea id="generalRevisiNote" class="form-control form-control-sm" rows="2" placeholder="Tuliskan catatan revisi umum untuk Produsen Data (opsional jika sudah memberi catatan per baris)..."></textarea>
                                        </div>
                                        <div class="col-md-3 d-grid">
                                            <button type="button" class="btn btn-danger btn-sm py-2 fw-semibold" id="btnSubmitGeneralRevisi">
                                                <i class="bi bi-send-exclamation me-1"></i> Kirim Catatan Revisi
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Tab 2: Grafik -->
                            <div class="tab-pane fade" id="tab-preview-chart" role="tabpanel">
                                <div class="row g-3">
                                    <div class="col-lg-9">
                                        <div class="border rounded-3 p-3 bg-white">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2 mb-3 border-bottom">
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-dark">Grafik Data {{ $data->nama_data }}</h6>
                                                    <small class="text-muted">Visualisasi otomatis dari data tabel</small>
                                                </div>
                                                <div class="btn-group btn-group-sm" id="verifChartTypeGroup">
                                                    <button type="button" class="btn btn-primary active" data-type="bar"><i class="bi bi-bar-chart-fill me-1"></i>Bar</button>
                                                    <button type="button" class="btn btn-outline-primary" data-type="line"><i class="bi bi-graph-up me-1"></i>Line</button>
                                                    <button type="button" class="btn btn-outline-primary" data-type="area"><i class="bi bi-activity me-1"></i>Area</button>
                                                </div>
                                            </div>
                                            <div id="verifChart" style="min-height: 360px;"></div>
                                            <div id="verifChartEmpty" class="text-center py-5 text-muted small d-none">
                                                <i class="bi bi-bar-chart fs-2 d-block mb-2"></i>
                                                Tidak ada kolom numerik yang dapat divisualisasikan.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="border rounded-3 p-3 bg-light">
                                            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom" style="font-size: 0.85rem;">
                                                <i class="bi bi-sliders text-primary me-1"></i> Pengaturan Grafik
                                            </h6>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold text-secondary mb-1">Sumbu X (Label)</label>
                                                <select id="verifAxisX" class="form-select form-select-sm"></select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold text-secondary mb-1">Kelompokkan Seri</label>
                                                <select id="verifGroupBy" class="form-select form-select-sm">
                                                    <option value="">-- Tidak Dikelompokkan --</option>
                                                </select>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold text-secondary mb-1">Sumbu Y (Nilai)</label>
                                                <select id="verifAxisY" class="form-select form-select-sm"></select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="card verif-card bg-white">
                    <div class="card-body text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        <p class="mb-0">Belum ada data tabular yang diinput oleh Produsen Data.</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    @if (count($previewTables) > 0)
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const previewTables = @json($previewTables);
            const rowVerifications = @json($rowVerifications);
            const canVerify = {{ $canVerify ? 'true' : 'false' }};
            const datasetTargetYear = {{ intval($data->tahun ?? date('Y')) }};
            const verifyRowsUrl = '{{ route("verifikasi.verify-rows", $data->id) }}';
            const csrfToken = '{{ csrf_token() }}';

            let activeTableIdx = 0;
            let currentPage = 1;
            let activeScope = 'all'; // 'new' or 'all'
            let hasHistoricalSplit = false;
            let tahunColIdx = -1;
            let indexedRows = []; // { origIdx, rowKey, isHistorical, cells }
            let filteredRows = [];
            let selectedKeys = new Set();

            function escapeHtml(s) {
                return String(s == null ? '' : s)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function parseNum(val) {
                if (val === null || val === undefined) return NaN;
                let s = String(val).trim();
                if (s === '' || s === '-') return NaN;
                if (/^\d{1,3}(\.\d{3})+(,\d+)?$/.test(s)) s = s.replace(/\./g, '').replace(',', '.');
                else if (/^\d+(,\d+)$/.test(s)) s = s.replace(',', '.');
                const n = Number(s);
                return Number.isFinite(n) ? n : NaN;
            }

            function getRowStatus(rowKey) {
                const v = rowVerifications[rowKey];
                if (!v) return 'pending';
                return Number(v.accepted) === 1 ? 'verified' : 'revisi';
            }

            function prepareIndexedRows(tbl) {
                tahunColIdx = -1;
                tbl.headers.forEach((h, idx) => {
                    if (String(h || '').trim().toLowerCase() === 'tahun') tahunColIdx = idx;
                });

                let newCount = 0;
                let histCount = 0;

                indexedRows = tbl.rows.map((cells, idx) => {
                    const rowKey = 'row_' + idx;
                    let isHist = false;
                    if (tahunColIdx >= 0) {
                        const y = parseInt(String(cells[tahunColIdx] || '').trim(), 10);
                        if (!isNaN(y) && y >= 1900 && y < datasetTargetYear) {
                            isHist = true;
                        }
                    }
                    if (isHist) histCount++; else newCount++;
                    return { origIdx: idx, rowKey, isHistorical: isHist, cells };
                });

                hasHistoricalSplit = (histCount > 0 && newCount > 0);
                const scopeWrap = document.getElementById('pvScopeWrap');
                if (hasHistoricalSplit) {
                    activeScope = 'new';
                    document.getElementById('cntScopeNew').textContent = newCount.toLocaleString('id-ID');
                    document.getElementById('cntScopeAll').textContent = indexedRows.length.toLocaleString('id-ID');
                    scopeWrap.classList.remove('d-none');
                    updateScopeButtons();
                } else {
                    activeScope = 'all';
                    scopeWrap.classList.add('d-none');
                }

                selectedKeys.clear();
                updateSummaryBadges();
            }

            function updateScopeButtons() {
                document.querySelectorAll('#pvScopeGroup button').forEach(btn => {
                    const sc = btn.getAttribute('data-scope');
                    if (sc === activeScope) {
                        btn.classList.remove('btn-outline-primary');
                        btn.classList.add('btn-primary', 'active');
                    } else {
                        btn.classList.remove('btn-primary', 'active');
                        btn.classList.add('btn-outline-primary');
                    }
                });
            }

            function getTargetScopeRows() {
                return hasHistoricalSplit ? indexedRows.filter(r => !r.isHistorical) : indexedRows;
            }

            function updateSummaryBadges() {
                const targetRows = getTargetScopeRows();
                let verified = 0, revisi = 0, pending = 0;
                targetRows.forEach(r => {
                    const st = getRowStatus(r.rowKey);
                    if (st === 'verified') verified++;
                    else if (st === 'revisi') revisi++;
                    else pending++;
                });
                document.getElementById('sumVerified').textContent = verified.toLocaleString('id-ID');
                document.getElementById('sumRevisi').textContent = revisi.toLocaleString('id-ID');
                document.getElementById('sumPending').textContent = pending.toLocaleString('id-ID');
            }

            function updateBulkButtons() {
                const cnt = selectedKeys.size;
                const btnApp = document.getElementById('btnBulkApprove');
                const btnRej = document.getElementById('btnBulkReject');
                if (btnApp) {
                    btnApp.disabled = cnt === 0;
                    document.getElementById('selectedCountApprove').textContent = cnt;
                }
                if (btnRej) {
                    btnRej.disabled = cnt === 0;
                    document.getElementById('selectedCountReject').textContent = cnt;
                }
            }

            function applyTableFilterAndRender(resetPage = true) {
                const tbl = previewTables[activeTableIdx];
                if (!tbl) return;

                if (resetPage) currentPage = 1;
                const q = (document.getElementById('pvSearchInput')?.value || '').trim().toLowerCase();
                const statusFilter = (document.getElementById('pvStatusFilter')?.value || '').trim();
                const perPage = parseInt(document.getElementById('pvPerPage')?.value || '25', 10);

                filteredRows = indexedRows.filter(item => {
                    if (activeScope === 'new' && item.isHistorical) return false;
                    if (statusFilter) {
                        const st = getRowStatus(item.rowKey);
                        if (st !== statusFilter) return false;
                    }
                    if (q) {
                        return item.cells.some(c => String(c || '').toLowerCase().includes(q));
                    }
                    return true;
                });

                // Render headers
                let theadHtml = '<tr>';
                if (canVerify) {
                    theadHtml += '<th class="text-center" style="width: 38px;"><input type="checkbox" class="form-check-input" id="pvCheckAll" title="Pilih semua di halaman ini"></th>';
                }
                theadHtml += '<th class="text-center" style="width: 46px;">No</th>';
                tbl.headers.forEach(h => {
                    theadHtml += '<th>' + escapeHtml(h) + '</th>';
                });
                theadHtml += '<th class="text-center" style="min-width: 130px;">Status</th>';
                theadHtml += '<th style="min-width: 190px;">Catatan Revisi</th>';
                if (canVerify) {
                    theadHtml += '<th class="text-center" style="min-width: 155px;">Aksi</th>';
                }
                theadHtml += '</tr>';
                document.getElementById('pvThead').innerHTML = theadHtml;

                // Paginate
                const total = filteredRows.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));
                if (currentPage > totalPages) currentPage = totalPages;
                const start = (currentPage - 1) * perPage;
                const pageRows = filteredRows.slice(start, start + perPage);
                const colSpanTotal = tbl.headers.length + (canVerify ? 5 : 3);

                if (pageRows.length === 0) {
                    document.getElementById('pvTbody').innerHTML =
                        '<tr><td colspan="' + colSpanTotal + '" class="text-center py-4 text-muted">Tidak ada baris yang cocok dengan filter.</td></tr>';
                } else {
                    let tbodyHtml = '';
                    pageRows.forEach((item, idx) => {
                        const ver = rowVerifications[item.rowKey];
                        const st = getRowStatus(item.rowKey);
                        const rowClass = item.isHistorical
                            ? 'row-historical'
                            : (st === 'verified' ? 'row-verified' : (st === 'revisi' ? 'row-revisi' : ''));
                        const isChecked = selectedKeys.has(item.rowKey) ? 'checked' : '';

                        tbodyHtml += '<tr class="' + rowClass + '">';
                        if (canVerify) {
                            if (item.isHistorical) {
                                tbodyHtml += '<td class="text-center text-muted"><i class="bi bi-lock-fill" title="Data historis tahun sebelumnya"></i></td>';
                            } else {
                                tbodyHtml += '<td class="text-center"><input type="checkbox" class="form-check-input pv-row-check" value="' + item.rowKey + '" ' + isChecked + '></td>';
                            }
                        }
                        tbodyHtml += '<td class="text-center text-muted">' + (start + idx + 1) + '</td>';

                        for (let cIdx = 0; cIdx < tbl.headers.length; cIdx++) {
                            const c = (Array.isArray(item.cells) && cIdx < item.cells.length) ? item.cells[cIdx] : '';
                            const hLower = String(tbl.headers[cIdx] || '').toLowerCase();
                            const isMono = hLower.includes('kode') || hLower === 'tahun';
                            tbodyHtml += '<td class="' + (isMono ? 'font-monospace' : '') + '">' + escapeHtml(c !== '' ? c : '-') + '</td>';
                        }

                        // Status column
                        let statusHtml = '';
                        if (item.isHistorical) {
                            statusHtml = '<span class="badge bg-secondary text-white">Historis</span>';
                        } else if (st === 'verified') {
                            statusHtml = '<span class="badge bg-success text-white"><i class="bi bi-check-circle me-1"></i>Terverifikasi</span>';
                        } else if (st === 'revisi') {
                            statusHtml = '<span class="badge bg-danger text-white"><i class="bi bi-x-circle me-1"></i>Revisi</span>';
                        } else {
                            statusHtml = '<span class="badge bg-warning text-dark">Belum Dicek</span>';
                        }
                        tbodyHtml += '<td class="text-center">' + statusHtml + '</td>';

                        // Catatan Revisi column (inline input for Walidata, text for read-only)
                        if (canVerify && !item.isHistorical) {
                            const existingNote = (ver && ver.comment) ? ver.comment : '';
                            tbodyHtml += '<td style="min-width: 220px;">' +
                                '<input type="text" class="form-control form-control-sm pv-row-note ' + (st === 'revisi' ? 'border-danger text-danger' : '') + '" ' +
                                'data-key="' + item.rowKey + '" value="' + escapeHtml(existingNote) + '" ' +
                                'placeholder="Ketik catatan lalu Enter / klik Revisi...">' +
                            '</td>';
                        } else {
                            let noteHtml = '<span class="text-muted small">-</span>';
                            if (ver && ver.comment) {
                                noteHtml = '<div class="small text-danger" style="white-space: normal; max-width: 240px;">' + escapeHtml(ver.comment) + '</div>';
                            }
                            tbodyHtml += '<td>' + noteHtml + '</td>';
                        }

                        // Aksi column
                        if (canVerify) {
                            if (item.isHistorical) {
                                tbodyHtml += '<td class="text-center text-muted small">-</td>';
                            } else {
                                tbodyHtml += '<td class="text-center"><div class="d-inline-flex gap-1">' +
                                    '<button type="button" class="btn btn-sm ' + (st === 'verified' ? 'btn-success' : 'btn-outline-success') + ' py-0 px-2 btn-row-approve" data-key="' + item.rowKey + '" title="Setujui baris ini"><i class="bi bi-check-lg"></i> Setuju</button>' +
                                    '<button type="button" class="btn btn-sm ' + (st === 'revisi' ? 'btn-danger' : 'btn-outline-danger') + ' py-0 px-2 btn-row-reject" data-key="' + item.rowKey + '" title="Tandai revisi &amp; tulis catatan"><i class="bi bi-x-lg"></i> Revisi</button>' +
                                '</div></td>';
                            }
                        }

                        tbodyHtml += '</tr>';
                    });
                    document.getElementById('pvTbody').innerHTML = tbodyHtml;
                }

                // Info text
                const end = Math.min(start + pageRows.length, total);
                document.getElementById('pvInfoText').innerHTML = total === 0
                    ? 'Menampilkan 0 data'
                    : 'Menampilkan <strong>' + (start + 1).toLocaleString('id-ID') + '–' + end.toLocaleString('id-ID') + '</strong> dari <strong>' + total.toLocaleString('id-ID') + '</strong> baris';

                // Pagination
                const pagEl = document.getElementById('pvPagination');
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

                updateBulkButtons();
            }

            function submitRowVerification(fields, accepted, comment = '') {
                if (!fields || !fields.length) return;
                $.ajax({
                    url: verifyRowsUrl,
                    type: 'POST',
                    contentType: 'application/json; charset=utf-8',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    data: JSON.stringify({ fields: fields, accepted: accepted, comment: comment }),
                    success: function(res) {
                        if (res.ok && res.statuses) {
                            Object.keys(res.statuses).forEach(k => {
                                rowVerifications[k] = res.statuses[k];
                                selectedKeys.delete(k);
                            });
                            updateSummaryBadges();
                            applyTableFilterAndRender(false);
                            if (typeof Toast !== 'undefined') {
                                Toast.fire({ icon: 'success', title: res.message });
                            }
                        }
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON?.message || 'Gagal menyimpan status verifikasi.';
                        Swal.fire('Error', msg, 'error');
                    }
                });
            }

            // Events: Filter, Search, Scope, Pagination
            document.getElementById('pvSearchInput')?.addEventListener('input', () => applyTableFilterAndRender(true));
            document.getElementById('pvStatusFilter')?.addEventListener('change', () => applyTableFilterAndRender(true));
            document.getElementById('pvPerPage')?.addEventListener('change', () => applyTableFilterAndRender(true));
            document.getElementById('pvTableSelect')?.addEventListener('change', function() {
                activeTableIdx = parseInt(this.value, 10) || 0;
                prepareIndexedRows(previewTables[activeTableIdx]);
                applyTableFilterAndRender(true);
                setupChartSelectors();
            });
            document.querySelectorAll('#pvScopeGroup button').forEach(btn => {
                btn.addEventListener('click', function() {
                    activeScope = this.getAttribute('data-scope') || 'all';
                    updateScopeButtons();
                    applyTableFilterAndRender(true);
                });
            });
            document.getElementById('pvPagination')?.addEventListener('click', function(e) {
                const a = e.target.closest('a[data-page]');
                if (!a) return;
                e.preventDefault();
                const targetPage = parseInt(a.getAttribute('data-page'), 10);
                if (!isNaN(targetPage) && targetPage >= 1) {
                    currentPage = targetPage;
                    applyTableFilterAndRender(false);
                }
            });

            // Events: Checkboxes & Row Buttons
            $(document).on('change', '#pvCheckAll', function() {
                const checked = this.checked;
                $('#pvTbody .pv-row-check').each(function() {
                    this.checked = checked;
                    if (checked) selectedKeys.add(this.value);
                    else selectedKeys.delete(this.value);
                });
                updateBulkButtons();
            });

            $(document).on('change', '.pv-row-check', function() {
                if (this.checked) selectedKeys.add(this.value);
                else selectedKeys.delete(this.value);
                updateBulkButtons();
            });

            $(document).on('click', '.btn-row-approve', function() {
                const key = $(this).data('key');
                submitRowVerification([key], 1, '');
            });

            $(document).on('click', '.btn-row-reject', function() {
                const key = $(this).data('key');
                const $tr = $(this).closest('tr');
                const $noteInput = $tr.find('.pv-row-note');
                const noteVal = ($noteInput.val() || '').trim();
                submitRowVerification([key], 0, noteVal);
                if (!noteVal) {
                    setTimeout(() => {
                        $('#pvTbody .pv-row-note[data-key="' + key + '"]').focus();
                    }, 150);
                }
            });

            // Inline note: Enter saves immediately as Revisi; blur auto-saves if changed & non-empty (or already revisi)
            $(document).on('keydown', '.pv-row-note', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const key = $(this).data('key');
                    const noteVal = ($(this).val() || '').trim();
                    submitRowVerification([key], 0, noteVal);
                }
            });

            $(document).on('blur', '.pv-row-note', function() {
                const key = $(this).data('key');
                const noteVal = ($(this).val() || '').trim();
                const prevComment = (rowVerifications[key]?.comment || '').trim();
                const prevStatus = getRowStatus(key);
                if (noteVal !== prevComment && (noteVal !== '' || prevStatus === 'revisi')) {
                    submitRowVerification([key], 0, noteVal);
                }
            });

            // Bulk buttons (inline, no popup)
            $('#btnBulkApprove').on('click', function() {
                const keys = Array.from(selectedKeys);
                if (!keys.length) return;
                submitRowVerification(keys, 1, '');
            });

            $('#btnBulkReject').on('click', function() {
                const keys = Array.from(selectedKeys);
                if (!keys.length) return;
                const bulkNote = ($('#bulkRevisiNote').val() || '').trim();
                submitRowVerification(keys, 0, bulkNote);
                $('#bulkRevisiNote').val('');
            });

            $('#bulkRevisiNote').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (!$('#btnBulkReject').prop('disabled')) {
                        $('#btnBulkReject').click();
                    }
                }
            });

            $('#btnApproveAllScope').on('click', function() {
                const keys = getTargetScopeRows().map(r => r.rowKey);
                if (!keys.length) return;
                Swal.fire({
                    title: 'Setujui semua ' + keys.length + ' baris?',
                    text: 'Seluruh baris data yang ditampilkan akan ditandai Terverifikasi.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Setujui Semua',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#198754',
                }).then(res => {
                    if (res.isConfirmed) {
                        submitRowVerification(keys, 1, '');
                    }
                });
            });

            // General Revision Note submit
            $('#btnSubmitGeneralRevisi').on('click', function() {
                const catatan = ($('#generalRevisiNote').val() || '').trim();
                if (!catatan) {
                    Swal.fire('Perhatian', 'Silakan isi catatan revisi terlebih dahulu.', 'warning');
                    $('#generalRevisiNote').focus();
                    return;
                }
                Swal.fire({
                    title: 'Kirim Catatan Revisi?',
                    text: 'Catatan revisi akan disimpan dan status dataset akan diubah menjadi Revisi untuk diperbaiki oleh Produsen Data.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Kirim Revisi',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545',
                }).then(res => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: '{{ route("walidata.verifikasi.catatan-revisi", $data->id) }}',
                            type: 'POST',
                            data: {
                                _token: csrfToken,
                                catatan: catatan,
                                tahapan: 'pemeriksaan'
                            },
                            success: function(resp) {
                                if (resp.ok) {
                                    Swal.fire('Berhasil', resp.message || 'Catatan revisi berhasil disimpan.', 'success').then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire('Error', resp.message || 'Gagal menyimpan catatan revisi.', 'error');
                                }
                            },
                            error: function(xhr) {
                                const msg = xhr.responseJSON?.message || 'Gagal menyimpan catatan revisi.';
                                Swal.fire('Error', msg, 'error');
                            }
                        });
                    }
                });
            });

            // Init table
            prepareIndexedRows(previewTables[activeTableIdx]);
            applyTableFilterAndRender(true);

            // --- Grafik Tab ---
            let verifChart = null;
            let verifChartType = 'bar';

            function isNumCol(rows, idx, name) {
                const h = String(name || '').toLowerCase();
                if (h.includes('kode') || h === 'tahun' || h === 'bulan' || h.includes('wilayah') || h.includes('nama') || h.includes('perangkat') || h.includes('jenis')) return false;
                let nonEmpty = 0, num = 0;
                rows.forEach(r => {
                    const v = String(r[idx] ?? '').trim();
                    if (v && v !== '-') { nonEmpty++; if (!isNaN(parseNum(v))) num++; }
                });
                return nonEmpty > 0 && (num / nonEmpty) >= 0.6;
            }

            function setupChartSelectors() {
                const tbl = previewTables[activeTableIdx];
                if (!tbl) return;
                const xSel = document.getElementById('verifAxisX');
                const gSel = document.getElementById('verifGroupBy');
                const ySel = document.getElementById('verifAxisY');
                xSel.innerHTML = '';
                gSel.innerHTML = '<option value="">-- Tidak Dikelompokkan --</option>';
                ySel.innerHTML = '';

                const numCols = [];
                let defaultX = 0;
                tbl.headers.forEach((h, idx) => {
                    const optX = document.createElement('option');
                    optX.value = String(idx);
                    optX.textContent = h;
                    xSel.appendChild(optX);

                    const hLower = h.toLowerCase();
                    if (isNumCol(tbl.rows, idx, h)) {
                        numCols.push({ idx, name: h });
                    } else {
                        const optG = document.createElement('option');
                        optG.value = String(idx);
                        optG.textContent = h;
                        gSel.appendChild(optG);
                        if (hLower === 'tahun' || hLower.includes('kecamatan') || hLower.includes('wilayah') || hLower.includes('perangkat')) {
                            defaultX = idx;
                        }
                    }
                });

                numCols.forEach(c => {
                    const optY = document.createElement('option');
                    optY.value = String(c.idx);
                    optY.textContent = c.name;
                    ySel.appendChild(optY);
                });

                xSel.value = String(defaultX);
                if (numCols.length > 0) ySel.value = String(numCols[0].idx);
            }

            function renderVerifChart() {
                const tbl = previewTables[activeTableIdx];
                const chartEl = document.getElementById('verifChart');
                const emptyEl = document.getElementById('verifChartEmpty');
                const xIdx = parseInt(document.getElementById('verifAxisX').value, 10) || 0;
                const gVal = document.getElementById('verifGroupBy').value;
                const yVal = document.getElementById('verifAxisY').value;

                if (!tbl || !yVal) {
                    if (verifChart) { verifChart.destroy(); verifChart = null; }
                    emptyEl.classList.remove('d-none');
                    return;
                }

                const yIdx = parseInt(yVal, 10);
                const rowsSource = tbl.rows;
                let categories = [];
                const series = [];

                if (gVal !== '' && parseInt(gVal, 10) !== xIdx) {
                    const gIdx = parseInt(gVal, 10);
                    const xOrder = [], xSet = new Set(), gOrder = [], gSet = new Set(), mat = {};
                    rowsSource.forEach(r => {
                        const xv = String(r[xIdx] || '-').trim();
                        const gv = String(r[gIdx] || '-').trim();
                        const n = parseNum(r[yIdx]);
                        if (!xSet.has(xv)) { xSet.add(xv); xOrder.push(xv); }
                        if (!gSet.has(gv)) { gSet.add(gv); gOrder.push(gv); }
                        if (!mat[gv]) mat[gv] = {};
                        if (!isNaN(n)) mat[gv][xv] = (mat[gv][xv] || 0) + n;
                    });
                    categories = xOrder;
                    gOrder.forEach(gv => series.push({ name: gv, data: xOrder.map(xv => mat[gv][xv] ?? 0) }));
                } else {
                    const xOrder = [], xSet = new Set(), sums = {};
                    rowsSource.forEach(r => {
                        const xv = String(r[xIdx] || '-').trim();
                        const n = parseNum(r[yIdx]);
                        if (!xSet.has(xv)) { xSet.add(xv); xOrder.push(xv); sums[xv] = 0; }
                        if (!isNaN(n)) sums[xv] += n;
                    });
                    categories = xOrder;
                    series.push({ name: tbl.headers[yIdx] || 'Nilai', data: xOrder.map(xv => sums[xv]) });
                }

                emptyEl.classList.add('d-none');
                if (verifChart) verifChart.destroy();
                verifChart = new ApexCharts(chartEl, {
                    series: series,
                    chart: { type: verifChartType, height: 360, fontFamily: 'inherit', toolbar: { show: true } },
                    colors: ['#2563eb', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444', '#06b6d4'],
                    plotOptions: { bar: { borderRadius: 5, columnWidth: '55%' } },
                    stroke: { curve: 'smooth', width: verifChartType === 'bar' ? 0 : 3 },
                    dataLabels: { enabled: false },
                    grid: { borderColor: '#eef2f6', strokeDashArray: 4 },
                    xaxis: { categories: categories, labels: { rotate: categories.length > 8 ? -30 : 0 } },
                    yaxis: { labels: { formatter: v => Number(v).toLocaleString('id-ID', { maximumFractionDigits: 2 }) } },
                    tooltip: { y: { formatter: v => Number(v).toLocaleString('id-ID', { maximumFractionDigits: 2 }) } }
                });
                verifChart.render();
            }

            setupChartSelectors();

            document.querySelectorAll('#verifChartTypeGroup button').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('#verifChartTypeGroup button').forEach(b => {
                        b.classList.remove('btn-primary', 'active');
                        b.classList.add('btn-outline-primary');
                    });
                    this.classList.remove('btn-outline-primary');
                    this.classList.add('btn-primary', 'active');
                    verifChartType = this.getAttribute('data-type') || 'bar';
                    renderVerifChart();
                });
            });

            document.getElementById('verifAxisX')?.addEventListener('change', renderVerifChart);
            document.getElementById('verifGroupBy')?.addEventListener('change', renderVerifChart);
            document.getElementById('verifAxisY')?.addEventListener('change', renderVerifChart);
            document.getElementById('tab-preview-chart-btn')?.addEventListener('shown.bs.tab', renderVerifChart);
        });
    </script>
    @endif
@endsection
