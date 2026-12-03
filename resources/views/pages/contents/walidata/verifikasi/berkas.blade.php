@extends('pages.main.layout')

@php
    if ($data->relationLoaded('verifikasi')) {
        $variables = ['berkas'];
        foreach ($variables as $var) {
            $$var = $data->verifikasi->firstWhere('category', $var);
        }
    }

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
        .verif-table thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
            color: #334155;
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 0.75rem 0.85rem;
            white-space: nowrap;
        }
        .verif-table tbody td {
            padding: 0.75rem 0.85rem;
            border-color: #eef2f6;
            vertical-align: middle;
        }
        .preview-scroll-box {
            max-height: 520px;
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
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.65rem 0.75rem;
            border-bottom: 2px solid #bfdbfe;
            white-space: nowrap;
        }
        .preview-data-table tbody td {
            font-size: 0.84rem;
            padding: 0.55rem 0.75rem;
            border-bottom: 1px solid #eef2f6;
            color: #334155;
            white-space: nowrap;
        }
        .preview-data-table tbody tr:hover {
            background-color: #f8fafc;
        }
        .preview-toolbar {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.7rem 0.9rem;
        }
    </style>

    <div class="pagetitle">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h1>Verifikasi Berkas</h1>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ $backUrl }}">Daftar Verifikasi Data</a></li>
                        <li class="breadcrumb-item active">{{ $data->nama_data }}</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ $backUrl }}" class="btn btn-sm btn-outline-secondary px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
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

                <!-- Card 1: Daftar Berkas & Aksi Verifikasi -->
                <div class="card verif-card bg-white mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                            <div>
                                <h5 class="card-title p-0 mb-1 fw-bold text-dark">
                                    <i class="bi bi-file-earmark-check text-primary me-2"></i>{{ $data->nama_data }}
                                </h5>
                                <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                                    @if (!empty($data->tahun))
                                        <span class="badge bg-light text-dark border">Tahun {{ $data->tahun }}</span>
                                    @endif
                                    @if ($data->opd)
                                        <span><i class="bi bi-building me-1"></i>{{ $data->opd->nama_opd }}</span>
                                    @endif
                                    @if ($data->is_from_walidata && !empty($data->value_sipd))
                                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                            Value E-Walidata: {{ $data->value_sipd }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                                Total Berkas: {{ count($existingBerkas) }}
                            </span>
                        </div>

                        <div class="table-responsive border rounded-3">
                            <table class="table table-hover verif-table mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 48px;">No</th>
                                        <th>Nama Berkas</th>
                                        <th style="width: 155px;">Tgl. Unggah</th>
                                        <th class="text-center" style="width: 140px;">Status</th>
                                        @if ($data->status_id == \App\Models\Data::STATUS_PROSES_VERIFIKASI)
                                            <th class="text-center" style="width: 185px;">Aksi Verifikasi</th>
                                        @endif
                                        <th style="min-width: 180px;">Komentar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($existingBerkas as $k => $berkas)
                                        @php
                                            $v = $data->verifikasi->firstWhere('field', $berkas['id']);
                                        @endphp
                                        <tr>
                                            <td class="text-center text-muted small fw-medium">{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="bi bi-file-earmark-spreadsheet text-success fs-5 flex-shrink-0"></i>
                                                    <div>
                                                        <a href="{{ $berkas['previewUrl'] }}" target="_blank" class="fw-semibold text-decoration-none text-dark">
                                                            {{ $berkas['name'] ?? '-' }} <i class="bi bi-box-arrow-up-right small text-primary ms-1"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="small text-muted">
                                                {{ $berkas['created_at'] ? $berkas['created_at']->format('d/m/Y H:i') : '-' }}
                                            </td>
                                            <td class="text-center">
                                                @if (!$v)
                                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Belum Dicek</span>
                                                @elseif ($v->accepted)
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle me-1"></i>Disetujui</span>
                                                @else
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="bi bi-x-circle me-1"></i>Revisi</span>
                                                @endif
                                            </td>
                                            @if ($data->status_id == \App\Models\Data::STATUS_PROSES_VERIFIKASI)
                                                <td class="text-center">
                                                    <div class="d-inline-flex gap-1">
                                                        <button type="button"
                                                            class="btn btn-actions btn-accept btn-sm {{ $v && $v->accepted ? 'btn-success' : 'btn-outline-success' }}"
                                                            data-name="{{ $berkas['id'] }}">
                                                            <i class="bi bi-check-lg"></i> Setuju
                                                        </button>
                                                        <button type="button"
                                                            class="btn btn-actions btn-reject btn-sm {{ $v && !$v->accepted ? 'btn-danger' : 'btn-outline-danger' }}"
                                                            data-name="{{ $berkas['id'] }}">
                                                            <i class="bi bi-x-lg"></i> Revisi
                                                        </button>
                                                    </div>
                                                </td>
                                            @endif
                                            <td class="small text-secondary">
                                                {{ isset($v) && !empty($v->comment) ? $v->comment : '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted small">
                                                Belum ada berkas data yang diunggah.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Pratinjau Data Tabular & Grafik (Terpisah, Responsif, Pagination & Filter) -->
                @if (count($previewTables) > 0)
                <div class="card verif-card bg-white mb-3">
                    <div class="card-body p-4">
                        <ul class="nav nav-tabs nav-tabs-bordered mb-3" id="verifPreviewTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-preview-table-btn" data-bs-toggle="tab" data-bs-target="#tab-preview-table" type="button" role="tab">
                                    <i class="bi bi-table me-1"></i> Pratinjau Tabel Data
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-preview-chart-btn" data-bs-toggle="tab" data-bs-target="#tab-preview-chart" type="button" role="tab">
                                    <i class="bi bi-bar-chart-line me-1"></i> Grafik
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Tab 1: Pratinjau Tabel Data -->
                            <div class="tab-pane fade show active" id="tab-preview-table" role="tabpanel">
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
                                        <div class="col-md-2 d-none" id="pvYearFilterWrap">
                                            <select id="pvYearFilter" class="form-select form-select-sm">
                                                <option value="">Semua Tahun</option>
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
                            </div>

                            <!-- Tab 2: Grafik -->
                            <div class="tab-pane fade" id="tab-preview-chart" role="tabpanel">
                                <div class="row g-3">
                                    <div class="col-lg-9">
                                        <div class="border rounded-3 p-3 bg-white">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2 mb-3 border-bottom">
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-dark">Grafik Data {{ $data->nama_data }}</h6>
                                                    <small class="text-muted" id="verifChartSubtitle">Visualisasi otomatis dari data tabel</small>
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
                @endif
            </div>
        </div>
    </section>

    @if (count($previewTables) > 0)
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const previewTables = @json($previewTables);
            let activeTableIdx = 0;
            let currentPage = 1;
            let filteredRows = [];
            let tahunColIdx = -1;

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

            function setupYearFilter(tbl) {
                tahunColIdx = -1;
                tbl.headers.forEach((h, idx) => {
                    if (String(h || '').trim().toLowerCase() === 'tahun') tahunColIdx = idx;
                });

                const wrap = document.getElementById('pvYearFilterWrap');
                const sel = document.getElementById('pvYearFilter');
                if (tahunColIdx >= 0) {
                    const years = Array.from(new Set(tbl.rows.map(r => String(r[tahunColIdx] || '').trim()).filter(v => v && v !== '-'))).sort().reverse();
                    if (years.length > 1) {
                        sel.innerHTML = '<option value="">Semua Tahun (' + years.length + ')</option>';
                        years.forEach(y => {
                            const opt = document.createElement('option');
                            opt.value = y;
                            opt.textContent = 'Tahun ' + y;
                            sel.appendChild(opt);
                        });
                        wrap.classList.remove('d-none');
                        return;
                    }
                }
                sel.value = '';
                wrap.classList.add('d-none');
            }

            function applyTableFilterAndRender(resetPage = true) {
                const tbl = previewTables[activeTableIdx];
                if (!tbl) return;

                if (resetPage) currentPage = 1;
                const q = (document.getElementById('pvSearchInput')?.value || '').trim().toLowerCase();
                const yFilter = (document.getElementById('pvYearFilter')?.value || '').trim();
                const perPage = parseInt(document.getElementById('pvPerPage')?.value || '25', 10);

                filteredRows = tbl.rows.filter(r => {
                    if (yFilter && tahunColIdx >= 0 && String(r[tahunColIdx] || '').trim() !== yFilter) {
                        return false;
                    }
                    if (q) {
                        return r.some(cell => String(cell || '').toLowerCase().includes(q));
                    }
                    return true;
                });

                // Render headers
                let theadHtml = '<tr><th class="text-center" style="width: 48px;">No</th>';
                tbl.headers.forEach(h => {
                    theadHtml += '<th>' + escapeHtml(h) + '</th>';
                });
                theadHtml += '</tr>';
                document.getElementById('pvThead').innerHTML = theadHtml;

                // Paginate
                const total = filteredRows.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));
                if (currentPage > totalPages) currentPage = totalPages;
                const start = (currentPage - 1) * perPage;
                const pageRows = filteredRows.slice(start, start + perPage);

                if (pageRows.length === 0) {
                    document.getElementById('pvTbody').innerHTML =
                        '<tr><td colspan="' + (tbl.headers.length + 1) + '" class="text-center py-4 text-muted">Tidak ada baris yang cocok dengan pencarian.</td></tr>';
                } else {
                    let tbodyHtml = '';
                    pageRows.forEach((r, idx) => {
                        tbodyHtml += '<tr><td class="text-center text-muted">' + (start + idx + 1) + '</td>';
                        r.forEach((c, cIdx) => {
                            const hLower = String(tbl.headers[cIdx] || '').toLowerCase();
                            const isMono = hLower.includes('kode') || hLower === 'tahun';
                            tbodyHtml += '<td class="' + (isMono ? 'font-monospace' : '') + '">' + escapeHtml(c !== '' ? c : '-') + '</td>';
                        });
                        tbodyHtml += '</tr>';
                    });
                    document.getElementById('pvTbody').innerHTML = tbodyHtml;
                }

                // Info text
                const end = Math.min(start + pageRows.length, total);
                document.getElementById('pvInfoText').innerHTML = total === 0
                    ? 'Menampilkan 0 data'
                    : 'Menampilkan <strong>' + (start + 1).toLocaleString('id-ID') + '–' + end.toLocaleString('id-ID') + '</strong> dari <strong>' + total.toLocaleString('id-ID') + '</strong> baris' +
                      (total !== tbl.rows.length ? ' (difilter dari ' + tbl.rows.length.toLocaleString('id-ID') + ' total baris)' : '');

                // Pagination controls
                const pagEl = document.getElementById('pvPagination');
                if (totalPages <= 1) {
                    pagEl.innerHTML = '';
                } else {
                    let pagHtml = '<li class="page-item ' + (currentPage === 1 ? 'disabled' : '') + '"><a class="page-link" href="#" data-page="' + (currentPage - 1) + '">&laquo;</a></li>';
                    const windowStart = Math.max(1, currentPage - 2);
                    const windowEnd = Math.min(totalPages, currentPage + 2);
                    if (windowStart > 1) {
                        pagHtml += '<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>';
                        if (windowStart > 2) pagHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    for (let p = windowStart; p <= windowEnd; p++) {
                        pagHtml += '<li class="page-item ' + (p === currentPage ? 'active' : '') + '"><a class="page-link" href="#" data-page="' + p + '">' + p + '</a></li>';
                    }
                    if (windowEnd < totalPages) {
                        if (windowEnd < totalPages - 1) pagHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        pagHtml += '<li class="page-item"><a class="page-link" href="#" data-page="' + totalPages + '">' + totalPages + '</a></li>';
                    }
                    pagHtml += '<li class="page-item ' + (currentPage === totalPages ? 'disabled' : '') + '"><a class="page-link" href="#" data-page="' + (currentPage + 1) + '">&raquo;</a></li>';
                    pagEl.innerHTML = pagHtml;
                }
            }

            document.getElementById('pvSearchInput')?.addEventListener('input', () => applyTableFilterAndRender(true));
            document.getElementById('pvYearFilter')?.addEventListener('change', () => applyTableFilterAndRender(true));
            document.getElementById('pvPerPage')?.addEventListener('change', () => applyTableFilterAndRender(true));
            document.getElementById('pvTableSelect')?.addEventListener('change', function() {
                activeTableIdx = parseInt(this.value, 10) || 0;
                setupYearFilter(previewTables[activeTableIdx]);
                applyTableFilterAndRender(true);
                setupChartSelectors();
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

            // Initialize preview table
            setupYearFilter(previewTables[activeTableIdx]);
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
                const rowsSource = filteredRows.length > 0 ? filteredRows : tbl.rows;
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
                    // Aggregate by unique X so multi-row tables remain clean and readable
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

@push('js')
    <script>
        $(function() {
            $('button.btn-actions').on('click', function(e) {
                e.preventDefault();
                let isAccept = $(this).hasClass('btn-accept');
                let isReject = $(this).hasClass('btn-reject');
                if (isAccept || isReject) {
                    Swal.fire({
                        title: 'Apakah Anda yakin ingin mengkonfirmasi?',
                        showCancelButton: true,
                        confirmButtonText: isAccept ? 'Ya, Setuju' : 'Ya, Revisi',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: isAccept ? '#28a745' : '#dc3545',
                        cancelButtonColor: '#6c757d',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                    url: '{{ route('verifikasi.verify', $data->id) }}',
                                    method: 'PATCH',
                                    data: {
                                        category: 'berkas',
                                        accepted: isAccept ? 1 : 0,
                                        field: $(this).data('name')
                                    }
                                })
                                .then((r) => {
                                    let inputValue = '';
                                    if (r.comment) {
                                        inputValue = r.comment;
                                    }
                                    Swal.fire({
                                        title: 'Komentar untuk field ini',
                                        input: 'textarea',
                                        inputValue: inputValue,
                                        inputAttributes: {
                                            autocapitalize: 'off',
                                            spellCheck: false,
                                        },
                                        showCancelButton: true,
                                        confirmButtonText: 'Simpan',
                                        showLoaderOnConfirm: true,
                                        preConfirm: (comment) => {
                                            return $.post(
                                                    '{{ route('verifikasi.komentar', $data->id) }}', {
                                                        field: $(this).data('name'),
                                                        comment: comment,
                                                        category: 'berkas'
                                                    })
                                                .then(response => {
                                                    if (!response.ok) {
                                                        throw new Error(response.message)
                                                    }
                                                    return response;
                                                })
                                                .catch(error => {
                                                    Swal.showValidationMessage(`Request gagal: ${error}`)
                                                })
                                        },
                                        allowOutsideClick: () => !Swal.isLoading()
                                    }).then((result) => {
                                        Toast.fire({
                                            icon: result.value.ok ? 'success' : 'error',
                                            title: result.value.message
                                        });
                                        location.reload();
                                    });
                                })
                                .catch(() => Toast.fire({
                                    icon: 'error',
                                    title: 'Gagal menyimpan perubahan'
                                }));
                        }
                    });
                } else {
                    $.ajax({
                            url: '{{ route('verifikasi.verify', $data->id) }}',
                            method: 'PATCH',
                            data: {
                                category: 'berkas',
                                accepted: null,
                                field: $(this).data('name')
                            }
                        })
                        .then((r) => {
                            Toast.fire({
                                icon: r.ok ? 'success' : 'error',
                                title: r.message
                            });
                            location.reload();
                        })
                        .catch(() => Toast.fire({
                            icon: 'error',
                            title: 'Gagal menyimpan perubahan'
                        }));
                }
            });
        });
    </script>
@endpush
