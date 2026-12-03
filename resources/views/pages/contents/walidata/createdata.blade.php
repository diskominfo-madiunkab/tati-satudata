@extends('pages.main.layout')
@section('content')
    @include('sweetalert::alert')
    <div class="pagetitle">
        <h1>Tambah Data</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item">Daftar Data</li>
                <li class="breadcrumb-item active">Tambah Data</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <!-- Bordered Tabs Justified -->
                <ul class="nav nav-tabs nav-tabs-bordered d-flex" id="borderedTabJustified" role="tablist">
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100 active" id="profile-tab" data-bs-toggle="tab"
                            data-bs-target="#bordered-justified-profile" type="button" role="tab"
                            aria-controls="profile" aria-selected="false">Tambah Data Dari Tahun Sebelumnya</button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100" id="home-tab" data-bs-toggle="tab"
                            data-bs-target="#bordered-justified-home" type="button" role="tab" aria-controls="home"
                            aria-selected="true">Tambah Data Baru</button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100" id="ip-tab" data-bs-toggle="tab"
                            data-bs-target="#bordered-justified-ip" type="button" role="tab" aria-controls="ip"
                            aria-selected="false">Tambah Data Dari Referensi Indikator Pembangunan</button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100" id="sipd-tab" data-bs-toggle="tab"
                            data-bs-target="#bordered-justified-sipd" type="button" role="tab" aria-controls="sipd"
                            aria-selected="false">Tambah Data E-Walidata</button>
                    </li>

                </ul>
                <div class="tab-content pt-2" id="borderedTabJustifiedContent">
                    <div class="tab-pane fade" id="bordered-justified-home" role="tabpanel" aria-labelledby="home-tab">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Formulir Daftar Data Daerah (17 Atribut Sesuai Pedoman Penyelenggaraan SDI)</h5>

                                <!-- General Form Elements -->
                                <form
                                    @if (Auth::user()->role_id == '1') action="/data_administrator/store"
                                @elseif(Auth::user()->role_id == '2' || auth()->user()->hasRole('walidata') || auth()->user()->hasRole('walidatapendukung') || auth()->user()->hasRole('pembina'))
                                action="/data_walidata/store"
                                @elseif(Auth::user()->role_id == '3')
                                action="/data_produsen/store" @endif
                                    method="POST">
                                    @csrf

                                    <!-- Group 1: Kodifikasi & Identitas -->
                                    <h6 class="fw-bold text-primary mt-2 mb-3 border-bottom pb-2"><i class="bi bi-tag-fill me-1"></i> Kodifikasi & Identitas Data</h6>
                                    <div class="row mb-3">
                                        <label for="kode_ddd" class="col-sm-3 col-form-label">Kode Daftar Data Daerah (Kode DDD)</label>
                                        <div class="col-sm-9">
                                            <input id="kode_ddd" name="kode_ddd" type="text" class="form-control" placeholder="Contoh: 3519.01.001 (Primary Key Daerah)">
                                            <small class="text-muted">Kode yang selama ini digunakan oleh Daerah dan/atau diatur oleh Kemendagri.</small>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="kode_ddp" class="col-sm-3 col-form-label">Kode Daftar Data Pusat (Kode DDP)</label>
                                        <div class="col-sm-9">
                                            <input id="kode_ddp" name="kode_ddp" type="text" class="form-control" placeholder="Contoh: 06.01.001 (06.01: Kode RAD Level 2, 001: No. Urut)">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="nama_data" class="col-sm-3 col-form-label">Nama Data <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <input id="nama_data" name="nama_data" type="text" class="form-control" required placeholder="Nama Data (gunakan huruf, angka, spasi, tanda baca standar)">
                                            <small class="text-muted">Karakter khusus yang berpotensi merusak sistem akan disanitasi secara otomatis.</small>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Produsen Data (PIC) <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <select id="opd_id" style="width: 100%" name="opd_id" class="form-select select2" required>
                                                <option value="" disabled selected hidden>Pilih Produsen Data / OPD</option>
                                                @foreach ($opd as $dt)
                                                    <option value="{{ $dt->id }}">{{ $dt->nama_opd }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Group 2: Klasifikasi & Standar Data -->
                                    <h6 class="fw-bold text-primary mt-4 mb-3 border-bottom pb-2"><i class="bi bi-diagram-3-fill me-1"></i> Klasifikasi & Standar Data</h6>
                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Klasifikasi Data <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <div class="d-flex gap-4 align-items-center pt-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="klasifikasi_data" id="klasifikasi_prioritas" value="Prioritas">
                                                    <label class="form-check-label fw-semibold" for="klasifikasi_prioritas">Prioritas</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="klasifikasi_data" id="klasifikasi_non_prioritas" value="Non-Prioritas" checked>
                                                    <label class="form-check-label" for="klasifikasi_non_prioritas">Non-Prioritas</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Jenis Data <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <select id="jenis_data" name="jenis_data" class="form-select" required>
                                                <option value="Indikator" selected>Indikator</option>
                                                <option value="Variabel">Variabel</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="nama_standar" class="col-sm-3 col-form-label">Nama Standar</label>
                                        <div class="col-sm-9">
                                            <style>
                                                .std-ac-wrapper {
                                                    position: relative;
                                                }
                                                .std-ac-input-wrap {
                                                    position: relative;
                                                }
                                                .std-ac-input-wrap .form-control {
                                                    padding-right: 4.5rem;
                                                }
                                                .std-ac-actions {
                                                    position: absolute;
                                                    top: 50%;
                                                    right: 0.65rem;
                                                    transform: translateY(-50%);
                                                    display: flex;
                                                    align-items: center;
                                                    gap: 0.35rem;
                                                    z-index: 3;
                                                }
                                                .std-ac-clear {
                                                    border: 0;
                                                    background: transparent;
                                                    color: #94a3b8;
                                                    padding: 0 0.2rem;
                                                    line-height: 1;
                                                    cursor: pointer;
                                                    display: none;
                                                }
                                                .std-ac-clear:hover {
                                                    color: #475569;
                                                }
                                                .std-ac-dropdown {
                                                    position: absolute;
                                                    top: calc(100% + 4px);
                                                    left: 0;
                                                    right: 0;
                                                    z-index: 1055;
                                                    background: #ffffff;
                                                    border: 1px solid #cbd5e1;
                                                    border-radius: 0.6rem;
                                                    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
                                                    display: none;
                                                    overflow: hidden;
                                                }
                                                .std-ac-header {
                                                    display: flex;
                                                    flex-wrap: wrap;
                                                    align-items: center;
                                                    justify-content: space-between;
                                                    gap: 0.4rem;
                                                    padding: 0.55rem 0.75rem;
                                                    background: #f8fafc;
                                                    border-bottom: 1px solid #e2e8f0;
                                                }
                                                .std-ac-tabs {
                                                    display: flex;
                                                    flex-wrap: wrap;
                                                    gap: 0.3rem;
                                                }
                                                .std-ac-tab {
                                                    border: 1px solid #cbd5e1;
                                                    background: #ffffff;
                                                    color: #475569;
                                                    font-size: 0.72rem;
                                                    font-weight: 600;
                                                    padding: 0.2rem 0.55rem;
                                                    border-radius: 999px;
                                                    cursor: pointer;
                                                    transition: all 0.15s ease;
                                                }
                                                .std-ac-tab.active {
                                                    background: #0d6efd;
                                                    border-color: #0d6efd;
                                                    color: #ffffff;
                                                }
                                                .std-ac-list {
                                                    max-height: 340px;
                                                    overflow-y: auto;
                                                }
                                                .std-ac-item {
                                                    padding: 0.65rem 0.85rem;
                                                    border-bottom: 1px solid #f1f5f9;
                                                    cursor: pointer;
                                                    transition: background-color 0.12s ease;
                                                }
                                                .std-ac-item:last-child {
                                                    border-bottom: 0;
                                                }
                                                .std-ac-item:hover,
                                                .std-ac-item.is-active {
                                                    background-color: #eff6ff;
                                                }
                                                .std-ac-badge-db {
                                                    display: inline-flex;
                                                    align-items: center;
                                                    gap: 0.25rem;
                                                    font-size: 0.68rem;
                                                    font-weight: 700;
                                                    padding: 0.18rem 0.5rem;
                                                    border-radius: 999px;
                                                    background-color: #ecfdf5;
                                                    color: #047857;
                                                    border: 1px solid #a7f3d0;
                                                    white-space: nowrap;
                                                }
                                                .std-ac-badge-api {
                                                    display: inline-flex;
                                                    align-items: center;
                                                    gap: 0.25rem;
                                                    font-size: 0.68rem;
                                                    font-weight: 700;
                                                    padding: 0.18rem 0.5rem;
                                                    border-radius: 999px;
                                                    background-color: #eff6ff;
                                                    color: #1d4ed8;
                                                    border: 1px solid #bfdbfe;
                                                    white-space: nowrap;
                                                }
                                                .std-ac-kode {
                                                    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                                                    font-size: 0.72rem;
                                                    font-weight: 600;
                                                    padding: 0.1rem 0.4rem;
                                                    border-radius: 0.3rem;
                                                    background: #f1f5f9;
                                                    color: #334155;
                                                    border: 1px solid #e2e8f0;
                                                }
                                                .std-ac-def {
                                                    font-size: 0.76rem;
                                                    color: #64748b;
                                                    display: -webkit-box;
                                                    -webkit-line-clamp: 2;
                                                    -webkit-box-orient: vertical;
                                                    overflow: hidden;
                                                    margin-top: 0.2rem;
                                                }
                                            </style>
                                            <div class="std-ac-wrapper" id="standarAutocompleteWrapper">
                                                <div class="std-ac-input-wrap">
                                                    <input id="nama_standar" name="nama_standar" type="text" class="form-control" autocomplete="off" placeholder="Ketik nama standar atau kode SDS untuk mencari di Internal DB & API SDSN BPS (opsional)...">
                                                    <div class="std-ac-actions">
                                                        <span id="stdAcSpinner" class="spinner-border spinner-border-sm text-primary" role="status" style="display: none;"></span>
                                                        <button type="button" id="stdAcClear" class="std-ac-clear" title="Bersihkan"><i class="bi bi-x-circle-fill"></i></button>
                                                        <i class="bi bi-search text-muted small"></i>
                                                    </div>
                                                </div>
                                                <div class="std-ac-dropdown" id="stdAcDropdown">
                                                    <div class="std-ac-header">
                                                        <div class="std-ac-tabs">
                                                            <button type="button" class="std-ac-tab active" data-filter="all">Semua (<span id="stdCountAll">0</span>)</button>
                                                            <button type="button" class="std-ac-tab" data-filter="db"><i class="bi bi-hdd-stack me-1"></i>Internal DB (<span id="stdCountDb">0</span>)</button>
                                                            <button type="button" class="std-ac-tab" data-filter="api"><i class="bi bi-cloud-check me-1"></i>API SDSN BPS (<span id="stdCountApi">0</span>)</button>
                                                        </div>
                                                        <small id="stdApiNote" class="text-muted" style="font-size: 0.7rem;"></small>
                                                    </div>
                                                    <div class="std-ac-list" id="stdAcList"></div>
                                                </div>
                                            </div>
                                            <div id="stdSelectedSourceInfo" class="mt-1" style="display: none;"></div>
                                            <small class="text-muted">Pencarian dilakukan sekaligus di <strong>Internal DB</strong> dan <strong>API SDSN BPS</strong>. Pilih salah satu untuk mengisi otomatis Kode, Konsep, Definisi, Ukuran, Satuan, dan Klasifikasi.</small>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="kode_standar_data" class="col-sm-3 col-form-label">Kode Standar Data</label>
                                        <div class="col-sm-9">
                                            <input id="kode_standar_data" name="kode_standar_data" type="text" class="form-control" placeholder="Terisi otomatis jika Nama Standar ditemukan (opsional)">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="konsep" class="col-sm-3 col-form-label">Konsep <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <textarea id="konsep" name="konsep" class="form-control" rows="2" required placeholder="Ide yang mendasari Data dan tujuan Data tersebut diproduksi"></textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="definisi" class="col-sm-3 col-form-label">Definisi <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <textarea id="definisi" name="definisi" class="form-control" rows="3" required placeholder="Batasan dan pengertian mengenai Data agar memiliki pemahaman yang seragam"></textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="ukuran" class="col-sm-3 col-form-label">Ukuran <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <input id="ukuran" name="ukuran" type="text" class="form-control" required placeholder="Contoh: Jumlah, Rasio, Persentase, Rata-rata">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="satuan" class="col-sm-3 col-form-label">Satuan <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <input id="satuan" name="satuan" type="text" class="form-control" required placeholder="Contoh: Orang, Unit, Persen, Jiwa, Ha, Dokumen">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="klasifikasi_penyajian" class="col-sm-3 col-form-label">Klasifikasi Penyajian <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <input id="klasifikasi_penyajian" name="klasifikasi_penyajian" type="text" class="form-control" required placeholder="Contoh: Menurut Kelompok Umur, Jenis Kelamin, Wilayah">
                                        </div>
                                    </div>

                                    <!-- Group 3: Karakteristik Operasional & Penyelenggaraan -->
                                    <h6 class="fw-bold text-primary mt-4 mb-3 border-bottom pb-2"><i class="bi bi-clock-history me-1"></i> Periode, Referensi & Wilayah</h6>
                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Sumber Referensi <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <select id="sumber_referensi" style="width: 100%" name="sumber_referensi[]" class="form-select select2" multiple required>
                                                @foreach ($sumber as $sd)
                                                    <option value="{{ $sd->sumber_data }}">{{ $sd->sumber_data }}</option>
                                                @endforeach
                                                <option value="RPJMD">RPJMD</option>
                                                <option value="Renstra">Renstra</option>
                                                <option value="SDGs">SDGs</option>
                                                <option value="SPM">SPM</option>
                                                <option value="Data Provinsi">Data Provinsi</option>
                                            </select>
                                            <small class="text-muted">Dapat memilih lebih dari 1 sumber referensi (tahan Ctrl / Cmd untuk memilih banyak).</small>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Jadwal Pemutakhiran / Periode Data <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <select id="jadwal_pemutakhiran" style="width: 100%" name="jadwal_pemutakhiran" class="form-select select2" required>
                                                <option value="Tahunan" selected>Tahunan</option>
                                                <option value="Semesteran">Semesteran</option>
                                                <option value="Triwulanan">Triwulanan</option>
                                                <option value="Bulanan">Bulanan</option>
                                                <option value="Mingguan">Mingguan</option>
                                                <option value="Harian">Harian</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="kategori_rad" class="col-sm-3 col-form-label">Kategori RAD (Level 2)</label>
                                        <div class="col-sm-9">
                                            <select id="kategori_rad" name="kategori_rad" style="width: 100%" class="form-select select2">
                                                <option value="">-- Pilih Kategori RAD Level 2 --</option>
                                                @foreach (\App\Models\Data::KATEGORI_RAD_LEVEL_2 as $rad)
                                                    <option value="{{ $rad }}">{{ $rad }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Level Data <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <select id="level_data" style="width: 100%" name="level_data" class="form-select select2" required>
                                                <option value="Kabupaten" selected>Kabupaten</option>
                                                <option value="Kecamatan">Kecamatan</option>
                                                <option value="Desa/Kelurahan">Desa / Kelurahan</option>
                                                <option value="Puskesmas / Faskes">Puskesmas / Faskes</option>
                                                <option value="Individu">Individu</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Tahun Data <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <select id="tahun" style="width: 100%" name="tahun" class="form-select select2" required>
                                                @foreach ($tahun as $th)
                                                    <option value="{{ $th->tahun }}" {{ $th->tahun == date('Y') ? 'selected' : '' }}>{{ $th->tahun }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="jadwal_rilis" class="col-sm-3 col-form-label">Jadwal Rilis Data</label>
                                        <div class="col-sm-9">
                                            <input id="jadwal_rilis" name="jadwal_rilis" type="date" class="form-control" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3 mt-4">
                                        <div class="col-sm-9 offset-sm-3 d-flex gap-2">
                                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> SIMPAN PERENCANAAN DATA</button>
                                            <a href="{{ url()->previous('d_' . auth()->user()->role->name) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                                        </div>
                                    </div>

                                </form><!-- End General Form Elements -->

                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade show active" id="bordered-justified-profile" role="tabpanel"
                        aria-labelledby="profile-tab">
                        <div class="card">

                            <div class="card-body">
                                <h5 class="card-title">Filter Data</h5>

                                <div class="row mb-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <select id="tahun_aktif" name="tahun" class="form-select select2"
                                                aria-label="Default select example">
                                                </option>
                                                <option value="">Semua Tahun</option>
                                                @foreach ($tahun as $th)
                                                    <option value="{{ $th->tahun }}">{{ $th->tahun }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <select id="opd" name="opd" class="form-select select2"
                                                aria-label="Default select example">
                                                <option value="" disabled selected hidden>Pilih OPD</option>
                                                <option value="">Semua OPD</option>
                                                @foreach ($opd as $op)
                                                    <option value="{{ $op->id }}">{{ $op->nama_opd }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="row mb-3">
                                <div class="col-md-12">
                                    <button type="button" style="width: 100%" class="btn btn-block btn-primary"
                                        id='btnFilter'><i class="fas fa-filter"></i>
                                        Tampilkan
                                    </button>
                                </div>
                            </div> --}}
                            </div>
                        </div>
                        <div class="card">

                            <div class="card-body">
                                <br>
                                <table id="table" class="table">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" id="head-cb"></th>
                                            {{-- <th scope="col">#</th> --}}
                                            <th scope="col">Nama Data</th>
                                            <th scope="col">Produsen (PIC)</th>
                                            <th scope="col">Jenis</th>
                                            {{-- <th scope="col">Status Data</th> --}}
                                            <th scope="col">Sumber</th>
                                            <th scope="col">Tahun</th>
                                        </tr>
                                    </thead>
                                    <tbody id="isiTable">

                                    </tbody>
                                </table>

                                <button type="button" id="btn-simpan" disabled onclick="simpanDataTerpilih()"
                                    class="btn btn-md btn-primary mb-3 float-right">
                                    <i class="bi bi-save"></i>
                                    <span>Simpan</span>
                                </button>
                            </div>

                        </div>
                    </div>
                    <div class="tab-pane fade" id="bordered-justified-ip" role="tabpanel" aria-labelledby="ip-tab">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Database Referensi Indikator Pembangunan (Bappenas / data.go.id)</h5>
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Kode Indikator</th>
                                            <th scope="col">Nama Indikator</th>
                                            <th scope="col">Satuan</th>
                                            <th scope="col">Definisi</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($referensiIp ?? [] as $ipItem)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td><span class="badge bg-primary font-monospace">{{ $ipItem['KodeIndikator'] ?? '-' }}</span></td>
                                                <td class="fw-semibold">{{ $ipItem['NamaIndikator'] ?? '-' }}</td>
                                                <td>{{ $ipItem['Satuan'] ?? '-' }}</td>
                                                <td class="small text-muted">{{ Str::limit($ipItem['Definisi'] ?? '-', 90) }}</td>
                                                <td>
                                                    <a href="{{ route('data_walidata.fetch.sipd', ['source' => 'ip', 'kodeindikator' => $ipItem['KodeIndikator'] ?? '', 'uraian_indikator' => $ipItem['NamaIndikator'] ?? '']) }}"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="bi bi-bookmarks"></i> Add
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="bordered-justified-sipd" role="tabpanel" aria-labelledby="sipd-tab">

                        <div class="card">

                            <div class="card-body">
                                <br>
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Kode Indikator</th>
                                            <th scope="col">Uraian Indikator</th>
                                            <th scope="col">Satuan</th>
                                            <th scope="col">Bidang Urusan</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sipd as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item['kodeindikator'] }}</td>
                                                <td>{{ $item['uraian_indikator'] }}</td>
                                                <td>{{ $item['satuan'] }}</td>
                                                <td>{{ $item['bidangurusan'] }}</td>
                                                <td><a href="{{ route('data_walidata.fetch.sipd', ['kodeindikator' => $item['kodeindikator'], 'uraian_indikator' => $item['uraian_indikator']]) }}"
                                                        class="btn btn-primary">
                                                        <i class="bi bi-bookmarks"></i> Add
                                                    </a></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div><!-- End Bordered Tabs Justified -->



            </div>


        </div>
    </section>
    {{-- <td>
    @if ($dt->status_id == 1)
    [perencanaan]Setuju
    @elseif($dt->status_id == 8 | $dt->status_id == 9)
    [pemeriksaan data]Telah sesuai
    @endif
</td> --}}

    {{-- @push('js')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function() {
            $('#opd_id').select2()
            $('#sumber_data').select2()
            $('#tahun').select2()
            $('#jadwal_pemutakhiran').select2()
            $('#get_data').select2()
        });
</script>
@endpush --}}
    @push('js')
        {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
        {{-- <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> --}}
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.css" />
        <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
        <script>
            $(document).ready(function() {
                $('.select2').select2();
            });
        </script>
        <script>
            var selectedIds = [];
            $(document).ready(function() {
                var table = $('#table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('index_data.walidata') }}',
                        type: 'GET',
                        data: function(d) {
                            d.tahun = $('#tahun_aktif').val();
                            d.opd = $('#opd').val();
                        }
                    },
                    columns: [{
                            data: null,
                            render: function(data, type, row, meta) {
                                var checked = selectedIds.includes(data.id) ? 'checked' : '';
                                return '<input type="checkbox" class="head-bd" value="' + data.id +
                                    '" ' + checked + '>';
                            }
                        },
                        {
                            data: 'nama_data',
                            name: 'nama_data'
                        },
                        {
                            data: 'nama_opd',
                            name: 'nama_opd'
                        },
                        {
                            data: 'jenis_data',
                            name: 'jenis_data'
                        },
                        {
                            data: 'sumber_data',
                            name: 'sumber_data'
                        },
                        {
                            data: 'tahun',
                            name: 'tahun'
                        }
                    ],
                    drawCallback: function() {
                        // Setelah DataTables memuat ulang data, set ulang status checkbox
                        $('.head-bd').each(function() {
                            if (selectedIds.includes($(this).val())) {
                                $(this).prop('checked', true);
                            }
                        });
                    }
                });

                $('#tahun_aktif, #opd').on('change', function() {
                    table.ajax.reload();
                });

                // Combined Autocomplete: Internal DB + Live API SDSN BPS (with Deduplication & Infinite Scroll)
                (function initStandarAutocomplete() {
                    var $input = $('#nama_standar');
                    var $dropdown = $('#stdAcDropdown');
                    var $list = $('#stdAcList');
                    var $spinner = $('#stdAcSpinner');
                    var $clear = $('#stdAcClear');
                    var $sourceInfo = $('#stdSelectedSourceInfo');
                    var $apiNote = $('#stdApiNote');
                    var searchUrl = "{{ route('walidata.standar-data.search-combined') }}";

                    var currentQuery = '';
                    var currentDbItems = [];
                    var currentApiItems = [];
                    var dbSeenKeys = {};
                    var apiSeenKeys = {};
                    var dbTotal = 0;
                    var apiTotal = 0;
                    var dbPage = 1;
                    var apiPage = 1;
                    var dbHasMore = false;
                    var apiHasMore = false;

                    var activeFilter = 'all';
                    var activeIndex = -1;
                    var debounceTimer = null;
                    var activeXhr = null;
                    var isLoadingMore = false;
                    var hasLoadedInitial = false;

                    function escapeHtml(str) {
                        return String(str || '')
                            .replace(/&/g, '&amp;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;')
                            .replace(/"/g, '&quot;')
                            .replace(/'/g, '&#039;');
                    }

                    function formatNumber(n) {
                        return Number(n || 0).toLocaleString('id-ID');
                    }

                    function makeItemKey(item) {
                        return (String(item.kode || '').trim() + '|' + String(item.nama_standar || item.konsep || '').trim()).toLowerCase();
                    }

                    function appendUnique(targetArr, seenMap, incoming) {
                        (incoming || []).forEach(function(item) {
                            var key = makeItemKey(item);
                            if (!seenMap[key]) {
                                seenMap[key] = true;
                                targetArr.push(item);
                            }
                        });
                    }

                    function getFilteredItems() {
                        if (activeFilter === 'db') return currentDbItems;
                        if (activeFilter === 'api') return currentApiItems;
                        return currentDbItems.concat(currentApiItems);
                    }

                    function hasMoreForActiveFilter() {
                        if (activeFilter === 'db') return dbHasMore;
                        if (activeFilter === 'api') return apiHasMore;
                        return dbHasMore || apiHasMore;
                    }

                    function buildItemHtml(item, idx) {
                        var badgeHtml = item.source === 'api'
                            ? '<span class="std-ac-badge-api"><i class="bi bi-cloud-check"></i> API SDSN BPS</span>'
                            : '<span class="std-ac-badge-db"><i class="bi bi-hdd-stack"></i> Internal DB</span>';
                        var kodeHtml = item.kode
                            ? '<span class="std-ac-kode">' + escapeHtml(item.kode) + '</span>'
                            : '';
                        var metaParts = [];
                        if (item.ukuran) metaParts.push('Ukuran: ' + escapeHtml(item.ukuran));
                        if (item.satuan) metaParts.push('Satuan: ' + escapeHtml(item.satuan));
                        var metaHtml = metaParts.length
                            ? '<div class="text-muted mt-1" style="font-size: 0.7rem;">' + metaParts.join(' &bull; ') + '</div>'
                            : '';

                        return (
                            '<div class="std-ac-item" data-idx="' + idx + '">' +
                                '<div class="d-flex align-items-start justify-content-between gap-2">' +
                                    '<div class="d-flex flex-wrap align-items-center gap-1">' +
                                        kodeHtml +
                                        '<span class="fw-semibold text-dark small text-capitalize">' + escapeHtml(item.nama_standar) + '</span>' +
                                    '</div>' +
                                    badgeHtml +
                                '</div>' +
                                (item.definisi ? '<div class="std-ac-def">' + escapeHtml(item.definisi) + '</div>' : '') +
                                metaHtml +
                            '</div>'
                        );
                    }

                    function renderFooterHtml() {
                        if (isLoadingMore) {
                            return (
                                '<div class="text-center py-2 text-primary small bg-light border-top">' +
                                    '<span class="spinner-border spinner-border-sm me-1"></span> Memuat data lainnya...' +
                                '</div>'
                            );
                        }
                        if (hasMoreForActiveFilter()) {
                            return (
                                '<div class="text-center py-2 text-muted bg-light border-top" style="font-size: 0.72rem;">' +
                                    '<i class="bi bi-arrow-down-circle me-1"></i> Scroll ke bawah untuk memuat data berikutnya' +
                                '</div>'
                            );
                        }
                        return (
                            '<div class="text-center py-2 text-muted bg-light border-top" style="font-size: 0.72rem;">' +
                                'Semua hasil (' + formatNumber(getFilteredItems().length) + ') telah ditampilkan' +
                            '</div>'
                        );
                    }

                    function renderList(preserveScroll) {
                        $('#stdCountDb').text(formatNumber(dbTotal));
                        $('#stdCountApi').text(formatNumber(apiTotal));
                        $('#stdCountAll').text(formatNumber(dbTotal + apiTotal));

                        var prevScrollTop = preserveScroll ? $list.scrollTop() : 0;
                        var items = getFilteredItems();
                        activeIndex = -1;

                        if (!items.length) {
                            $list.html(
                                '<div class="text-center py-4 px-3 text-muted small">' +
                                    '<i class="bi bi-search d-block fs-5 mb-1"></i>' +
                                    'Tidak ditemukan standar data yang cocok. Anda tetap dapat mengetik manual.' +
                                '</div>'
                            );
                            return;
                        }

                        var html = items.map(buildItemHtml).join('') + renderFooterHtml();
                        $list.html(html);

                        if (preserveScroll) {
                            $list.scrollTop(prevScrollTop);
                        } else {
                            $list.scrollTop(0);
                        }
                    }

                    function selectItem(item) {
                        if (!item) return;
                        $input.val(item.nama_standar || item.konsep || '');
                        $('#kode_standar_data').val(item.kode || '');
                        $('#konsep').val(item.konsep || item.nama_standar || '');
                        $('#definisi').val(item.definisi || '');
                        $('#ukuran').val(item.ukuran || '');
                        $('#satuan').val(item.satuan || '');
                        $('#klasifikasi_penyajian').val(item.klasifikasi || '');

                        var badgeClass = item.source === 'api' ? 'std-ac-badge-api' : 'std-ac-badge-db';
                        var iconClass = item.source === 'api' ? 'bi-cloud-check' : 'bi-hdd-stack';
                        var kodeText = item.kode ? ' &bull; Kode: <code>' + escapeHtml(item.kode) + '</code>' : '';
                        $sourceInfo
                            .html('<span class="' + badgeClass + '"><i class="bi ' + iconClass + '"></i> Terisi dari ' + escapeHtml(item.source_label) + kodeText + '</span>')
                            .show();

                        $clear.show();
                        $dropdown.hide();
                    }

                    function fetchResults(query) {
                        if (activeXhr && activeXhr.readyState !== 4) {
                            activeXhr.abort();
                        }

                        currentQuery = query;
                        currentDbItems = [];
                        currentApiItems = [];
                        dbSeenKeys = {};
                        apiSeenKeys = {};
                        dbPage = 1;
                        apiPage = 1;
                        dbHasMore = false;
                        apiHasMore = false;
                        isLoadingMore = false;

                        $spinner.show();
                        $apiNote.text('Mencari di DB & API...');

                        activeXhr = $.ajax({
                            url: searchUrl,
                            type: 'GET',
                            dataType: 'json',
                            data: { q: query, source: 'all', db_page: 1, api_page: 1 },
                            success: function(res) {
                                appendUnique(currentDbItems, dbSeenKeys, res.db);
                                appendUnique(currentApiItems, apiSeenKeys, res.api);
                                dbTotal = res.db_total || currentDbItems.length;
                                apiTotal = res.api_total || currentApiItems.length;
                                dbHasMore = !!res.db_has_more;
                                apiHasMore = !!res.api_has_more;
                                hasLoadedInitial = true;

                                if (res.api_status === 'ok') {
                                    $apiNote.text('');
                                } else {
                                    $apiNote.html('<span class="text-warning"><i class="bi bi-exclamation-triangle me-1"></i>API SDSN tidak merespons</span>');
                                }

                                renderList(false);
                                $dropdown.show();
                            },
                            error: function(xhr, status) {
                                if (status === 'abort') return;
                                $apiNote.html('<span class="text-danger">Gagal memuat data</span>');
                            },
                            complete: function() {
                                $spinner.hide();
                            }
                        });
                    }

                    function loadMore() {
                        if (isLoadingMore || !hasMoreForActiveFilter()) return;

                        var fetchSource = activeFilter;
                        var nextDbPage = dbPage;
                        var nextApiPage = apiPage;

                        if (activeFilter === 'db') {
                            nextDbPage = dbPage + 1;
                        } else if (activeFilter === 'api') {
                            nextApiPage = apiPage + 1;
                        } else {
                            if (dbHasMore && apiHasMore) {
                                fetchSource = 'all';
                                nextDbPage = dbPage + 1;
                                nextApiPage = apiPage + 1;
                            } else if (dbHasMore) {
                                fetchSource = 'db';
                                nextDbPage = dbPage + 1;
                            } else if (apiHasMore) {
                                fetchSource = 'api';
                                nextApiPage = apiPage + 1;
                            } else {
                                return;
                            }
                        }

                        isLoadingMore = true;
                        renderList(true);

                        activeXhr = $.ajax({
                            url: searchUrl,
                            type: 'GET',
                            dataType: 'json',
                            data: {
                                q: currentQuery,
                                source: fetchSource,
                                db_page: nextDbPage,
                                api_page: nextApiPage
                            },
                            success: function(res) {
                                if (fetchSource === 'all' || fetchSource === 'db') {
                                    dbPage = nextDbPage;
                                    appendUnique(currentDbItems, dbSeenKeys, res.db);
                                    dbHasMore = !!res.db_has_more;
                                }
                                if (fetchSource === 'all' || fetchSource === 'api') {
                                    apiPage = nextApiPage;
                                    appendUnique(currentApiItems, apiSeenKeys, res.api);
                                    apiHasMore = !!res.api_has_more;
                                }
                            },
                            complete: function() {
                                isLoadingMore = false;
                                renderList(true);
                            }
                        });
                    }

                    $list.on('scroll', function() {
                        var el = this;
                        if (el.scrollTop + el.clientHeight >= el.scrollHeight - 70) {
                            loadMore();
                        }
                    });

                    $input.on('focus', function() {
                        if (!hasLoadedInitial) {
                            fetchResults($.trim($input.val()));
                        } else {
                            $dropdown.show();
                        }
                    });

                    $input.on('input', function() {
                        var q = $.trim($input.val());
                        $clear.toggle(q.length > 0);
                        $sourceInfo.hide();
                        clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(function() {
                            fetchResults(q);
                        }, 320);
                    });

                    $input.on('keydown', function(e) {
                        if (!$dropdown.is(':visible')) return;
                        var $items = $list.find('.std-ac-item');
                        if (!$items.length) return;

                        if (e.key === 'ArrowDown') {
                            e.preventDefault();
                            activeIndex = (activeIndex + 1) % $items.length;
                            $items.removeClass('is-active').eq(activeIndex).addClass('is-active')[0].scrollIntoView({ block: 'nearest' });
                        } else if (e.key === 'ArrowUp') {
                            e.preventDefault();
                            activeIndex = (activeIndex - 1 + $items.length) % $items.length;
                            $items.removeClass('is-active').eq(activeIndex).addClass('is-active')[0].scrollIntoView({ block: 'nearest' });
                        } else if (e.key === 'Enter' && activeIndex >= 0) {
                            e.preventDefault();
                            var selected = getFilteredItems()[activeIndex];
                            selectItem(selected);
                        } else if (e.key === 'Escape') {
                            $dropdown.hide();
                        }
                    });

                    $list.on('mousedown', '.std-ac-item', function(e) {
                        e.preventDefault();
                        var idx = parseInt($(this).data('idx'), 10);
                        var selected = getFilteredItems()[idx];
                        selectItem(selected);
                    });

                    $dropdown.on('mousedown', '.std-ac-tab', function(e) {
                        e.preventDefault();
                        activeFilter = $(this).data('filter');
                        $dropdown.find('.std-ac-tab').removeClass('active');
                        $(this).addClass('active');
                        renderList(false);
                    });

                    $clear.on('click', function() {
                        $input.val('').focus();
                        $clear.hide();
                        $sourceInfo.hide();
                        fetchResults('');
                    });

                    $(document).on('mousedown', function(e) {
                        if (!$(e.target).closest('#standarAutocompleteWrapper').length) {
                            $dropdown.hide();
                        }
                    });
                })();

                $("#head-cb").on('click', function() {
                    var isChecked = $("#head-cb").prop('checked');
                    $(".head-bd").prop('checked', isChecked);
                    if (isChecked) {
                        $(".head-bd").each(function() {
                            var value = $(this).val();
                            if (!selectedIds.includes(value)) {
                                selectedIds.push(value);
                            }
                        });
                    } else {
                        selectedIds = [];
                    }
                    $("#btn-simpan").prop('disabled', !isChecked);
                });

                $("#table tbody").on('click', '.head-bd', function() {
                    var value = $(this).val();
                    if ($(this).prop('checked')) {
                        if (!selectedIds.includes(value)) {
                            selectedIds.push(value);
                        }
                    } else {
                        var index = selectedIds.indexOf(value);
                        if (index !== -1) {
                            selectedIds.splice(index, 1);
                        }
                    }
                    $("#btn-simpan").prop('disabled', selectedIds.length === 0);
                });

            });

            function simpanDataTerpilih() {
                $.ajax({
                    url: '{{ route('add.data.tahun.lalu') }}',
                    type: 'POST',
                    data: {
                        ids: selectedIds
                    },
                    success: function(result) {
                        window.location.href = '/data_walidata/draft';
                        Swal.fire({
                            icon: 'success',
                            title: 'Data berhasil ditambahkan',
                            showConfirmButton: false,
                            timer: 3500
                        });
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }
                });
            }
        </script>
    @endpush
    {{-- @push('js')

<script>
    $(document).ready(function() {
    $('table').DataTable({
        "ordering" : false,
    });
    
    $('#opd').on('change', function() {
    var tahun = $(this).val();
    table.column(3).search(tahun).draw();
    });
    });
    $(document).ready(function() {
        $('#btnFilter').click(function() {
            var formData = {
                opd: $('#opd').val(),
            }
            $('#isiTable').empty();
            $.ajax({
                url: '{{route("filter_tahun_lalu")}}',
                type: 'POST',
                data: formData,
                success: function(result) {
                    console.log(result);
                    
                    var no = 1;
                    var first = true;

                    result.data.forEach(function(datas, i) {
                        $('#isiTable').append('<tr><td><input type="checkbox" class="head-bd" value="' + datas.id + '"></td><td>' + no++ + '</td><td>' + datas.nama_data + '</td><td>' + datas.nama_opd + '</td><td>' + datas.jenis_data + '</td><td>' + datas.sumber_data + '</td></tr>');
                    });
                }
            })
        });
    });
</script>
@endpush --}}
@endsection

{{-- @foreach ($data_tahun as $dt)
<tr>
    <td><input type="checkbox" class="head-bd" value="{{$dt->id}}"></td>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $dt->nama_data }}</td>
    <td>{{ $dt->nama_opd }}</td>
    <td>{{ $dt->jenis_data }}</td>

    <td>{{ $dt->sumber_data }}</td>
    <td>{{ $dt->tahun }}</td>
</tr>
@endforeach --}}
