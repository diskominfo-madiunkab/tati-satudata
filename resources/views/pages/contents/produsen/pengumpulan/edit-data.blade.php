@extends('pages.main.layout')

@section('content')
    @include('sweetalert::alert')
    <div class="pagetitle">
        <h1>Detail Data: {{ $data->nama_data }}</h1>
        {{-- <h2>{{$data->status_id}}</h2> --}}
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item">Daftar Data</li>
                <li class="breadcrumb-item active">{{ $data->nama_data }}</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    {{-- @php
dd($data);
@endphp --}}
    {{-- @if ($data->status_id == 1) --}}
    <section class="section">

        <!-- Default Tabs -->
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button"
                    role="tab" aria-controls="home" aria-selected="true">Tabel</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button"
                    role="tab" aria-controls="profile" aria-selected="false">Grafik</button>
            </li>
        </ul>
        <div class="tab-content pt-2" id="myTabContent">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                <div class="col-lg-12">
                    <!-- Direct Portal Interactive Data Grid (Halaman 30 & 31) -->
                    @php
                        $canEditGrid = auth()->user()->hasAnyRole('produsen') && in_array($data->status_id, [1, 4, 7, 10, 12, 13]);
                        $backUrl = $data->status_id == 7
                            ? (auth()->user()->hasAnyRole('produsen') ? '/data_produsen/verifikasi/revisi' : '/data_walidata/verifikasi/revisi')
                            : (auth()->user()->hasAnyRole('produsen') ? '/data_produsen/pengumpulan' : '/data_walidata/pengumpulan');

                        $rowVerifications = [];
                        $legacyBerkasVerifikasi = collect();
                        if ($data->relationLoaded('verifikasi')) {
                            foreach ($data->verifikasi->where('category', 'berkas') as $v) {
                                if (str_starts_with((string) $v->field, 'row_')) {
                                    $rowVerifications[$v->field] = [
                                        'accepted' => (int) $v->accepted,
                                        'comment' => (string) ($v->comment ?? ''),
                                    ];
                                } else {
                                    $legacyBerkasVerifikasi->push($v);
                                }
                            }
                        }
                        $revisiRowCount = collect($rowVerifications)->where('accepted', 0)->count();
                        $approvedRowCount = collect($rowVerifications)->where('accepted', 1)->count();
                    @endphp
                    <style>
                        .portal-grid-card {
                            border: 1px solid #e2e8f0;
                            border-radius: 0.75rem;
                            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
                            overflow: hidden;
                        }
                        .portal-grid-toolbar {
                            background: #f8fafc;
                            border: 1px solid #e2e8f0;
                            border-radius: 0.6rem;
                            padding: 0.85rem 1rem;
                        }
                        #portalDataGrid thead th {
                            background-color: #eff6ff;
                            border-bottom: 2px solid #bfdbfe;
                            vertical-align: middle;
                            padding: 0.55rem 0.6rem;
                        }
                        #portalDataGrid tbody td {
                            padding: 0.45rem 0.55rem;
                            border-color: #eef2f6;
                            vertical-align: middle;
                        }
                        #portalDataGrid tbody tr:hover {
                            background-color: #f8fafc;
                        }
                        #portalDataGrid .grid-cell-input {
                            border-color: #e2e8f0;
                            border-radius: 0.38rem;
                            font-size: 0.85rem;
                        }
                        #portalDataGrid .grid-cell-input:focus {
                            border-color: #3b82f6;
                            box-shadow: 0 0 0 0.15rem rgba(59, 130, 246, 0.18);
                        }
                        #portalDataGrid .grid-header-input {
                            font-size: 0.82rem;
                            color: #1e293b;
                            padding: 0.2rem 0.35rem;
                        }
                        #portalDataGrid .grid-header-input:focus {
                            background-color: #ffffff !important;
                            border: 1px solid #93c5fd !important;
                            box-shadow: none;
                        }
                    </style>
                    <div class="card portal-grid-card mb-4 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3 pb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width: 38px; height: 38px;">
                                        <i class="bi {{ $canEditGrid ? 'bi-grid-3x3-gap-fill' : 'bi-table' }} fs-5"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-title p-0 mb-0 text-dark fw-bold">
                                            {{ $canEditGrid ? 'Pengisian Data Langsung Melalui Portal' : 'Data Tabular Pengumpulan' }}
                                        </h5>
                                    </div>
                                </div>
                                @if ($canEditGrid)
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="btn btn-primary btn-sm px-3 py-2" id="btnSimpanGridDraft">
                                            <i class="bi bi-save me-1"></i> Simpan Sementara (Draft)
                                        </button>
                                        <button type="button" class="btn btn-success btn-sm px-3 py-2" id="btnAjukanVerifikasi">
                                            <i class="bi bi-send-check me-1"></i> Ajukan Verifikasi Walidata
                                        </button>
                                    </div>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2">
                                        <i class="bi bi-eye me-1"></i> Mode Lihat (Read-Only)
                                    </span>
                                @endif
                            </div>

                            @if ($canEditGrid)
                            <!-- Controls (Hanya untuk Produsen) -->
                            <div class="portal-grid-toolbar mb-3">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-4">
                                        <label for="gridLevelData" class="form-label fw-semibold small text-secondary mb-1">Level Data Wilayah</label>
                                        <select id="gridLevelData" class="form-select form-select-sm">
                                            <option value="Kabupaten" {{ ($data->level_data ?? '') == 'Kabupaten' ? 'selected' : '' }}>Kabupaten (Kode 3519 - Kab. Madiun)</option>
                                            <option value="Kecamatan" {{ ($data->level_data ?? '') == 'Kecamatan' || empty($data->level_data) ? 'selected' : '' }}>Kecamatan (15 Kecamatan + Kode Referensi)</option>
                                            <option value="Nama Perangkat Daerah" {{ ($data->level_data ?? '') == 'Nama Perangkat Daerah' || ($data->level_data ?? '') == 'Desa/Kelurahan' ? 'selected' : '' }}>Nama Perangkat Daerah</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="gridPeriodeData" class="form-label fw-semibold small text-secondary mb-1">Periode / Frekuensi Data</label>
                                        <select id="gridPeriodeData" class="form-select form-select-sm">
                                            <option value="Tahunan" {{ ($data->periode_data ?? '') == 'Tahunan' || empty($data->periode_data) ? 'selected' : '' }}>Tahunan (Per Tahun)</option>
                                            <option value="Bulanan" {{ ($data->periode_data ?? '') == 'Bulanan' ? 'selected' : '' }}>Bulanan (Januari - Desember)</option>
                                            <option value="Triwulan" {{ ($data->periode_data ?? '') == 'Triwulan' ? 'selected' : '' }}>Triwulanan (TW 1 - TW 4)</option>
                                            <option value="Semester" {{ ($data->periode_data ?? '') == 'Semester' ? 'selected' : '' }}>Semesteran (Semester 1 &amp; 2)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-5 d-flex flex-wrap justify-content-md-end gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnApplyStructure">
                                            <i class="bi bi-arrow-repeat me-1"></i> Terapkan Struktur
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnAddColumn">
                                            <i class="bi bi-plus-lg me-1"></i> Tambah Kolom
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnAddRow">
                                            <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if ($revisiRowCount > 0)
                                <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 mb-3 small" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill fs-6 flex-shrink-0"></i>
                                    <div>
                                        <strong>Perlu Revisi:</strong> Terdapat <strong>{{ $revisiRowCount }}</strong> baris yang ditandai <strong>Revisi</strong> oleh Walidata (disorot merah pada tabel di bawah).
                                        @if ($canEditGrid)
                                            Silakan perbaiki nilai pada baris tersebut lalu klik <strong>Ajukan Verifikasi Walidata</strong>.
                                        @endif
                                    </div>
                                </div>
                            @elseif ($approvedRowCount > 0)
                                <div class="alert alert-success d-flex align-items-center gap-2 py-2 px-3 mb-3 small" role="alert">
                                    <i class="bi bi-check-circle-fill fs-6 flex-shrink-0"></i>
                                    <div>
                                        <strong>Status Verifikasi:</strong> <strong>{{ $approvedRowCount }}</strong> baris data telah terverifikasi dan disetujui oleh Walidata.
                                    </div>
                                </div>
                            @endif

                            <div id="prevGridBanner" class="alert alert-info border-0 py-2 px-3 mb-3 small d-none align-items-center gap-2" role="alert">
                                <i class="bi bi-clock-history fs-6 flex-shrink-0"></i>
                                <span id="prevGridBannerMsg"></span>
                            </div>

                            <!-- Grid Table -->
                            <div class="table-responsive border rounded-3 mb-3" style="max-height: 520px; overflow-y: auto;">
                                <table class="table table-bordered table-hover align-middle mb-0" id="portalDataGrid">
                                    <thead class="sticky-top" id="gridThead">
                                    </thead>
                                    <tbody id="gridTbody">
                                    </tbody>
                                </table>
                            </div>

                            @if ($canEditGrid)
                            <div id="gridSaveAlert" class="alert alert-success d-none py-2 mb-3" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i> <span id="gridSaveAlertMsg">Data berhasil disimpan sementara!</span>
                            </div>
                            @endif

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                                <a href="{{ $backUrl }}" class="btn btn-sm btn-outline-secondary px-3">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>
                                @if ($data->is_from_walidata && !empty($data->value_sipd))
                                    <span class="badge bg-light text-dark border px-3 py-2">
                                        Value Tahunan E-Walidata: <strong>{{ $data->value_sipd }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($legacyBerkasVerifikasi->isNotEmpty())
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Catatan Verifikasi Berkas</h5>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 50px;">#</th>
                                                <th>Nama Berkas</th>
                                                <th>Status</th>
                                                <th>Komentar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data->berkas as $berkas)
                                                @php
                                                    $v = $legacyBerkasVerifikasi->firstWhere('field', $berkas['id']);
                                                @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <a href="{{ route('filepreview', ['payload' => Crypt::encryptString($berkas->path)]) }}"
                                                            target="_new">{{ $berkas['name'] ?? '-' }} <i class="bi bi-link"></i></a>
                                                    </td>
                                                    <td>
                                                        @if ($v === null)
                                                            <span class="badge bg-warning text-dark">Belum Diverifikasi</span>
                                                        @elseif ($v->accepted == 0)
                                                            <span class="badge bg-danger text-white">Revisi</span>
                                                        @elseif ($v->accepted == 1)
                                                            <span class="badge bg-success text-white">Disetujui</span>
                                                        @endif
                                                    </td>
                                                    <td class="small text-muted"><em>{{ $v && $v->comment ? $v->comment : '-' }}</em></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="row g-3">
                        <div class="col-lg-9">
                            <div class="card border-0 shadow-sm rounded-3 bg-white">
                                <div class="card-body p-4">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width: 36px; height: 36px;">
                                                <i class="bi bi-bar-chart-line-fill"></i>
                                            </div>
                                            <div>
                                                <h5 class="card-title p-0 mb-0 text-dark fw-bold">Grafik Data {{ $data->nama_data }}</h5>
                                                <small class="text-muted" id="chartSubtitle">Visualisasi otomatis dari data tabular</small>
                                            </div>
                                        </div>
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Jenis Grafik" id="chartTypeGroup">
                                            <button type="button" class="btn btn-primary active" data-chart-type="bar">
                                                <i class="bi bi-bar-chart-fill me-1"></i> Bar
                                            </button>
                                            <button type="button" class="btn btn-outline-primary" data-chart-type="line">
                                                <i class="bi bi-graph-up me-1"></i> Line
                                            </button>
                                            <button type="button" class="btn btn-outline-primary" data-chart-type="area">
                                                <i class="bi bi-activity me-1"></i> Area
                                            </button>
                                        </div>
                                    </div>

                                    <div id="chartContainer" style="min-height: 380px;">
                                        <div id="chart"></div>
                                        <div id="chartEmptyState" class="text-center py-5 text-muted d-none">
                                            <i class="bi bi-bar-chart fs-1 d-block mb-2 text-secondary"></i>
                                            <p class="mb-0 small">Belum ada data numerik yang dapat divisualisasikan. Pastikan kolom nilai sudah terisi angka pada tab Tabel.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                                        <i class="bi bi-sliders text-primary me-1"></i> Pengaturan Grafik
                                    </h6>

                                    <div class="mb-3">
                                        <label for="chartAxisXSelect" class="form-label small fw-semibold text-secondary mb-1">
                                            Sumbu X (Label / Kategori)
                                        </label>
                                        <select id="chartAxisXSelect" class="form-select form-select-sm"></select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="chartGroupBySelect" class="form-label small fw-semibold text-secondary mb-1">
                                            Kelompokkan Seri (Opsional)
                                        </label>
                                        <select id="chartGroupBySelect" class="form-select form-select-sm">
                                            <option value="">-- Tidak Dikelompokkan --</option>
                                        </select>
                                        <div class="form-text" style="font-size: 0.72rem;">Contoh: pisahkan seri per Tahun, Wilayah, atau Jenis Kelamin.</div>
                                    </div>

                                    <div class="mb-2">
                                        <label for="chartAxisYSelect" class="form-label small fw-semibold text-secondary mb-1">
                                            Sumbu Y (Nilai Numerik)
                                        </label>
                                        <select id="chartAxisYSelect" class="form-select form-select-sm"></select>
                                        <div class="form-text" style="font-size: 0.72rem;">Hanya kolom berisi angka yang ditampilkan.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="card border-0 shadow-sm rounded-3 bg-white" id="chartStatsCard" style="display: none;">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-dark mb-2 pb-2 border-bottom" style="font-size: 0.85rem;">
                                        <i class="bi bi-calculator text-success me-1"></i> Ringkasan Nilai
                                    </h6>
                                    <div class="d-flex flex-column gap-2 small">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Total</span>
                                            <strong class="text-dark" id="statTotal">-</strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Rata-rata</span>
                                            <strong class="text-primary" id="statAvg">-</strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Tertinggi</span>
                                            <strong class="text-success" id="statMax">-</strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Terendah</span>
                                            <strong class="text-danger" id="statMin">-</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div><!-- End Default Tabs -->
        @include('pages.contents.produsen.pengumpulan.edit-data_upload')
        @include('pages.contents.produsen.pengumpulan.edit-data_edit')
        @include('pages.contents.produsen.pengumpulan.edit-data_hapus')
        @include('pages.contents.produsen.pengumpulan.edit-data_tambah')
        @include('pages.contents.produsen.pengumpulan.edit-data_hapus_berkas')

    </section>
    {{-- @endif --}}
    {{-- <section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Detail Data</h5>

                    <div class="row mb-3">
                        <label for="inputText" class="col-sm-2 col-form-label">Nama Data</label>
                        <div class="col-sm-10">
                            <input id="nama_data" name="nama_data" type="text" class="form-control"
                                value="{{$data->nama_data}}" readonly>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Jenis Data</label>
                        <div class="col-sm-10">
                            <select id="jenis_data" name="jenis_data" class="form-select" disabled>
                                <option selected value="{{$data->jenis_data}}">{{$data->jenis_data}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" id="opd_id">Produsen Data(PIC)</label>
                        <div class="col-sm-10">
                            <select id="opd_id" name="opd_id" class="form-select" disabled>
                                <option selected value="{{$data->opd_id}}">{{$data->opd->nama_opd}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Sumber Data</label>
                        <div class="col-sm-10">
                            <select id="sumber_data" name="sumber_data" class="form-select" aria-label="Sumber Data"
                                disabled>
                                <option selected value="{{$data->sumber_data}}">{{$data->sumber_data}}</option>
                            </select>
                        </div>
                    </div>

                    <a href="{{url()->previous('d_' . auth()->user()->role->name)}}"
                        class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>

                </div>
            </div>

        </div>


    </div>
</section> --}}



    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const activeTab = '{{ session('active_tab') }}';
            if (activeTab === 'grafik') {
                const tabBtn = document.querySelector('#profile-tab');
                if (tabBtn) tabBtn.click();
            }

            const chartEl = document.querySelector('#chart');
            if (!chartEl) return;

            let myChart = null;
            let currentChartType = 'bar';
            let cachedDataset = { headers: [], rows: [] };

            function parseNum(val) {
                if (val === null || val === undefined) return NaN;
                let s = String(val).trim();
                if (s === '' || s === '-') return NaN;
                // Handle Indonesian thousands/decimal formatting safely
                if (/^\d{1,3}(\.\d{3})+(,\d+)?$/.test(s)) {
                    s = s.replace(/\./g, '').replace(',', '.');
                } else if (/^\d+(,\d+)$/.test(s)) {
                    s = s.replace(',', '.');
                }
                const n = Number(s);
                return Number.isFinite(n) ? n : NaN;
            }

            function readLiveTableData() {
                const headers = [];
                const rows = [];

                const headerInputs = document.querySelectorAll('#gridThead tr th input.grid-header-input');
                if (headerInputs.length > 0) {
                    headerInputs.forEach(inp => headers.push(inp.value.trim() || 'Kolom'));
                    document.querySelectorAll('#gridTbody tr').forEach(tr => {
                        const r = [];
                        tr.querySelectorAll('input.grid-cell-input').forEach(inp => r.push(inp.value.trim()));
                        if (r.length > 0) rows.push(r);
                    });
                } else {
                    const ths = document.querySelectorAll('#gridThead tr th:not(.grid-status-col):not(.grid-aksi-col)');
                    ths.forEach(th => headers.push(th.textContent.trim()));
                    document.querySelectorAll('#gridTbody tr').forEach(tr => {
                        const r = [];
                        tr.querySelectorAll('td:not(.grid-status-col):not(.grid-aksi-col)').forEach(td => r.push(td.textContent.trim()));
                        if (r.length === headers.length) rows.push(r);
                    });
                }

                return { headers, rows };
            }

            function isNumericColumn(rows, colIdx, headerName) {
                const hLower = String(headerName || '').toLowerCase();
                if (hLower.includes('kode') || hLower === 'tahun' || hLower === 'bulan' || hLower === 'triwulan' || hLower === 'semester' || hLower.includes('wilayah') || hLower.includes('perangkat') || hLower.includes('nama')) {
                    return false;
                }
                let numericCount = 0;
                let nonEmptyCount = 0;
                rows.forEach(r => {
                    const v = r[colIdx];
                    if (v !== undefined && String(v).trim() !== '' && String(v).trim() !== '-') {
                        nonEmptyCount++;
                        if (!isNaN(parseNum(v))) numericCount++;
                    }
                });
                return nonEmptyCount > 0 && (numericCount / nonEmptyCount) >= 0.6;
            }

            function countUniqueValues(rows, colIdx) {
                const set = new Set();
                rows.forEach(r => {
                    const v = String(r[colIdx] ?? '').trim();
                    if (v !== '' && v !== '-') set.add(v);
                });
                return set.size;
            }

            function populateAxisSelectors(dataset) {
                const xSel = document.getElementById('chartAxisXSelect');
                const gSel = document.getElementById('chartGroupBySelect');
                const ySel = document.getElementById('chartAxisYSelect');
                if (!xSel || !ySel || !gSel) return;

                const prevX = xSel.value;
                const prevG = gSel.value;
                const prevY = ySel.value;

                xSel.innerHTML = '';
                gSel.innerHTML = '<option value="">-- Tidak Dikelompokkan --</option>';
                ySel.innerHTML = '';

                const numericCols = [];
                const candidateX = [];

                dataset.headers.forEach((h, idx) => {
                    const optX = document.createElement('option');
                    optX.value = String(idx);
                    optX.textContent = h;
                    xSel.appendChild(optX);

                    const hLower = h.toLowerCase();
                    const isNum = isNumericColumn(dataset.rows, idx, h);
                    if (isNum) {
                        numericCols.push({ idx, name: h });
                    } else {
                        const optG = document.createElement('option');
                        optG.value = String(idx);
                        optG.textContent = h;
                        gSel.appendChild(optG);

                        const uniq = countUniqueValues(dataset.rows, idx);
                        let priority = 0;
                        if (hLower === 'bulan' || hLower === 'triwulan' || hLower === 'semester') priority = uniq > 1 ? 5 : 1;
                        else if (hLower === 'tahun') priority = uniq > 1 ? 4 : 1;
                        else if (hLower.includes('wilayah') || hLower.includes('kategori') || hLower.includes('perangkat')) priority = uniq > 1 ? 3 : 1;
                        else if (!hLower.includes('kode')) priority = uniq > 1 ? 2 : 0;
                        candidateX.push({ idx, priority, uniq });
                    }
                });

                candidateX.sort((a, b) => (b.priority - a.priority) || (b.uniq - a.uniq));
                const defaultX = candidateX.length > 0 ? candidateX[0].idx : 0;

                if (numericCols.length === 0) {
                    dataset.headers.forEach((h, idx) => {
                        if (idx === defaultX) return;
                        const hasNum = dataset.rows.some(r => !isNaN(parseNum(r[idx])));
                        if (hasNum) numericCols.push({ idx, name: h });
                    });
                }

                if (numericCols.length > 1) {
                    const optAll = document.createElement('option');
                    optAll.value = 'all';
                    optAll.textContent = 'Semua Kolom Nilai (' + numericCols.length + ')';
                    ySel.appendChild(optAll);
                }

                numericCols.forEach(col => {
                    const optY = document.createElement('option');
                    optY.value = String(col.idx);
                    optY.textContent = col.name;
                    ySel.appendChild(optY);
                });

                xSel.value = (prevX !== '' && xSel.querySelector('option[value="' + prevX + '"]')) ? prevX : String(defaultX);
                gSel.value = (prevG !== '' && gSel.querySelector('option[value="' + prevG + '"]')) ? prevG : '';
                if (prevY !== '' && ySel.querySelector('option[value="' + prevY + '"]')) {
                    ySel.value = prevY;
                } else if (numericCols.length > 1) {
                    ySel.value = 'all';
                } else if (numericCols.length === 1) {
                    ySel.value = String(numericCols[0].idx);
                }
            }

            function renderPortalChart() {
                cachedDataset = readLiveTableData();
                const emptyEl = document.getElementById('chartEmptyState');
                const statsCard = document.getElementById('chartStatsCard');
                const xSel = document.getElementById('chartAxisXSelect');
                const gSel = document.getElementById('chartGroupBySelect');
                const ySel = document.getElementById('chartAxisYSelect');

                if (!cachedDataset.headers.length || !cachedDataset.rows.length) {
                    if (myChart) { myChart.destroy(); myChart = null; }
                    emptyEl.classList.remove('d-none');
                    statsCard.style.display = 'none';
                    return;
                }

                if (!xSel.options.length || !ySel.options.length) {
                    populateAxisSelectors(cachedDataset);
                }

                const xIdx = parseInt(xSel.value, 10) || 0;
                const gVal = gSel ? gSel.value : '';
                const yVal = ySel.value;

                if (!yVal) {
                    if (myChart) { myChart.destroy(); myChart = null; }
                    emptyEl.classList.remove('d-none');
                    statsCard.style.display = 'none';
                    return;
                }

                let categories = [];
                const series = [];
                const allValues = [];

                if (gVal !== '' && parseInt(gVal, 10) !== xIdx) {
                    // Grouped / Pivoted mode: Sumbu X = unique X labels, Series = unique Group values
                    const gIdx = parseInt(gVal, 10);
                    const yIdx = yVal === 'all'
                        ? parseInt((Array.from(ySel.options).find(o => o.value !== 'all') || { value: '0' }).value, 10)
                        : parseInt(yVal, 10);

                    const xOrder = [];
                    const xSet = new Set();
                    const gOrder = [];
                    const gSet = new Set();
                    const matrix = {};

                    cachedDataset.rows.forEach(r => {
                        const xv = String(r[xIdx] || '-').trim() || '-';
                        const gv = String(r[gIdx] || '-').trim() || '-';
                        const n = parseNum(r[yIdx]);
                        if (!xSet.has(xv)) { xSet.add(xv); xOrder.push(xv); }
                        if (!gSet.has(gv)) { gSet.add(gv); gOrder.push(gv); }
                        if (!matrix[gv]) matrix[gv] = {};
                        if (!isNaN(n)) {
                            matrix[gv][xv] = (matrix[gv][xv] || 0) + n;
                            allValues.push(n);
                        }
                    });

                    categories = xOrder;
                    gOrder.forEach(gv => {
                        series.push({
                            name: gv,
                            data: xOrder.map(xv => matrix[gv][xv] ?? 0)
                        });
                    });
                } else {
                    categories = cachedDataset.rows.map(r => r[xIdx] || '-');
                    if (yVal === 'all') {
                        Array.from(ySel.options).forEach(opt => {
                            if (opt.value === 'all') return;
                            const cIdx = parseInt(opt.value, 10);
                            const vals = cachedDataset.rows.map(r => {
                                const n = parseNum(r[cIdx]);
                                if (!isNaN(n)) allValues.push(n);
                                return isNaN(n) ? 0 : n;
                            });
                            series.push({ name: opt.textContent, data: vals });
                        });
                    } else {
                        const cIdx = parseInt(yVal, 10);
                        const colName = cachedDataset.headers[cIdx] || 'Nilai';
                        const vals = cachedDataset.rows.map(r => {
                            const n = parseNum(r[cIdx]);
                            if (!isNaN(n)) allValues.push(n);
                            return isNaN(n) ? 0 : n;
                        });
                        series.push({ name: colName, data: vals });
                    }
                }

                if (allValues.length === 0) {
                    if (myChart) { myChart.destroy(); myChart = null; }
                    emptyEl.classList.remove('d-none');
                    statsCard.style.display = 'none';
                    return;
                }

                emptyEl.classList.add('d-none');

                // Update summary stats
                const sum = allValues.reduce((a, b) => a + b, 0);
                const avg = sum / allValues.length;
                const max = Math.max(...allValues);
                const min = Math.min(...allValues);
                const fmt = n => Number(n).toLocaleString('id-ID', { maximumFractionDigits: 2 });
                document.getElementById('statTotal').textContent = fmt(sum);
                document.getElementById('statAvg').textContent = fmt(avg);
                document.getElementById('statMax').textContent = fmt(max);
                document.getElementById('statMin').textContent = fmt(min);
                statsCard.style.display = 'block';

                const subtitleEl = document.getElementById('chartSubtitle');
                if (subtitleEl) {
                    subtitleEl.textContent = 'Sumbu X: ' + (cachedDataset.headers[xIdx] || '-') + ' • ' + series.length + ' seri data';
                }

                if (myChart) {
                    myChart.destroy();
                }

                const options = {
                    series: series,
                    chart: {
                        type: currentChartType,
                        height: 380,
                        fontFamily: 'inherit',
                        toolbar: {
                            show: true,
                            tools: { download: true, selection: false, zoom: false, zoomin: false, zoomout: false, pan: false, reset: false }
                        }
                    },
                    colors: ['#2563eb', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444', '#06b6d4'],
                    plotOptions: {
                        bar: {
                            borderRadius: 6,
                            columnWidth: series.length > 1 ? '65%' : '45%',
                        }
                    },
                    stroke: {
                        curve: 'smooth',
                        width: currentChartType === 'bar' ? 0 : 3
                    },
                    fill: {
                        type: currentChartType === 'area' ? 'gradient' : 'solid',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.4,
                            opacityTo: 0.05,
                            stops: [0, 95, 100]
                        }
                    },
                    dataLabels: {
                        enabled: series.length === 1 && categories.length <= 15,
                        formatter: val => fmt(val),
                        style: { fontSize: '11px' }
                    },
                    markers: {
                        size: currentChartType === 'bar' ? 0 : 4,
                        hover: { size: 6 }
                    },
                    grid: {
                        borderColor: '#eef2f6',
                        strokeDashArray: 4
                    },
                    xaxis: {
                        categories: categories,
                        labels: {
                            rotate: categories.length > 8 ? -30 : 0,
                            style: { fontSize: '12px', colors: '#475569' }
                        }
                    },
                    yaxis: {
                        labels: {
                            formatter: val => fmt(val),
                            style: { fontSize: '12px', colors: '#64748b' }
                        }
                    },
                    legend: {
                        show: series.length > 1,
                        position: 'top',
                        horizontalAlign: 'left'
                    },
                    tooltip: {
                        y: {
                            formatter: val => fmt(val)
                        }
                    }
                };

                myChart = new ApexCharts(chartEl, options);
                myChart.render();
            }

            // Segmented Chart Type Switcher
            document.querySelectorAll('#chartTypeGroup button').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('#chartTypeGroup button').forEach(b => {
                        b.classList.remove('btn-primary', 'active');
                        b.classList.add('btn-outline-primary');
                    });
                    this.classList.remove('btn-outline-primary');
                    this.classList.add('btn-primary', 'active');
                    currentChartType = this.getAttribute('data-chart-type') || 'bar';
                    renderPortalChart();
                });
            });

            document.getElementById('chartAxisXSelect')?.addEventListener('change', renderPortalChart);
            document.getElementById('chartGroupBySelect')?.addEventListener('change', renderPortalChart);
            document.getElementById('chartAxisYSelect')?.addEventListener('change', renderPortalChart);

            // Re-build selectors & render cleanly whenever the Grafik tab becomes visible
            const profileTabBtn = document.getElementById('profile-tab');
            if (profileTabBtn) {
                profileTabBtn.addEventListener('shown.bs.tab', function() {
                    const ds = readLiveTableData();
                    populateAxisSelectors(ds);
                    renderPortalChart();
                });
            }
        });
    </script>
