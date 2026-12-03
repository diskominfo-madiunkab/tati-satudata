@extends('pages.main.layout')
@section('content')

    <div class="pagetitle">
        <h1>Detail Data: <em>{{ $data->nama_data }}</em></h1>
        {{-- <h1>Detail Data: <em>{{$data->status_id}}</em></h1> --}}
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"></h5>

                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                                    type="button" role="tab" aria-controls="home" aria-selected="true"><i
                                        class="bi bi-card-list"></i> Informasi Data
                                </button>
                            </li>
                            @if ($data->status_id != \App\Models\Data::STATUS_SETUJU)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="metadata" data-bs-toggle="tab"
                                        data-bs-target="#standartab" type="button" role="tab"
                                        aria-controls="profile"><i class="bi bi-info-circle"></i>
                                        Standar Data
                                    </button>
                                </li>

                                @if (
                                    $data->status_id != \App\Models\Data::STATUS_SETUJU_STANDART_DATA &&
                                        $data->status_id != \App\Models\Data::STATUS_PENGAJUAN_STANDART_DATA)
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="metadata" data-bs-toggle="tab"
                                            data-bs-target="#metadatatab" type="button" role="tab"
                                            aria-controls="profile"><i class="bi bi-medium"></i> Metadata
                                        </button>
                                    </li>

                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="berkas-tab" data-bs-toggle="tab"
                                            data-bs-target="#berkastab" type="button" role="tab"
                                            aria-controls="home"><i class="bi bi-files"></i> Berkas
                                        </button>
                                    </li>
                                @endif
                            @endif


                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#historytab"
                                    type="button" role="tab" aria-controls="profile" aria-selected="false"><i
                                        class="bi bi-clock-history"></i> Riwayat Data
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content pt-2">
                            <div class="tab-pane active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <div class="row mb-3" style="padding-top:20px">
                                    <label for="inputText" class="col-sm-2 col-form-label">Nama Data</label>
                                    <div class="col-sm-10">
                                        <input id="nama_data" name="nama_data" type="text" class="form-control"
                                            value="{{ $data->nama_data }}" disabled>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Jenis Data</label>
                                    <div class="col-sm-10">
                                        <select id="jenis_data" name="jenis_data" class="form-select"
                                            value="{{ $data->jenis_data }}" disabled>
                                            <option selected value="{{ $data->jenis_data }}">{{ $data->jenis_data }}
                                            </option>
                                            <option value="Indikator">Indikator</option>
                                            <option value="Variabel">Variabel</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Produsen Data(PIC)</label>
                                    <div class="col-sm-10">
                                        <select id="opd_id" name="opd_id" class="form-select"
                                            aria-label="Default select example" value="{{ $data->opd_id }}" disabled>
                                            <option selected value="{{ $data->opd_id }}">{{ $data->opd->nama_opd }}</option>
                                            @foreach ($opd as $dt)
                                                <option value="{{ $dt->id }}">{{ $dt->nama_opd }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Sumber Referensi</label>
                                    <div class="col-sm-10">
                                        <select id="sumber_data" name="sumber_data" class="form-select"
                                            aria-label="Default select example" value="{{ $data->sumber_data }}"
                                            disabled>
                                            <option selected value="{{ $data->sumber_data }}">{{ $data->sumber_data }}
                                            </option>
                                            <option value="RPJMD">RPJMD</option>
                                            <option value="SPM">SPM</option>
                                            <option value="SDGs">SDGs</option>
                                            <option value="Data Provinsi">Data Provinsi</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Tahun</label>
                                    <div class="col-sm-10">
                                        <input id="nama_data" name="nama_data" type="text" class="form-control"
                                            value="{{ $data->tahun ?? '-' }}" disabled>
                                    </div>
                                </div>
                                <div class="row mb-3" style="padding-top:0px">
                                    <label for="inputText" class="col-sm-2 col-form-label">Jadwal Rilis</label>
                                    <div class="col-sm-10">
                                        <?php
                                        $value = $data->jadwal_rilis ?? '-';
                                        if ($value !== '-') {
                                            $formattedDate = date('d F Y', strtotime($value));
                                        } else {
                                            $formattedDate = '-';
                                        }
                                        ?>
                                        <input id="nama_data" name="nama_data" type="text" class="form-control"
                                            value="<?php echo $formattedDate; ?>" disabled>
                                    </div>
                                </div>
                                <div class="row mb-3" style="padding-top:0px">
                                    <label for="inputText" class="col-sm-2 col-form-label">Jadwal
                                        Pemutakhiran</label>
                                    <div class="col-sm-10">
                                        <input id="nama_data" name="nama_data" type="text" class="form-control"
                                            value="{{ $data->jadwal_pemutakhiran ?? '-' }}" disabled>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="data_prioritas" class="col-sm-2 col-form-label">Data
                                        Prioritas</label>
                                    <div class="col-sm-10">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="data_prioritas"
                                                id="data_prioritas1" value="1"
                                                {{ $data->data_prioritas == 1 ? 'checked' : '' }} disabled>
                                            <label class="form-check-label" for="data_prioritas1">
                                                Ya
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="data_prioritas"
                                                id="data_prioritas0" value="0"
                                                {{ $data->data_prioritas == 0 ? 'checked' : '' }} disabled>
                                            <label class="form-check-label" for="data_prioritas0">
                                                Tidak
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <a href="{{ url()->previous('d_' . auth()->user()->role->name) }}"
                                    class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                            </div>
                            <div class="tab-pane" id="berkastab">
                                {{-- <div class="table-responsive">
                                <table class="table table-stripped datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama</th>
                                            <th>Tgl. Unggah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($berkasData as $berkas)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td><a href="{{$berkas['previewUrl']}}" target="_new">{{$berkas['name'] ??
                                                    '-'}} <i class="bi bi-link"></i></a></td>
                                            <td>{{$berkas['created_at'] ? $berkas['created_at']->format('d/m/Y H:i') :
                                                '-'}}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div> --}}
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="table-tab" data-bs-toggle="tab"
                                            data-bs-target="#table" type="button" role="tab" aria-controls="table"
                                            aria-selected="true">Tabel</button>
                                    </li>
                                    @if ($tables)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="grafik-tab" data-bs-toggle="tab"
                                                data-bs-target="#grafik" type="button" role="tab"
                                                aria-controls="grafik" aria-selected="false">Grafik</button>
                                        </li>
                                    @endif
                                </ul>
                                <div class="tab-content pt-2" id="myTabContent">
                                    <div class="tab-pane fade show active" id="table" role="tabpanel"
                                        aria-labelledby="table-tab">
                                        <div class="col-lg-12">
                                            @if (auth()->user()->hasAnyRole('produsen') && ($data->status_id == 10 || $data->status_id == 7))
                                                <div class="card">
                                                    <div class="row">
                                                        <div class="card-body">
                                                            <div class="card-title">Berkas Data
                                                                <h6>Sebelum mengunggah berkas harap unduh template untuk
                                                                    mengunggah berkas</h6>
                                                            </div>

                                                            <form action="{{ route('visual.data.store') }}"
                                                                method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="number" value="{{ $data->id }}"
                                                                    name="id_data" id="id_data" hidden>
                                                                <input type="file" name="berkas" id="berkas"
                                                                    class="form-control"
                                                                    style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;"
                                                                    required>

                                                                <div class="footer">
                                                                    <button type="submit" class="btn btn-primary"
                                                                        id="store">Tambah</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @php
                                                $detailPreviewTables = [];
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
                                                        $detailPreviewTables[] = [
                                                            'title' => $tbl->namatabel ?? ($data->nama_data . ' #' . ($tIdx + 1)),
                                                            'headers' => $hList,
                                                            'rows' => $rList,
                                                        ];
                                                    }
                                                } elseif (!empty($data->data_grid_json)) {
                                                    $decodedGrid = json_decode($data->data_grid_json, true);
                                                    if (is_array($decodedGrid) && !empty($decodedGrid['headers']) && !empty($decodedGrid['rows'])) {
                                                        $detailPreviewTables[] = [
                                                            'title' => $decodedGrid['nama_tabel'] ?? $data->nama_data,
                                                            'headers' => array_values($decodedGrid['headers']),
                                                            'rows' => array_values($decodedGrid['rows']),
                                                        ];
                                                    }
                                                }

                                                $detailRowVerifications = [];
                                                if ($data->relationLoaded('verifikasi')) {
                                                    foreach ($data->verifikasi->where('category', 'berkas') as $vItem) {
                                                        if (str_starts_with((string) $vItem->field, 'row_')) {
                                                            $detailRowVerifications[$vItem->field] = [
                                                                'accepted' => (int) $vItem->accepted,
                                                                'comment' => (string) ($vItem->comment ?? ''),
                                                            ];
                                                        }
                                                    }
                                                }
                                            @endphp

                                            <style>
                                                .detail-table-card {
                                                    border: 1px solid #e2e8f0;
                                                    border-radius: 0.75rem;
                                                    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
                                                    overflow: hidden;
                                                }
                                                .detail-toolbar {
                                                    background: #f8fafc;
                                                    border: 1px solid #e2e8f0;
                                                    border-radius: 0.5rem;
                                                    padding: 0.75rem 0.9rem;
                                                }
                                                .detail-scroll-box {
                                                    max-height: 540px;
                                                    overflow: auto;
                                                    border: 1px solid #e2e8f0;
                                                    border-radius: 0.5rem;
                                                }
                                                .detail-data-table {
                                                    border-collapse: separate;
                                                    border-spacing: 0;
                                                    margin-bottom: 0;
                                                }
                                                .detail-data-table thead th {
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
                                                .detail-data-table tbody td {
                                                    font-size: 0.83rem;
                                                    padding: 0.55rem 0.75rem;
                                                    border-bottom: 1px solid #eef2f6;
                                                    color: #334155;
                                                    vertical-align: middle;
                                                }
                                                .detail-data-table tbody tr:hover {
                                                    background-color: #f8fafc;
                                                }
                                                .detail-data-table tbody tr.row-verified {
                                                    background-color: #f0fdf4;
                                                }
                                                .detail-data-table tbody tr.row-revisi {
                                                    background-color: #fef2f2;
                                                }
                                            </style>

                                            <div class="card detail-table-card bg-white mb-3">
                                                <div class="card-body p-4">
                                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom">
                                                        <div>
                                                            <h5 class="fw-bold text-dark mb-1" id="dtTableTitle">
                                                                <i class="bi bi-table text-primary me-2"></i>{{ $detailPreviewTables[0]['title'] ?? $data->nama_data }}
                                                            </h5>
                                                            <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                                                                @if (!empty($data->tahun))
                                                                    <span class="badge bg-light text-dark border">Tahun {{ $data->tahun }}</span>
                                                                @endif
                                                                @if ($data->is_from_walidata && !empty($data->value_sipd))
                                                                    <span class="badge bg-info text-dark">Value E-Walidata: {{ $data->value_sipd }}</span>
                                                                @endif
                                                                <span class="badge bg-primary text-white" id="dtTotalRowsBadge">0 baris</span>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                                            @foreach ($get_berkas as $berkas1)
                                                                <a href="{{ Storage::url($berkas1->path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> {{ $berkas1->name ?? 'Unduh Berkas' }}
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    @if (count($detailPreviewTables) > 0)
                                                        <div class="detail-toolbar mb-3">
                                                            <div class="row g-2 align-items-center">
                                                                @if (count($detailPreviewTables) > 1)
                                                                    <div class="col-md-3">
                                                                        <select id="dtTableSelect" class="form-select form-select-sm">
                                                                            @foreach ($detailPreviewTables as $ptIdx => $pt)
                                                                                <option value="{{ $ptIdx }}">{{ $pt['title'] }} ({{ count($pt['rows']) }} baris)</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                @endif
                                                                <div class="col-md-4">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                                                        <input type="text" id="dtSearchInput" class="form-control" placeholder="Cari wilayah, tahun, kategori, atau nilai...">
                                                                    </div>
                                                                </div>
                                                                <div class="col-auto d-none" id="dtYearFilterWrap">
                                                                    <select id="dtYearFilter" class="form-select form-select-sm" style="width: auto;">
                                                                        <option value="">Semua Tahun</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-auto ms-auto d-flex align-items-center gap-2">
                                                                    <label for="dtPerPage" class="small text-muted mb-0">Tampil:</label>
                                                                    <select id="dtPerPage" class="form-select form-select-sm" style="width: auto;">
                                                                        <option value="10">10</option>
                                                                        <option value="25" selected>25</option>
                                                                        <option value="50">50</option>
                                                                        <option value="100">100</option>
                                                                        <option value="999999">Semua</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="detail-scroll-box mb-3">
                                                            <table class="table table-hover detail-data-table" id="dtPreviewTable">
                                                                <thead id="dtThead"></thead>
                                                                <tbody id="dtTbody"></tbody>
                                                            </table>
                                                        </div>

                                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                                            <div class="small text-muted" id="dtInfoText">Menampilkan data...</div>
                                                            <nav aria-label="Navigasi halaman tabel detail">
                                                                <ul class="pagination pagination-sm mb-0" id="dtPagination"></ul>
                                                            </nav>
                                                        </div>
                                                    @else
                                                        <div class="text-center py-4 text-muted small">
                                                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                                                            Belum ada data tabel yang tersedia untuk dataset ini.
                                                        </div>
                                                    @endif

                                                    <div class="pt-2 border-top">
                                                        <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-secondary px-3">
                                                            <i class="bi bi-arrow-left me-1"></i> Kembali
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <script>
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    const dtTables = @json($detailPreviewTables);
                                                    const dtRowVerif = @json($detailRowVerifications);
                                                    const dtHasVerif = Object.keys(dtRowVerif || {}).length > 0;
                                                    const dtTargetYear = {{ intval($data->tahun ?? date('Y')) }};
                                                    if (!dtTables || !dtTables.length) return;

                                                    let dtActiveIdx = 0;
                                                    let dtPage = 1;
                                                    let dtTahunCol = -1;
                                                    let dtIndexed = [];

                                                    function dtEsc(s) {
                                                        return String(s == null ? '' : s)
                                                            .replace(/&/g, '&amp;')
                                                            .replace(/</g, '&lt;')
                                                            .replace(/>/g, '&gt;')
                                                            .replace(/"/g, '&quot;');
                                                    }

                                                    function dtPrepareTable(tbl) {
                                                        dtTahunCol = -1;
                                                        tbl.headers.forEach((h, i) => {
                                                            if (String(h || '').trim().toLowerCase() === 'tahun') dtTahunCol = i;
                                                        });

                                                        const yearsSet = new Set();
                                                        dtIndexed = tbl.rows.map((cells, idx) => {
                                                            const norm = tbl.headers.map((_, ci) => (Array.isArray(cells) && ci < cells.length && cells[ci] !== null && cells[ci] !== undefined) ? String(cells[ci]) : '-');
                                                            let yr = '';
                                                            if (dtTahunCol >= 0) {
                                                                yr = String(norm[dtTahunCol] || '').trim();
                                                                if (/^\d{4}$/.test(yr)) yearsSet.add(yr);
                                                            }
                                                            return { idx, rowKey: 'row_' + idx, year: yr, cells: norm };
                                                        });

                                                        const yearWrap = document.getElementById('dtYearFilterWrap');
                                                        const yearSel = document.getElementById('dtYearFilter');
                                                        if (yearsSet.size > 1 && yearSel) {
                                                            const sortedYears = Array.from(yearsSet).sort((a, b) => Number(b) - Number(a));
                                                            yearSel.innerHTML = '<option value="">Semua Tahun (' + sortedYears.length + ')</option>' +
                                                                sortedYears.map(y => '<option value="' + dtEsc(y) + '">Tahun ' + dtEsc(y) + '</option>').join('');
                                                            yearWrap.classList.remove('d-none');
                                                        } else if (yearWrap) {
                                                            yearWrap.classList.add('d-none');
                                                        }

                                                        const titleEl = document.getElementById('dtTableTitle');
                                                        if (titleEl) titleEl.innerHTML = '<i class="bi bi-table text-primary me-2"></i>' + dtEsc(tbl.title);
                                                        const badgeEl = document.getElementById('dtTotalRowsBadge');
                                                        if (badgeEl) badgeEl.textContent = dtIndexed.length.toLocaleString('id-ID') + ' baris';
                                                    }

                                                    function dtRender(resetPage = true) {
                                                        if (resetPage) dtPage = 1;
                                                        const tbl = dtTables[dtActiveIdx];
                                                        const q = (document.getElementById('dtSearchInput')?.value || '').trim().toLowerCase();
                                                        const yrFilter = document.getElementById('dtYearFilter')?.value || '';
                                                        const perPage = parseInt(document.getElementById('dtPerPage')?.value || '25', 10) || 25;

                                                        const filtered = dtIndexed.filter(item => {
                                                            if (yrFilter && item.year !== yrFilter) return false;
                                                            if (q && !item.cells.some(c => c.toLowerCase().includes(q))) return false;
                                                            return true;
                                                        });

                                                        // Render header
                                                        let th = '<tr><th class="text-center" style="width: 48px;">No</th>';
                                                        tbl.headers.forEach(h => { th += '<th>' + dtEsc(h) + '</th>'; });
                                                        if (dtHasVerif) {
                                                            th += '<th class="text-center" style="min-width: 140px;">Status Verifikasi</th>';
                                                        }
                                                        th += '</tr>';
                                                        document.getElementById('dtThead').innerHTML = th;

                                                        // Paginate
                                                        const total = filtered.length;
                                                        const totalPages = Math.max(1, Math.ceil(total / perPage));
                                                        if (dtPage > totalPages) dtPage = totalPages;
                                                        const start = (dtPage - 1) * perPage;
                                                        const slice = filtered.slice(start, start + perPage);
                                                        const colSpan = tbl.headers.length + (dtHasVerif ? 2 : 1);

                                                        if (!slice.length) {
                                                            document.getElementById('dtTbody').innerHTML =
                                                                '<tr><td colspan="' + colSpan + '" class="text-center py-4 text-muted">Tidak ada baris yang cocok dengan pencarian.</td></tr>';
                                                        } else {
                                                            let tb = '';
                                                            slice.forEach((item, i) => {
                                                                const v = dtHasVerif ? (dtRowVerif[item.rowKey] || null) : null;
                                                                const isHist = /^\d{4}$/.test(item.year) && Number(item.year) < dtTargetYear;
                                                                const trCls = v ? (v.accepted === 1 ? 'row-verified' : 'row-revisi') : '';
                                                                tb += '<tr class="' + trCls + '"><td class="text-center text-muted">' + (start + i + 1) + '</td>';
                                                                item.cells.forEach((c, ci) => {
                                                                    const hLow = String(tbl.headers[ci] || '').toLowerCase();
                                                                    const mono = hLow.includes('kode') || hLow === 'tahun';
                                                                    tb += '<td class="' + (mono ? 'font-monospace' : '') + '">' + dtEsc(c !== '' ? c : '-') + '</td>';
                                                                });
                                                                if (dtHasVerif) {
                                                                    let stHtml = '';
                                                                    if (v && v.accepted === 1) {
                                                                        stHtml = '<span class="badge bg-success text-white"><i class="bi bi-check-circle me-1"></i>Terverifikasi</span>';
                                                                    } else if (v && v.accepted === 0) {
                                                                        stHtml = '<span class="badge bg-danger text-white"><i class="bi bi-x-circle me-1"></i>Revisi</span>';
                                                                        if (v.comment) stHtml += '<div class="small text-danger mt-1" style="font-size: 0.72rem; white-space: normal;">' + dtEsc(v.comment) + '</div>';
                                                                    } else if (isHist) {
                                                                        stHtml = '<span class="badge bg-secondary text-white">Historis</span>';
                                                                    } else {
                                                                        stHtml = '<span class="badge bg-warning text-dark">Belum Dicek</span>';
                                                                    }
                                                                    tb += '<td class="text-center">' + stHtml + '</td>';
                                                                }
                                                                tb += '</tr>';
                                                            });
                                                            document.getElementById('dtTbody').innerHTML = tb;
                                                        }

                                                        const end = Math.min(start + slice.length, total);
                                                        document.getElementById('dtInfoText').innerHTML = total === 0
                                                            ? 'Menampilkan 0 data'
                                                            : 'Menampilkan <strong>' + (start + 1).toLocaleString('id-ID') + '–' + end.toLocaleString('id-ID') + '</strong> dari <strong>' + total.toLocaleString('id-ID') + '</strong> baris';

                                                        const pagEl = document.getElementById('dtPagination');
                                                        if (totalPages <= 1) {
                                                            pagEl.innerHTML = '';
                                                        } else {
                                                            let pHtml = '<li class="page-item ' + (dtPage === 1 ? 'disabled' : '') + '"><a class="page-link" href="#" data-p="' + (dtPage - 1) + '">&laquo;</a></li>';
                                                            const ws = Math.max(1, dtPage - 2);
                                                            const we = Math.min(totalPages, dtPage + 2);
                                                            if (ws > 1) {
                                                                pHtml += '<li class="page-item"><a class="page-link" href="#" data-p="1">1</a></li>';
                                                                if (ws > 2) pHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                                            }
                                                            for (let p = ws; p <= we; p++) {
                                                                pHtml += '<li class="page-item ' + (p === dtPage ? 'active' : '') + '"><a class="page-link" href="#" data-p="' + p + '">' + p + '</a></li>';
                                                            }
                                                            if (we < totalPages) {
                                                                if (we < totalPages - 1) pHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                                                pHtml += '<li class="page-item"><a class="page-link" href="#" data-p="' + totalPages + '">' + totalPages + '</a></li>';
                                                            }
                                                            pHtml += '<li class="page-item ' + (dtPage === totalPages ? 'disabled' : '') + '"><a class="page-link" href="#" data-p="' + (dtPage + 1) + '">&raquo;</a></li>';
                                                            pagEl.innerHTML = pHtml;
                                                        }
                                                    }

                                                    document.getElementById('dtSearchInput')?.addEventListener('input', () => dtRender(true));
                                                    document.getElementById('dtYearFilter')?.addEventListener('change', () => dtRender(true));
                                                    document.getElementById('dtPerPage')?.addEventListener('change', () => dtRender(true));
                                                    document.getElementById('dtTableSelect')?.addEventListener('change', function() {
                                                        dtActiveIdx = parseInt(this.value, 10) || 0;
                                                        dtPrepareTable(dtTables[dtActiveIdx]);
                                                        dtRender(true);
                                                    });
                                                    document.getElementById('dtPagination')?.addEventListener('click', function(e) {
                                                        const a = e.target.closest('a[data-p]');
                                                        if (!a) return;
                                                        e.preventDefault();
                                                        const target = parseInt(a.getAttribute('data-p'), 10);
                                                        if (!isNaN(target) && target >= 1) {
                                                            dtPage = target;
                                                            dtRender(false);
                                                        }
                                                    });

                                                    dtPrepareTable(dtTables[0]);
                                                    dtRender(true);
                                                });
                                            </script>
                                        </div>
                                    </div>
                                    @if ($tables)
                                        <div class="tab-pane fade" id="grafik" role="tabpanel"
                                            aria-labelledby="grafik-tab">
                                            <div class="row">
                                                <div class="col-lg-9">
                                                    @foreach ($tables as $table)
                                                        <div class="card">
                                                            <div class="card-body">
                                                                <h5 class="card-title">Grafik Data {{ $data->nama_data }}
                                                                </h5>
                                                                <div>
                                                                    <label for="chartTypeSelect">Pilih Jenis
                                                                        Grafik:</label>
                                                                    <select id="chartTypeSelect">
                                                                        <option value="bar">Bar Chart</option>
                                                                        <option value="line">Line Chart</option>
                                                                    </select>
                                                                </div>

                                                                <div id="chartContainer">
                                                                    <div id="chart"></div>
                                                                </div>
                                                                {{-- <div id="columnChart{{ $loop->index }}"></div>
                                                    <div id="lineChart{{ $loop->index }}"></div> --}}
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="col-lg-3">
                                                    @foreach ($tables as $k => $table)
                                                        <div class="card" style="margin-bottom: 55%">
                                                            <div class="card-body">
                                                                <form id="grafikForm{{ $k }}"
                                                                    action="{{ route('chart.storeDataByFilter') }}"
                                                                    method="POST" enctype="multipart/form-data">
                                                                    @csrf
                                                                    <input type="text" name="id_data" id="id_data"
                                                                        value="{{ $data->id }}" hidden>
                                                                    <input type="text" name="id_table" id="id_table"
                                                                        value="{{ $table['table']['id'] }}" hidden>
                                                                    <h5 class="card-title">Filter</h5>

                                                                    <label
                                                                        for="dropdown_axis_x_{{ $table['table']['id'] }}">Axis
                                                                        X</label>
                                                                    <select name="axis_x"
                                                                        id="dropdown_axis_x_{{ $k }}"
                                                                        class="form-select select2 select-axis-x"
                                                                        aria-label="Default select example">
                                                                        <option value="0">-- Data Tunggal --</option>
                                                                        @foreach ($table['headers'] as $header)
                                                                            {{-- @if (empty(sizeOf($existingData)))
                                                            <option value="">--Tidak Ada Data--</option>
                                                            @else --}}
                                                                            <option value="{{ $header->id }}"
                                                                                @if ($existingData->isNotEmpty() && isset($existingData[$k]) && $existingData[$k]->axis_x == $header->id) selected @endif>
                                                                                {{ $header->header }}
                                                                            </option>
                                                                            {{-- @endif --}}
                                                                        @endforeach
                                                                    </select>

                                                                    <label
                                                                        for="dropdown_axis_y_{{ $table['table']['id'] }}">Axis
                                                                        Y</label>
                                                                    <span
                                                                        class="badge border-warning border-1 text-warning">*Inputan
                                                                        berupa nilai</span>
                                                                    <select name="axis_y"
                                                                        id="dropdown_axis_y_{{ $k }}"
                                                                        class="form-select select2 select-axis-y"
                                                                        aria-label="Default select example">
                                                                        @foreach ($table['headers'] as $header)
                                                                            {{-- @if (empty(sizeOf($existingData)))
                                                            <option value="">--Tidak Ada Data--</option>
                                                            @else --}}
                                                                            <option value="{{ $header->id }}"
                                                                                @if ($existingData->isNotEmpty() && isset($existingData[$k]) && $existingData[$k]->axis_y == $header->id) selected @endif>
                                                                                {{ $header->header }}
                                                                            </option>
                                                                            {{-- @endif --}}
                                                                        @endforeach
                                                                    </select>

                                                                    <label
                                                                        for="dropdown_category_{{ $table['table']['id'] }}">Kategori</label>
                                                                    <select name="kategori"
                                                                        id="dropdown_category_{{ $k }}"
                                                                        class="form-select select2 select-category"
                                                                        aria-label="Default select example">
                                                                        @foreach ($table['headers'] as $header)
                                                                            {{-- @if (empty(sizeOf($existingData)))
                                                            <option value="">--Tidak Ada Data--</option>
                                                            @else --}}
                                                                            @if ($header->header == 'Tahun')
                                                                                <option value="{{ $header->id }}"
                                                                                    @if ($existingData->isNotEmpty() && isset($existingData[$k]) && $existingData[$k]->kategori == $header->id) selected @endif>
                                                                                    {{ $header->header }}</option>
                                                                            @endif
                                                                            {{-- @endif --}}
                                                                        @endforeach
                                                                    </select>

                                                                    <br>
                                                                    @if (auth()->user()->hasRole('produsen'))
                                                                        <button type="submit"
                                                                            id="btn-submit{{ $k }}"
                                                                            class="btn btn-success"> Tampilkan
                                                                        </button>
                                                                    @endif
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                        </div>
                                    @endif
                                </div>
                                @if ($data->relationLoaded('verifikasi'))
                                    <section class="section">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="card-title">Revisi Berkas Data</div>
                                                        <div class="table-responsive">
                                                            <table class="table table-stripped datatable">
                                                                <thead>
                                                                    <tr>
                                                                        <th>#</th>
                                                                        <th>Nama Berkas</th>
                                                                        <th>Status</th>
                                                                        <th>Komentar</th>
                                                                        @if (auth()->user()->hasAnyRole('produsen'))
                                                                            <th>Aksi</th>
                                                                        @endif
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($data->berkas as $berkas)
                                                                        @php
                                                                            $v = $data->verifikasi->firstWhere(
                                                                                'field',
                                                                                $berkas['id'],
                                                                            );
                                                                            // dd();
                                                                        @endphp
                                                                        <tr>

                                                                            <td>{{ $loop->iteration }}</td>
                                                                            <td>
                                                                                <a href="{{ route('filepreview', ['payload' => Crypt::encryptString($berkas->path)]) }}"
                                                                                    target="_new">{{ $berkas['name'] ?? '-' }}
                                                                                    <i class="bi bi-link"></i></a>
                                                                            </td>
                                                                            <td>
                                                                                <h5>
                                                                                    @if ($v === null)
                                                                                        <span
                                                                                            class="badge border-info text-info">Belum
                                                                                            Diverifikasi</span>
                                                                                    @elseif($v->accepted == 0)
                                                                                        <span
                                                                                            class="badge border-danger text-danger">Revisi</span>
                                                                                    @elseif($v->accepted == 1)
                                                                                        <span
                                                                                            class="badge border-success text-success">Disetujui</span>
                                                                                    @endif
                                                                                </h5>
                                                                            </td>
                                                                            <td>
                                                                                <em>{{ $v && $v->comment ? $v->comment : '-' }}</em>
                                                                            </td>
                                                                            @if (auth()->user()->hasAnyRole('produsen'))
                                                                                <td><a href="javascript:void(0)"
                                                                                        class="btn btn-outline-danger btn-sm"
                                                                                        onclick='$("#modal-hapus").modal("show");
                                                    $("#id_berkas").val("{{ $berkas->id }}");
                                                    $("#id_visualdata").val("{{ $berkas->visual_id }}");
                                                    $("#tahunhapus").val("{{ $data->tahun }}");'>
                                                                                        <i class="bi bi-trash"></i>
                                                                                        Hapus</a></td>
                                                                            @endif
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                @endif
                            </div>
                            <div class="tab-pane" id="standartab">
                                <div class="row mb-3">
                                    <label for="kode" class="col-sm-2 col-form-label">Kode</label>
                                    <div class="col-sm-10">
                                        <textarea id="kode" name="kode" class="form-control" placeholder="kode Standar Data" readonly>{{ old('kode', optional($data->standar)->kode) }}</textarea>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="konsep" class="col-sm-2 col-form-label">Konsep</label>
                                    <div class="col-sm-10">
                                        <textarea id="konsep" name="konsep" class="form-control" placeholder="Konsep Standar Data" readonly>{{ old('konsep', optional($data->standar)->konsep) }}</textarea>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="definisi" class="col-sm-2 col-form-label">Definisi</label>
                                    <div class="col-sm-10">
                                        <textarea id="definisi" name="definisi" class="form-control" placeholder="Definisi Standar Data" readonly>{{ old('definisi', optional($data->standar)->definisi) }}</textarea>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="klasifikasi" class="col-sm-2 col-form-label">Klasifikasi</label>
                                    <div class="col-sm-10">
                                        <textarea id="klasifikasi" name="klasifikasi" class="form-control" placeholder="Klasifikasi Standar Data" readonly>{{ old('klasifikasi', optional($data->standar)->klasifikasi) }}</textarea>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="ukuran" class="col-sm-2 col-form-label">Ukuran</label>
                                    <div class="col-sm-10">
                                        <textarea id="ukuran" name="ukuran" class="form-control" placeholder="Ukuran Standar Data" readonly>{{ old('ukuran', optional($data->standar)->ukuran) }}</textarea>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="satuan" class="col-sm-2 col-form-label">Satuan</label>
                                    <div class="col-sm-10">
                                        <textarea id="satuan" name="satuan" class="form-control" placeholder="Satuan Standar Data" readonly>{{ old('satuan', optional($data->standar)->satuan) }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="metadatatab">
                                @if (strtolower($data->jenis_data) == 'indikator')
                                    <div class="row mb-3">
                                        <label for="nama" class="col-sm-2 col-form-label">Nama Indikator</label>
                                        <div class="col-sm-10">
                                            <input id="nama" name="nama" type="text"
                                                class="form-control {{ isset($nama) ? ($nama->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Nama Indikator" value="{{ old('nama', $data->nama_data) }}"
                                                readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="konsep" class="col-sm-2 col-form-label">Konsep</label>
                                        <div class="col-sm-10">
                                            <input id="konsep" name="konsep" type="text"
                                                class="form-control {{ isset($konsep) ? ($konsep->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Konsep"
                                                value="{{ old('ukuran', optional($data->indikator)->konsep ?? optional($data->standar)->konsep) }}"
                                                readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Definisi" class="col-sm-2 col-form-label">Definisi</label>
                                        <div class="col-sm-10">
                                            <textarea name="definisi"
                                                class="form-control {{ isset($definisi) ? ($definisi->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                style="height: 100px" spellcheck="false" placeholder="Definisi" readonly>{{ old('definisi', optional($data->indikator)->definisi ?? optional($data->standar)->definisi) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="interpretasi" class="col-sm-2 col-form-label">Interpretasi</label>
                                        <div class="col-sm-10">
                                            <input id="interpretasi" name="interpretasi" type="text"
                                                class="form-control {{ isset($interpretasi) ? ($interpretasi->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Interpretasi"
                                                value="{{ old('interpretasi', optional($data->indikator)->interpretasi) }}"
                                                readonly>
                                        </div>
                                    </div>

                                    @php
                                        $isImage =
                                            optional($data->indikator)->metode &&
                                            Str::startsWith(optional($data->indikator)->metode, 'public/');
                                    @endphp
                                    <div class="row mb-3">
                                        <label for="metode" class="col-sm-2 col-form-label">Metode / Rumus
                                            Perhitungan</label>
                                        <div class="col-sm-6">
                                            @if ($isImage)
                                                <img class="img-fluid rounded" height="250px" width="250px"
                                                    src="{{ Storage::url(optional($data->indikator)->metode) }}">
                                            @else
                                                <textarea name="metode" id="metode" class="form-control" disabled>{{ optional($data->indikator)->metode }}</textarea>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="ukuran" class="col-sm-2 col-form-label">Ukuran</label>
                                        <div class="col-sm-10">
                                            <input id="ukuran" name="ukuran" type="text"
                                                class="form-control {{ isset($ukuran) ? ($ukuran->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Ukuran"
                                                value="{{ old('ukuran', optional($data->indikator)->ukuran ?? optional($data->standar)->ukuran) }}"
                                                readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="satuan" class="col-sm-2 col-form-label">Satuan</label>
                                        <div class="col-sm-10">
                                            <input id="satuan" name="satuan" type="text"
                                                class="form-control {{ isset($satuan) ? ($satuan->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Satuan"
                                                value="{{ old('satuan', optional($data->indikator)->satuan ?? optional($data->standar)->satuan) }}"
                                                readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="klasifikasi_penyajian" class="col-sm-2 col-form-label">Klasifikasi
                                            Penyajian</label>
                                        <div class="col-sm-10">
                                            <textarea name="klasifikasi_penyajian"
                                                class="form-control {{ isset($klasifikasi_penyajian) ? ($klasifikasi_penyajian->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                style="height: 100px" spellcheck="false" placeholder="Klasifikasi Penyajian" readonly>{{ old('klasifikasi_penyajian', optional($data->indikator)->klasifikasi_penyajian) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="komposit" class="col-sm-2 col-form-label">Apakah indikator
                                            komposit?</label>
                                        <div class="col-sm-10">
                                            <div class="form-check"><input class="form-check-input" type="radio"
                                                    name="komposit" id="komposit1" value="1"
                                                    {{ old('komposit', optional($data->indikator)->komposit) == 1 ? 'checked' : '' }}
                                                    disabled>
                                                <label class="form-check-label" for="gridRadios1"> Ya </label>
                                            </div>
                                            <div class="form-check"><input class="form-check-input" type="radio"
                                                    name="komposit" id="komposit2" value="0"
                                                    {{ old('komposit', optional($data->indikator)->komposit) == 0 ||
                                                    empty(old('komposit', optional($data->indikator)->komposit))
                                                        ? 'checked'
                                                        : '' }}
                                                    disabled> <label class="form-check-label" for="gridRadios1"> Tidak
                                                </label></div>
                                        </div>
                                    </div>

                                    <section class="komposit-section">
                                        <div class="row mb-3">
                                            <label for="publikasi_indikator_pembangun"
                                                class="col-sm-2 col-form-label">Publikasi
                                                Ketersediaan
                                                Indikator Pembangun</label>
                                            <div class="col-sm-10">
                                                <input id="publikasi_indikator_pembangun"
                                                    name="publikasi_indikator_pembangun" type="text"
                                                    class="form-control {{ isset($publikasi_indikator_pembangun) ? ($publikasi_indikator_pembangun->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                    value="{{ old('publikasi_indikator_pembangun', optional($data->indikator)->publikasi_indikator_pembangun) }}"
                                                    readonly>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="nama_indikator_pembangun" class="col-sm-2 col-form-label">Nama
                                                Indikator
                                                Pembangun</label>
                                            <div class="col-sm-10">
                                                <textarea name="nama_indikator_pembangun"
                                                    class="form-control {{ isset($nama_indikator_pembangun) ? ($nama_indikator_pembangun->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                    style="height: 100px" spellcheck="false" placeholder="Nama Indikator Pembangun" readonly>{{ old('nama_indikator_pembangun', optional($data->indikator)->nama_indikator_pembangun) }}</textarea>
                                                <small class="text-muted">Daftar nama dipisah menggunakan enter.</small>
                                            </div>
                                        </div>
                                    </section>
                                    <section class="no-komposit-section">
                                        <div class="row mb-3">
                                            <label for="nama_variabel_pembangun" class="col-sm-2 col-form-label">Nama
                                                Variabel
                                                Pembangun</label>
                                            <div class="col-sm-10">
                                                <textarea name="nama_variabel_pembangun"
                                                    class="form-control {{ isset($nama_variabel_pembangun) ? ($nama_variabel_pembangun->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                    style="height: 100px" spellcheck="false" placeholder="Nama Variabel Pembangun" readonly>{{ old('nama_variabel_pembangun', optional($data->indikator)->nama_variabel_pembangun) }}</textarea>
                                                <small class="text-muted">Daftar nama dipisah menggunakan enter.</small>
                                            </div>
                                        </div>
                                    </section>

                                    <div class="row mb-3">
                                        <label for="level_estimasi" class="col-sm-2 col-form-label">Level Estimasi</label>
                                        <div class="col-sm-10">
                                            <select
                                                class="form-control form-select {{ isset($level_estimasi) ? ($level_estimasi->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                name="level_estimasi" id="level_estimasi" disabled>
                                                <option value="nasional"
                                                    {{ old('level_estimasi', optional($data->indikator)->level_estimasi) == 'nasional' ||
                                                    empty(old('level_estimasi', optional($data->indikator)->level_estimasi))
                                                        ? 'selected'
                                                        : '' }}>
                                                    Nasional
                                                </option>
                                                <option value="provinsi"
                                                    {{ old('level_estimasi', optional($data->indikator)->level_estimasi) == 'provinsi' ? 'selected' : '' }}>
                                                    Provinsi
                                                </option>
                                                <option value="kabupaten"
                                                    {{ old('level_estimasi', optional($data->indikator)->level_estimasi) == 'kabupaten' ? 'selected' : '' }}>
                                                    Kabupaten/kota</option>
                                                <option value="perangkat_daerah"
                                                    {{ old('level_estimasi', optional($data->indikator)->level_estimasi) == 'perangkat_daerah' ? 'selected' : '' }}>
                                                    Perangkat Daerah</option>
                                                <option value="kecamatan"
                                                    {{ old('level_estimasi', optional($data->indikator)->level_estimasi) == 'kecamatan' ? 'selected' : '' }}>
                                                    Kecamatan
                                                </option>
                                                <option value="kelurahan"
                                                    {{ old('level_estimasi', optional($data->indikator)->level_estimasi) == 'kelurahan' ? 'selected' : '' }}>
                                                    Desa/Kelurahan</option>
                                                <option value="rt"
                                                    {{ old('level_estimasi', optional($data->indikator)->level_estimasi) == 'rt' ? 'selected' : '' }}>
                                                    Rumah Tangga
                                                </option>
                                                <option value="individu"
                                                    {{ old('level_estimasi', optional($data->indikator)->level_estimasi) == 'individu' ? 'selected' : '' }}>
                                                    Individu
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="umum1" class="col-sm-2 col-form-label">Apakah kolom ini dapat
                                            diakses
                                            umum</label>
                                        <div class="col-sm-10">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="umum"
                                                    id="umum1" value="1"
                                                    {{ old('umum', optional($data->indikator)->umum) == 1 || empty(old('umum', optional($data->indikator)->umum))
                                                        ? 'checked'
                                                        : '' }}
                                                    disabled>
                                                <label class="form-check-label" for="umum1">
                                                    Ya
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="umum"
                                                    id="umum2" value="0"
                                                    {{ old('umum', optional($data->indikator)->umum) == 0 ? 'checked' : '' }}
                                                    disabled>
                                                <label class="form-check-label" for="umum2">
                                                    Tidak
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="row mb-3">
                                        <label for="nama" class="col-sm-2 col-form-label">Nama Variabel</label>
                                        <div class="col-sm-10">
                                            <input id="nama" name="nama" type="text"
                                                class="form-control {{ isset($nama) ? ($nama->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Nama Variabel" value="{{ old('nama', $data->nama_data) }}"
                                                readonly>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="alias" class="col-sm-2 col-form-label">Alias</label>
                                        <div class="col-sm-10">
                                            <input id="alias" name="alias" type="text"
                                                class="form-control {{ isset($alias) ? ($alias->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Alias"
                                                value="{{ old('alias', optional($data->variabel)->alias) }}" readonly>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="konsep" class="col-sm-2 col-form-label">Konsep</label>
                                        <div class="col-sm-10">
                                            <textarea name="konsep"
                                                class="form-control {{ isset($konsep) ? ($konsep->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                style="height: 100px" spellcheck="false" placeholder="Konsep" readonly>{{ old('konsep', optional($data->variabel)->konsep ?? optional($data->standar)->konsep) }}</textarea>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="definisi" class="col-sm-2 col-form-label">Definisi</label>
                                        <div class="col-sm-10">
                                            <input id="definisi" name="definisi" type="text"
                                                class="form-control {{ isset($definisi) ? ($definisi->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Definisi"
                                                value="{{ old('definisi', optional($data->variabel)->definisi ?? optional($data->standar)->definisi) }}"
                                                readonly>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="referensi_pemilihan" class="col-sm-2 col-form-label">Referensi
                                            Pemilihan</label>
                                        <div class="col-sm-10">
                                            <input id="referensi_pemilihan" name="referensi_pemilihan" type="text"
                                                class="form-control {{ isset($referensi_pemilihan) ? ($referensi_pemilihan->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Referensi Pemilihan"
                                                value="{{ old('referensi_pemilihan', optional($data->variabel)->referensi_pemilihan) }}"
                                                readonly>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="referensi_waktu" class="col-sm-2 col-form-label">Referensi
                                            Waktu</label>
                                        <div class="col-sm-10">
                                            <input id="referensi_waktu" name="referensi_waktu" type="text"
                                                class="form-control {{ isset($referensi_waktu) ? ($referensi_waktu->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Referensi Waktu"
                                                value="{{ old('referensi_waktu', optional($data->variabel)->referensi_waktu) }}"
                                                readonly>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="tipe_data" class="col-sm-2 col-form-label">Tipe Data</label>
                                        <div class="col-sm-10">
                                            <select
                                                class="form-control {{ isset($tipe_data) ? ($tipe_data->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                name="tipe_data" id="tipe_data" disabled>
                                                <option value="integer"
                                                    {{ old('tipe_data', optional($data->variabel)->tipe_data) == 'integer' ||
                                                    empty(optional($data->variabel)->tipe_data)
                                                        ? 'selected'
                                                        : '' }}
                                                    disabled>Integer</option>
                                                <option value="float"
                                                    {{ old('tipe_data', optional($data->variabel)->tipe_data) == 'float' ? 'selected' : '' }}>
                                                    Float</option>
                                                <option value="char"
                                                    {{ old('tipe_data', optional($data->variabel)->tipe_data) == 'char' ? 'selected' : '' }}>
                                                    Char</option>
                                                <option value="string"
                                                    {{ old('tipe_data', optional($data->variabel)->tipe_data) == 'string' ? 'selected' : '' }}>
                                                    String</option>
                                                <option value="array"
                                                    {{ old('tipe_data', optional($data->variabel)->tipe_data) == 'array' ? 'selected' : '' }}>
                                                    Array</option>
                                            </select>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="ukuran" class="col-sm-2 col-form-label">Ukuran</label>
                                        <div class="col-sm-10">
                                            <input id="ukuran" name="ukuran" type="text"
                                                class="form-control {{ isset($ukuran) ? ($ukuran->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Ukuran"
                                                value="{{ old('ukuran', optional($data->variabel)->ukuran ?? optional($data->standar)->ukuran) }}"
                                                readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="satuan" class="col-sm-2 col-form-label">Satuan</label>
                                        <div class="col-sm-10">
                                            <input id="satuan" name="satuan" type="text"
                                                class="form-control {{ isset($satuan) ? ($satuan->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                placeholder="Satuan"
                                                value="{{ old('satuan', optional($data->variabel)->satuan ?? optional($data->standar)->satuan) }}"
                                                readonly>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="klasifikasi_isian" class="col-sm-2 col-form-label">Klasifikasi
                                            Isian</label>
                                        <div class="col-sm-10">
                                            <textarea name="klasifikasi_isian"
                                                class="form-control {{ isset($klasifikasi_isian) ? ($klasifikasi_isian->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                style="height: 100px" spellcheck="false" placeholder="Klasifikasi Isian" readonly>{{ old('klasifikasi_isian', optional($data->variabel)->klasifikasi_isian ?? optional($data->standar)->klasifikasi) }}</textarea>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="aturan_validasi" class="col-sm-2 col-form-label">Aturan
                                            Validasi</label>
                                        <div class="col-sm-10">
                                            <textarea name="aturan_validasi"
                                                class="form-control {{ isset($aturan_validasi) ? ($aturan_validasi->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                style="height: 100px" spellcheck="false" placeholder="Aturan Validasi" readonly>{{ old('aturan_validasi', optional($data->variabel)->aturan_validasi) }}</textarea>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="kalimat_pertanyaan" class="col-sm-2 col-form-label">Kalimat
                                            Pertanyaan</label>
                                        <div class="col-sm-10">
                                            <textarea name="kalimat_pertanyaan"
                                                class="form-control {{ isset($kalimat_pertanyaan) ? ($kalimat_pertanyaan->accepted ? 'is-valid' : 'is-invalid') : '' }}"
                                                style="height: 100px" spellcheck="false" placeholder="Kalimat Pertanyaan" readonly>{{ old('kalimat_pertanyaan', optional($data->variabel)->kalimat_pertanyaan) }}</textarea>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="umum1" class="col-sm-2 col-form-label">Apakah kolom ini dapat
                                            diakses
                                            umum</label>
                                        <div class="col-sm-10">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="umum"
                                                    id="umum1" value="1"
                                                    {{ old('umum', optional($data->variabel)->umum) == 1 || empty(old('umum', optional($data->variabel)->umum))
                                                        ? 'checked'
                                                        : '' }}
                                                    disabled>
                                                <label class="form-check-label" for="umum1">
                                                    Ya
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="umum"
                                                    id="umum2" value="0"
                                                    {{ old('umum', optional($data->variabel)->umum) == 0 ? 'checked' : '' }}
                                                    disabled>
                                                <label class="form-check-label" for="umum2">
                                                    Tidak
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="tab-pane" id="historytab">
                                @foreach ($histories as $dt)
                                    <nav style="--bs-breadcrumb-divider: '>';">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a
                                                    href="#">{{ \Carbon\Carbon::parse($dt->created_at)->format('d/m/Y H:i') }}</a>
                                            </li>
                                            <li class="breadcrumb-item"><a href=""><i
                                                        class="bi bi-clock-history"></i> {{ $dt->name }}</a></li>
                                            <li class="breadcrumb-item active">{{ $dt->description }} :
                                                "{{ $dt->nama_data }}"
                                            </li>
                                        </ol>
                                    </nav>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>

            </div>


        </div>
    </section>
    @foreach ($existingData as $item)
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const chartTypeSelect = document.getElementById('chartTypeSelect');
                const chartElement = document.querySelector("#chart");

                const names = {!! $kategori !!};
                const data = {!! $axis_y !!};
                const name_y = "{!! $item->axis_y_header !!}";
                const categories = {!! $axis_x !!};
                const seriesData{{ $item->id }} = @json($seriesData[$item->id] ?? []);
                const seriesDataLine{{ $item->id }} = @json($seriesDataLine[$item->id] ?? []);

                let myChart = null;

                function createChart(type) {
                    // Destroy the old chart if it exists
                    if (myChart) {
                        myChart.destroy();
                    }

                    let chartOptions = {};

                    if (type === 'bar') {
                        if (categories.length === 0) {
                            // console.log('dududu');
                            chartOptions = {
                                series: [{
                                    data: data
                                }],
                                chart: {
                                    height: 350,
                                    type: 'bar',
                                    events: {
                                        click: function(chart, w, e) {
                                            // console.log(chart, w, e)
                                        }
                                    }
                                },
                                plotOptions: {
                                    bar: {
                                        columnWidth: '45%',
                                        distributed: true,
                                    }
                                },
                                dataLabels: {
                                    enabled: false
                                },
                                legend: {
                                    show: false
                                },
                                xaxis: {
                                    categories: names,
                                    labels: {
                                        style: {
                                            fontSize: '12px'
                                        }
                                    }
                                }
                            };
                        } else {
                            // console.log('lalala');

                            chartOptions = {
                                series: seriesData{{ $item->id }},
                                chart: {
                                    type: 'bar',
                                    height: 350
                                },
                                plotOptions: {
                                    bar: {
                                        horizontal: false,
                                        columnWidth: '55%',
                                        endingShape: 'rounded'
                                    }
                                },
                                dataLabels: {
                                    enabled: false
                                },
                                stroke: {
                                    show: true,
                                    width: 2,
                                    colors: ['transparent']
                                },
                                xaxis: {
                                    categories: categories,
                                },
                                yaxis: {
                                    title: {
                                        text: name_y
                                    }
                                },
                                fill: {
                                    opacity: 1
                                },
                                tooltip: {
                                    y: {
                                        formatter: function(val) {
                                            return "Y (Nilai) " + val
                                        }
                                    }
                                }
                            };
                        }
                    } else if (type === 'line') {
                        chartOptions = {
                            series: seriesDataLine{{ $item->id }},
                            chart: {
                                height: 350,
                                type: 'line',
                                zoom: {
                                    enabled: false
                                }
                            },
                            dataLabels: {
                                enabled: false
                            },
                            stroke: {
                                curve: 'smooth'
                            },
                            title: {
                                text: 'Line Chart',
                                align: 'left'
                            },
                            grid: {
                                row: {
                                    colors: ['#f3f3f3', 'transparent'], // alternating rows
                                    opacity: 0.5
                                }
                            },
                            xaxis: {
                                categories: names,
                            },
                            yaxis: {
                                title: {
                                    text: name_y
                                }
                            }
                        };
                    }

                    // Create a new chart instance
                    myChart = new ApexCharts(chartElement, chartOptions);
                    myChart.render();
                }

                // Initial chart creation
                createChart(chartTypeSelect.value);

                // Event listener for chart type change
                chartTypeSelect.addEventListener('change', function() {
                    createChart(this.value); // Create and render a new chart based on the selected type
                });
            });
        </script>
    @endforeach
@endsection

@section('js')
    <script>
        @if ($data->jenis_data === 'indikator')
            $(function() {
                $('section.no-komposit-section').hide();
                $('section.komposit-section').hide();
                $('input[name="komposit"]').change(function() {
                    if ($('input[name="komposit"]:checked').val() == 1) {
                        $('section.komposit-section').show();
                        $('section.no-komposit-section').hide();
                    } else {
                        $('section.komposit-section').hide();
                        $('section.no-komposit-section').show();
                    }
                }).trigger('change');
            })
        @endif
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Check if 'tab' parameter is present in the URL
            const activeTab = '{{ session('active_tab') }}';
            console.log(activeTab);
            if (activeTab === 'grafik') {
                // Activate the 'grafik' tab
                document.querySelector('#grafik-tab').click();
            }
        });
    </script>



    @push('js')
    @endpush