@endsection

{{-- @push('js')
<script>
    $(document).ready(function() {
    // Mendeteksi submit form
    $('form[id^="grafikForm"]').submit(function(e) {
    e.preventDefault();

    var form = $(this); // Mengambil form yang sedang di-submit
    var btnSubmit = form.find('.btn-submit'); // Mengambil tombol Submit terkait

    // Mengirim form menggunakan AJAX
    $.ajax({
    type: 'POST',
    url: form.attr('action'),
    data: form.serialize(),
    success: function(response) {
    // Mengaktifkan Tab Grafik
    $('#profile-tab').tab('show');
    }
    });
    });
    });
</script>
@endpush --}}

@push('js')
@endpush

@push('js')
    <script>
        $(document).ready(function() {
            // Update cell data
            $('.btn-update').click(function() {
                let tableId = $(this).data('table');
                let rowIndex = $(this).data('row');
                let row = $('tr:eq(' + (rowIndex + 1) + ')');
                let cells = row.find('.editable-cell');

                cells.each(function() {
                    let headerId = $(this).data('header');
                    let cellId = $(this).data('cell');
                    let cellData = $(this).text().trim();

                    // Perform an AJAX request to update the cell data
                    $.ajax({
                        url: '/data/update-cell',
                        type: 'POST',
                        data: {
                            table_id: tableId,
                            row_index: rowIndex,
                            header_id: headerId,
                            cell_id: cellId,
                            cell_data: cellData
                        },
                        success: function(response) {
                            console.log('Cell data updated successfully');
                        },
                        error: function(error) {
                            console.log('An error occurred while updating cell data');
                        }
                    });
                });
            });

            // Delete row
            $('.btn-delete').click(function() {
                let tableId = $(this).data('table');
                let rowIndex = $(this).data('row');
                let row = $('tr:eq(' + (rowIndex + 1) + ')');

                // Perform an AJAX request to delete the row
                $.ajax({
                    url: '/data/delete-row',
                    type: 'POST',
                    data: {
                        table_id: tableId,
                        row_index: rowIndex
                    },
                    success: function(response) {
                        console.log('Row deleted successfully');
                        row.remove();
                    },
                    error: function(error) {
                        console.log('An error occurred while deleting the row');
                    }
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var activeTab = '{{ session('active_tab') }}';
            if (activeTab === 'profile') {
                // Tambahkan kode untuk mengatur tab grafik sebagai aktif di sini
            }
        });
    </script>

    <script>
    $(function() {
        const districtsList = @json($districts ?? []);
        const defaultMadiunDistricts = (districtsList && districtsList.length > 0) ? districtsList : [
            {code: '351901', name: 'Kebonsari'},
            {code: '351902', name: 'Geger'},
            {code: '351903', name: 'Dagangan'},
            {code: '351904', name: 'Kare'},
            {code: '351905', name: 'Gemarang'},
            {code: '351906', name: 'Wungu'},
            {code: '351907', name: 'Madiun'},
            {code: '351908', name: 'Jiwan'},
            {code: '351909', name: 'Balerejo'},
            {code: '351910', name: 'Sawahan'},
            {code: '351911', name: 'Mejayan'},
            {code: '351912', name: 'Saradan'},
            {code: '351913', name: 'Pilangkenceng'},
            {code: '351914', name: 'Wonoasri'}
        ];

        let existingGridData = null;
        @if(!empty($data->data_grid_json))
            try {
                existingGridData = JSON.parse(@json($data->data_grid_json));
            } catch(e){}
        @elseif(!empty($tables) && count($tables) > 0)
            @php
                $firstTable = $tables[0];
                $tHeaders = $firstTable['headers']->sortBy('urutan_menyamping')->pluck('header')->toArray();
                $tRows = [];
                foreach ($firstTable['rows']->values() as $r) {
                    $rowVals = [];
                    foreach ($firstTable['headers']->sortBy('urutan_menyamping')->values() as $h) {
                        $cell = $r->firstWhere('id_header', $h->id);
                        $rowVals[] = $cell ? $cell->isi : '';
                    }
                    $tRows[] = $rowVals;
                }
            @endphp
            existingGridData = {
                headers: @json($tHeaders),
                rows: @json($tRows)
            };
        @endif

        const rowVerifications = @json($rowVerifications);
        const hasRowVerifications = Object.keys(rowVerifications || {}).length > 0;

        function renderGridFromData(headers, rows, lockedRowCount = 0) {
            const canEditGrid = {{ (auth()->user()->hasAnyRole('produsen') && in_array($data->status_id, [1, 4, 7, 10, 12, 13])) ? 'true' : 'false' }};
            const currentDatasetYear = {{ intval($data->tahun ?? date('Y')) }};

            function escapeGridText(str) {
                return String(str == null ? '' : str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            let tahunColIdx = -1;
            headers.forEach((h, idx) => {
                if (String(h || '').trim().toLowerCase() === 'tahun') {
                    tahunColIdx = idx;
                }
            });

            let theadHtml = '<tr>';
            headers.forEach((h, idx) => {
                if (canEditGrid) {
                    let delColBtn = idx >= 2
                        ? '<button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 flex-shrink-0 btn-del-col" title="Hapus Kolom"><i class="bi bi-x"></i></button>'
                        : '';
                    theadHtml += '<th><div class="d-flex align-items-center gap-1"><input type="text" class="form-control form-control-sm fw-bold border-0 bg-transparent text-dark grid-header-input" value="' + escapeGridText(h) + '">' + delColBtn + '</div></th>';
                } else {
                    theadHtml += '<th class="fw-semibold small py-2 px-3">' + escapeGridText(h) + '</th>';
                }
            });
            if (hasRowVerifications) {
                theadHtml += '<th style="min-width: 155px;" class="text-center small fw-semibold grid-status-col">Status Verifikasi</th>';
            }
            if (canEditGrid) {
                theadHtml += '<th style="width: 50px;" class="text-center grid-aksi-col">Aksi</th>';
            }
            theadHtml += '</tr>';
            $('#gridThead').html(theadHtml);

            let tbodyHtml = '';
            rows.forEach((r, rIdx) => {
                let rowYearVal = tahunColIdx >= 0 ? parseInt(String(r[tahunColIdx] || '').trim(), 10) : NaN;
                let isHistoricalYear = !isNaN(rowYearVal) && rowYearVal >= 1900 && rowYearVal < currentDatasetYear;
                let isLockedRow = canEditGrid && (rIdx < lockedRowCount || isHistoricalYear);
                let rv = hasRowVerifications ? (rowVerifications['row_' + rIdx] || null) : null;
                let isRevisiRow = rv !== null && rv.accepted === 0;

                let rowClass = '';
                if (isRevisiRow) {
                    rowClass = 'table-danger';
                } else if (isLockedRow) {
                    rowClass = 'table-light';
                }

                tbodyHtml += '<tr' + (rowClass ? ' class="' + rowClass + '"' : '') + (isLockedRow ? ' data-locked="1"' : '') + '>';
                for (let cIdx = 0; cIdx < headers.length; cIdx++) {
                    let c = (Array.isArray(r) && cIdx < r.length) ? r[cIdx] : '';
                    let isCodeCol = (cIdx === 0);
                    if (canEditGrid) {
                        if (isLockedRow) {
                            tbodyHtml += '<td><input type="text" readonly class="form-control form-control-sm grid-cell-input bg-light text-muted ' + (isCodeCol ? 'font-monospace' : '') + '" value="' + escapeGridText(c || '') + '"></td>';
                        } else {
                            tbodyHtml += '<td><input type="text" class="form-control form-control-sm grid-cell-input ' + (isCodeCol ? 'bg-light font-monospace' : '') + '" value="' + escapeGridText(c || '') + '"></td>';
                        }
                    } else {
                        let val = (c !== null && c !== undefined && String(c).trim() !== '') ? escapeGridText(c) : '<span class="text-muted">-</span>';
                        tbodyHtml += '<td class="small py-2 px-3 ' + (isCodeCol ? 'bg-light font-monospace text-muted' : '') + '">' + val + '</td>';
                    }
                }
                if (hasRowVerifications) {
                    let statusCellHtml = '';
                    if (rv !== null && rv.accepted === 1) {
                        statusCellHtml = '<span class="badge bg-success text-white"><i class="bi bi-check-circle-fill me-1"></i>Terverifikasi</span>';
                    } else if (rv !== null && rv.accepted === 0) {
                        statusCellHtml = '<span class="badge bg-danger text-white"><i class="bi bi-exclamation-triangle-fill me-1"></i>Revisi</span>';
                        if (rv.comment) {
                            statusCellHtml += '<div class="small text-danger mt-1 text-start" style="font-size: 0.75rem; line-height: 1.25;">' + escapeGridText(rv.comment) + '</div>';
                        }
                    } else if (isHistoricalYear) {
                        statusCellHtml = '<span class="badge bg-secondary text-white">Historis</span>';
                    } else {
                        statusCellHtml = '<span class="badge bg-warning text-dark">Belum Dicek</span>';
                    }
                    tbodyHtml += '<td class="text-center grid-status-col">' + statusCellHtml + '</td>';
                }
                if (canEditGrid) {
                    if (isLockedRow) {
                        tbodyHtml += '<td class="text-center grid-aksi-col"><span class="text-muted" title="Data historis tahun sebelumnya (terkunci)"><i class="bi bi-lock-fill"></i></span></td>';
                    } else {
                        tbodyHtml += '<td class="text-center grid-aksi-col"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row" title="Hapus Baris"><i class="bi bi-x"></i></button></td>';
                    }
                }
                tbodyHtml += '</tr>';
            });
            $('#gridTbody').html(tbodyHtml);
        }

        function buildDefaultStructure() {
            let level = $('#gridLevelData').val();
            let periode = $('#gridPeriodeData').val();
            let loggedInOpdName = @json(auth()->user()->opd->nama_opd ?? ($data->opd->nama_opd ?? auth()->user()->name));
            let entityHeader = level === 'Nama Perangkat Daerah' ? 'Nama Perangkat Daerah' : 'Wilayah / Kategori';
            let currentYear = {{ $data->tahun ?? date('Y') }};

            let headers = ['Kode Referensi', entityHeader, 'Tahun'];
            if (periode === 'Bulanan') {
                headers.push('Bulan');
            } else if (periode === 'Triwulan') {
                headers.push('Triwulan');
            } else if (periode === 'Semester') {
                headers.push('Semester');
            }
            headers.push('Nilai');

            let entities = [];
            if (level === 'Kabupaten') {
                entities.push({ code: '3519', name: 'Kabupaten Madiun' });
            } else if (level === 'Kecamatan') {
                entities = defaultMadiunDistricts;
            } else {
                entities.push({ code: '-', name: loggedInOpdName });
            }

            let rows = [];
            if (periode === 'Bulanan') {
                const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                if (level === 'Kecamatan') {
                    entities.forEach(e => rows.push([e.code, e.name, String(currentYear), 'Januari', '']));
                } else {
                    entities.forEach(e => {
                        months.forEach(m => rows.push([e.code, e.name, String(currentYear), m, '']));
                    });
                }
            } else if (periode === 'Triwulan') {
                const quarters = ['Triwulan I', 'Triwulan II', 'Triwulan III', 'Triwulan IV'];
                if (level === 'Kecamatan') {
                    entities.forEach(e => rows.push([e.code, e.name, String(currentYear), 'Triwulan I', '']));
                } else {
                    entities.forEach(e => {
                        quarters.forEach(q => rows.push([e.code, e.name, String(currentYear), q, '']));
                    });
                }
            } else if (periode === 'Semester') {
                const semesters = ['Semester I', 'Semester II'];
                if (level === 'Kecamatan') {
                    entities.forEach(e => rows.push([e.code, e.name, String(currentYear), 'Semester I', '']));
                } else {
                    entities.forEach(e => {
                        semesters.forEach(s => rows.push([e.code, e.name, String(currentYear), s, '']));
                    });
                }
            } else {
                // Tahunan: hanya buat baris untuk tahun target dataset (data historis hanya dari prevGridData)
                entities.forEach(e => {
                    rows.push([e.code, e.name, String(currentYear), '']);
                });
            }

            renderGridFromData(headers, rows);
        }

        const isGridEditable = {{ (auth()->user()->hasAnyRole('produsen') && in_array($data->status_id, [1, 4, 7, 10, 12, 13])) ? 'true' : 'false' }};
        const prevGridData = @json($prevGrid ?? null);
        const datasetTargetYear = {{ intval($data->tahun ?? date('Y')) }};

        function buildMergedFromPrevGrid(prev) {
            const headers = prev.headers.slice();
            // Filter out corrupted/truncated rows (e.g. only 1 cell left) and normalize each row to headers.length
            const prevRows = prev.rows
                .filter(r => Array.isArray(r) && r.length >= Math.min(2, headers.length))
                .map(r => headers.map((_, idx) => (idx < r.length && r[idx] !== null && r[idx] !== undefined) ? r[idx] : ''));
            let tahunIdx = -1;
            headers.forEach((h, idx) => {
                if (String(h || '').trim().toLowerCase() === 'tahun') tahunIdx = idx;
            });

            // Identify non-value columns (Kode, Nama, Wilayah, Tahun, Bulan, dll., atau kolom teks non-numerik)
            // Kolom nilai (Jumlah, Total, Nilai, Persentase, Indeks, dll.) selalu dikosongkan agar diisi user.
            const isMetaCol = (idx) => {
                const h = String(headers[idx] || '').trim().toLowerCase();
                if (h.includes('jumlah') || h.includes('total') || h.includes('nilai')
                    || h.includes('persen') || h.includes('rasio') || h.includes('indeks')
                    || h.includes('angka') || h.includes('rata') || h.includes('volume')
                    || h.includes('luas') || h.includes('panjang') || h.includes('berat')
                    || h.includes('skor') || h.includes('capaian') || h.includes('target')
                    || h.includes('realisasi') || h === 'laki-laki' || h === 'perempuan') {
                    return false;
                }
                if (idx === 0 || h === 'tahun' || h === 'bulan' || h === 'triwulan' || h === 'semester'
                    || h.includes('kode') || h.includes('nama') || h.includes('wilayah') || h.includes('kategori')
                    || h.includes('perangkat') || h.includes('kabupaten') || h.includes('kecamatan')
                    || h.includes('desa') || h.includes('kelurahan') || h.includes('provinsi')
                    || h.includes('opd') || h.includes('instansi') || h.includes('jenis')) {
                    return true;
                }
                let nonEmpty = 0, numeric = 0;
                prevRows.forEach(r => {
                    const s = String(r[idx] ?? '').trim();
                    if (s !== '' && s !== '-') {
                        nonEmpty++;
                        let cleaned = s;
                        if (/^\d{1,3}(\.\d{3})+(,\d+)?$/.test(cleaned)) cleaned = cleaned.replace(/\./g, '').replace(',', '.');
                        else if (/^\d+(,\d+)$/.test(cleaned)) cleaned = cleaned.replace(',', '.');
                        if (!isNaN(Number(cleaned))) numeric++;
                    }
                });
                return nonEmpty > 0 && (numeric / nonEmpty) < 0.5;
            };

            let newYearRows = [];
            if (tahunIdx >= 0) {
                // Find the latest year present in prevRows and clone its entity rows for datasetTargetYear
                let maxPrevYear = null;
                prevRows.forEach(r => {
                    const y = parseInt(String(r[tahunIdx] || '').trim(), 10);
                    if (!isNaN(y) && (maxPrevYear === null || y > maxPrevYear)) maxPrevYear = y;
                });

                const templateRows = maxPrevYear !== null
                    ? prevRows.filter(r => parseInt(String(r[tahunIdx] || '').trim(), 10) === maxPrevYear)
                    : [prevRows[prevRows.length - 1]];

                const seenTemplate = new Set();
                templateRows.forEach(tr => {
                    const newRow = tr.map((val, cIdx) => {
                        if (cIdx === tahunIdx) return String(datasetTargetYear);
                        return isMetaCol(cIdx) ? val : '';
                    });
                    const key = newRow.join('|');
                    if (!seenTemplate.has(key)) {
                        seenTemplate.add(key);
                        newYearRows.push(newRow);
                    }
                });
            } else {
                const lastRow = prevRows[prevRows.length - 1] || [];
                const blankRow = headers.map((h, cIdx) => isMetaCol(cIdx) ? (lastRow[cIdx] || '') : '');
                newYearRows.push(blankRow);
            }

            const mergedRows = prevRows.concat(newYearRows);
            renderGridFromData(headers, mergedRows, prevRows.length);

            $('#prevGridBannerMsg').html(
                'Data historis dari tahun <strong>' + prev.tahun + '</strong> (' + prevRows.length + ' baris) otomatis dimuat dan dikunci. ' +
                'Silakan lengkapi baris tahun <strong>' + datasetTargetYear + '</strong> di bawahnya — saat disimpan otomatis tergabung ke database &amp; CKAN.'
            );
            $('#prevGridBanner').removeClass('d-none').addClass('d-flex');
        }

        if (existingGridData && existingGridData.headers && existingGridData.headers.length > 0) {
            let exTahunIdx = -1;
            existingGridData.headers.forEach((h, idx) => {
                if (String(h || '').trim().toLowerCase() === 'tahun') exTahunIdx = idx;
            });

            let hasTargetYearRow = false;
            let maxExYear = null;
            if (exTahunIdx >= 0 && Array.isArray(existingGridData.rows)) {
                existingGridData.rows.forEach(r => {
                    let y = parseInt(String(r[exTahunIdx] || '').trim(), 10);
                    if (!isNaN(y)) {
                        if (y >= datasetTargetYear) hasTargetYearRow = true;
                        if (maxExYear === null || y > maxExYear) maxExYear = y;
                    }
                });
            }

            if (isGridEditable && exTahunIdx >= 0 && !hasTargetYearRow && Array.isArray(existingGridData.rows) && existingGridData.rows.length > 0) {
                buildMergedFromPrevGrid({
                    tahun: maxExYear || (datasetTargetYear - 1),
                    headers: existingGridData.headers,
                    rows: existingGridData.rows
                });
            } else {
                renderGridFromData(existingGridData.headers, existingGridData.rows);
            }
        } else if (isGridEditable && prevGridData && prevGridData.headers && prevGridData.headers.length > 0 && prevGridData.rows && prevGridData.rows.length > 0) {
            buildMergedFromPrevGrid(prevGridData);
        } else if (isGridEditable) {
            buildDefaultStructure();
        } else {
            $('#gridThead').html('');
            $('#gridTbody').html('<tr><td class="text-center text-muted py-4 small"><i class="bi bi-inbox fs-4 d-block mb-1"></i>Produsen Data belum mengisi data tabular pada portal.</td></tr>');
        }

        $('#btnApplyStructure').on('click', function() {
            if (confirm('Terapkan struktur baru? Data sel yang belum tersimpan mungkin akan diatur ulang.')) {
                $('#prevGridBanner').addClass('d-none').removeClass('d-flex');
                buildDefaultStructure();
            }
        });

        $('#btnAddColumn').on('click', function() {
            let colName = prompt('Masukkan nama kolom baru:', 'Kolom Baru');
            if (colName && colName.trim() !== '') {
                let safeColName = colName.trim().replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
                let $anchorTh = $('#gridThead tr th.grid-status-col, #gridThead tr th.grid-aksi-col').first();
                $anchorTh.before(
                    '<th><div class="d-flex align-items-center gap-1">' +
                        '<input type="text" class="form-control form-control-sm fw-bold border-0 bg-transparent text-dark grid-header-input" value="' + safeColName + '">' +
                        '<button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 flex-shrink-0 btn-del-col" title="Hapus Kolom"><i class="bi bi-x"></i></button>' +
                    '</div></th>'
                );
                $('#gridTbody tr').each(function() {
                    let isLocked = $(this).attr('data-locked') === '1';
                    let $anchorTd = $(this).find('td.grid-status-col, td.grid-aksi-col').first();
                    if (isLocked) {
                        $anchorTd.before('<td><input type="text" readonly class="form-control form-control-sm grid-cell-input bg-light text-muted" value="-"></td>');
                    } else {
                        $anchorTd.before('<td><input type="text" class="form-control form-control-sm grid-cell-input" value=""></td>');
                    }
                });
            }
        });

        $(document).on('click', '.btn-del-col', function() {
            let $th = $(this).closest('th');
            let colIndex = $th.index();
            let totalDataCols = $('#gridThead tr th input.grid-header-input').length;
            if (totalDataCols <= 3) {
                alert('Minimal harus terdapat 1 kolom data selain Kode Referensi dan Wilayah.');
                return;
            }
            let colTitle = $th.find('input.grid-header-input').val() || 'kolom ini';
            if (!confirm('Hapus kolom "' + colTitle + '" beserta seluruh isinya?')) {
                return;
            }
            $th.remove();
            $('#gridTbody tr').each(function() {
                $(this).find('td').eq(colIndex).remove();
            });
        });

        $('#btnAddRow').on('click', function() {
            let headers = [];
            $('#gridThead tr th input.grid-header-input').each(function() {
                headers.push($(this).val().trim().toLowerCase());
            });
            let colCount = headers.length;
            let rowHtml = '<tr>';
            for (let i = 0; i < colCount; i++) {
                let defaultVal = headers[i] === 'tahun' ? String(datasetTargetYear) : '';
                rowHtml += '<td><input type="text" class="form-control form-control-sm grid-cell-input" value="' + defaultVal + '"></td>';
            }
            if (hasRowVerifications) {
                rowHtml += '<td class="text-center grid-status-col"><span class="badge bg-warning text-dark">Belum Dicek</span></td>';
            }
            rowHtml += '<td class="text-center grid-aksi-col"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-del-row" title="Hapus Baris"><i class="bi bi-x"></i></button></td></tr>';
            $('#gridTbody').append(rowHtml);
        });

        $(document).on('click', '.btn-del-row', function() {
            $(this).closest('tr').remove();
        });

        // Navigasi cepat ala Excel: Enter / Panah Bawah pindah ke baris bawah (kolom sama), Shift+Enter / Panah Atas ke baris atas
        $(document).on('keydown', '#gridTbody input.grid-cell-input', function(e) {
            if (e.key !== 'Enter' && e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
            e.preventDefault();

            const $td = $(this).closest('td');
            const colIdx = $td.index();
            const goUp = (e.key === 'ArrowUp') || (e.key === 'Enter' && e.shiftKey);
            let $targetTr = goUp ? $td.closest('tr').prev('tr') : $td.closest('tr').next('tr');

            while ($targetTr.length) {
                const $nextInput = $targetTr.find('td').eq(colIdx).find('input.grid-cell-input');
                if ($nextInput.length && !$nextInput.prop('readonly') && !$nextInput.prop('disabled')) {
                    $nextInput.focus().select();
                    break;
                }
                $targetTr = goUp ? $targetTr.prev('tr') : $targetTr.next('tr');
            }
        });

        function collectGridPayload() {
            let headers = [];
            $('#gridThead tr th').each(function(idx) {
                let input = $(this).find('input.grid-header-input');
                if (input.length > 0) {
                    headers.push(input.val() || 'Kolom ' + (idx + 1));
                }
            });

            let rows = [];
            $('#gridTbody tr').each(function() {
                let rowVals = [];
                $(this).find('input.grid-cell-input').each(function() {
                    rowVals.push($(this).val());
                });
                if (rowVals.length > 0) {
                    rows.push(rowVals);
                }
            });

            return {
                headers: headers,
                rows: rows,
                level_data: $('#gridLevelData').val(),
                periode_data: $('#gridPeriodeData').val(),
                nama_tabel: '{{ addslashes($data->nama_data) }}'
            };
        }

        function saveGridData(callback) {
            let payload = collectGridPayload();

            $.ajax({
                url: '{{ route("pengumpulan.simpan-grid", $data->id) }}',
                type: 'POST',
                contentType: 'application/json; charset=utf-8',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                data: JSON.stringify(payload),
                success: function(resp) {
                    $('#gridSaveAlert').removeClass('d-none alert-danger').addClass('alert-success');
                    $('#gridSaveAlertMsg').text('Data berhasil disimpan sementara sebagai draft!');
                    setTimeout(function() { $('#gridSaveAlert').addClass('d-none'); }, 4000);
                    if (typeof callback === 'function') callback();
                },
                error: function(err) {
                    $('#gridSaveAlert').removeClass('d-none alert-success').addClass('alert-danger');
                    $('#gridSaveAlertMsg').text('Gagal menyimpan data grid.');
                }
            });
        }

        $('#btnSimpanGridDraft').on('click', function() {
            saveGridData();
        });

        $('#btnAjukanVerifikasi').on('click', function() {
            Swal.fire({
                title: 'Ajukan ke Verifikasi Walidata?',
                text: 'Pastikan data telah diisi dengan benar dan lengkap sesuai standar data & metadata.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Ajukan Verifikasi',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#198754'
            }).then((result) => {
                if (result.isConfirmed) {
                    saveGridData(function() {
                        $.ajax({
                            url: '{{ route("siap-verifikasi", $data->id) }}',
                            type: 'PATCH',
                            data: { _token: '{{ csrf_token() }}' },
                            success: function(res) {
                                if (res.ok) {
                                    Swal.fire('Berhasil!', res.message, 'success').then(() => {
                                        window.location.href = '{{ route("pengumpulan.produsen") }}';
                                    });
                                } else {
                                    Swal.fire('Perhatian', res.message, 'warning');
                                }
                            },
                            error: function() {
                                Swal.fire('Error', 'Gagal mengajukan verifikasi', 'error');
                            }
                        });
                    });
                }
            });
        });
    });
    </script>
@endpush





{{-- <div class="table-responsive">
    <table class="table table-stripped">
        <thead>
            <tr>
                <th>#</th>
                {{-- <th>Tahun</th>
                <th>Nilai</th>
<th>Berkas</th>
@if (auth()->user()->hasAnyRole('produsen'))
    <th>Aksi</th>
@endif
</tr>
</thead>
<tbody>
    @foreach ($get_berkas as $keys => $berkas1)
        <tr>
            <td>{{ $keys + 1 }}</td>
            <td><a href="{{ Storage::url($berkas1->path) }}"
                    target="_new">{{ $berkas1->name ?? '-' }} <i class="bi bi-link"></i></a>
            </td>
            @if (auth()->user()->hasAnyRole('produsen'))
                <td><a href="javascript:void(0)" class="btn btn-outline-danger btn-sm"
                        onclick='$("#modal-hapus").modal("show");
                                                    $("#id_berkas").val("{{ $berkas1->id }}");
                                                    $("#id_visualdata").val("{{ $berkas1->visual_id }}");
                                                    $("#tahunhapus").val("{{ $data->tahun }}");'>
                        <i class="bi bi-trash"></i> Hapus</a></td>
            @endif
        </tr>
    @endforeach
</tbody>
</table>
</div> --}}
