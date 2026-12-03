@extends('pages.main.layout')
@section('content')
    @include('sweetalert::alert')
    @php
        $isIpSource = ($source ?? 'sipd') === 'ip';
        $headingLabel = $pageLabel ?? ($isIpSource ? 'Tambah Data dari Kode Referensi IP' : 'Tambah Data dari E-Walidata');
    @endphp

    <div class="pagetitle">
        <h1>{{ $headingLabel }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('data_walidata.create') }}">Daftar Data</a></li>
                <li class="breadcrumb-item active">{{ $headingLabel }}</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 mb-3 border-bottom">
                            <div>
                                <h5 class="card-title p-0 mb-1">{{ $headingLabel }}</h5>
                                @if ($isIpSource)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        <i class="bi bi-bookmark-check me-1"></i> Referensi Indikator Pembangunan (Bappenas / data.go.id)
                                        @if (!empty($kodeindikator))
                                            &bull; Kode: <span class="font-monospace">{{ $kodeindikator }}</span>
                                        @endif
                                    </span>
                                @else
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                        <i class="bi bi-cloud-check me-1"></i> Referensi E-Walidata SIPD
                                        @if (!empty($kodeindikator))
                                            &bull; Kode: <span class="font-monospace">{{ $kodeindikator }}</span>
                                        @endif
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('data_walidata.create') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>

                        <form
                            @if (Auth::user()->role_id == '1') action="/data_administrator/store"
                            @elseif(Auth::user()->role_id == '2') action="/data_walidata/store"
                            @elseif(Auth::user()->role_id == '3') action="/data_produsen/store"
                            @else action="/data_walidata/store" @endif
                            method="POST">
                            @csrf
                            <input id="kodeindikator" name="kodeindikator" type="hidden" value="{{ $kodeindikator }}">
                            <input id="is_from_walidata" name="is_from_walidata" type="hidden" value="1">

                            <!-- Group 1: Kodifikasi & Identitas Data -->
                            <h6 class="fw-bold text-primary mt-2 mb-3 border-bottom pb-2">
                                <i class="bi bi-tag-fill me-1"></i> Kodifikasi &amp; Identitas Data
                            </h6>

                            <div class="row mb-3">
                                <label for="kode_ddd" class="col-sm-3 col-form-label">Kode Daftar Data Daerah (Kode DDD)</label>
                                <div class="col-sm-9">
                                    <input id="kode_ddd" name="kode_ddd" type="text" class="form-control"
                                        placeholder="Contoh: 3519.01.001 (Primary Key Daerah)">
                                    <small class="text-muted">Kode yang selama ini digunakan oleh Daerah dan/atau diatur oleh Kemendagri.</small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kode_ddp" class="col-sm-3 col-form-label">Kode Daftar Data Pusat (Kode DDP)</label>
                                <div class="col-sm-9">
                                    <input id="kode_ddp" name="kode_ddp" type="text" class="form-control font-monospace"
                                        value="{{ $kodeindikator }}"
                                        placeholder="Contoh: 06.01.001 (06.01: Kode RAD Level 2, 001: No. Urut)">
                                    @if ($isIpSource && !empty($kodeindikator))
                                        <small class="text-muted">Terisi otomatis dari Kode Indikator Pembangunan (Bappenas).</small>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="nama_data" class="col-sm-3 col-form-label">Nama Data <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input id="nama_data" name="nama_data" type="text" class="form-control"
                                        value="{{ $uraian_indikator }}" required
                                        placeholder="Nama Data (gunakan huruf, angka, spasi, tanda baca standar)">
                                    <small class="text-muted">Karakter khusus yang berpotensi merusak sistem akan disanitasi secara otomatis.</small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="opd_id" class="col-sm-3 col-form-label">Produsen Data (PIC) <span class="text-danger">*</span></label>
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
                            <h6 class="fw-bold text-primary mt-4 mb-3 border-bottom pb-2">
                                <i class="bi bi-diagram-3-fill me-1"></i> Klasifikasi &amp; Standar Data
                            </h6>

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
                                <label for="jenis_data" class="col-sm-3 col-form-label">Jenis Data <span class="text-danger">*</span></label>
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
                                    <input id="nama_standar" name="nama_standar" type="text" class="form-control"
                                        value="{{ $isIpSource ? $uraian_indikator : '' }}"
                                        placeholder="Nama Standar Data (opsional)">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="kode_standar_data" class="col-sm-3 col-form-label">Kode Standar Data</label>
                                <div class="col-sm-9">
                                    <input id="kode_standar_data" name="kode_standar_data" type="text" class="form-control font-monospace"
                                        value="{{ $isIpSource ? $kodeindikator : '' }}"
                                        placeholder="Kode Standar Data (opsional)">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="konsep" class="col-sm-3 col-form-label">Konsep <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <textarea id="konsep" name="konsep" class="form-control" rows="2" required
                                        placeholder="Ide yang mendasari Data dan tujuan Data tersebut diproduksi">{{ $uraian_indikator }}</textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="definisi" class="col-sm-3 col-form-label">Definisi <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <textarea id="definisi" name="definisi" class="form-control" rows="3" required
                                        placeholder="Batasan dan pengertian mengenai Data agar memiliki pemahaman yang seragam">{{ $definisi_prefill ?? '' }}</textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="ukuran" class="col-sm-3 col-form-label">Ukuran <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input id="ukuran" name="ukuran" type="text" class="form-control" required
                                        placeholder="Contoh: Jumlah, Rasio, Persentase, Rata-rata">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="satuan" class="col-sm-3 col-form-label">Satuan <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input id="satuan" name="satuan" type="text" class="form-control"
                                        value="{{ $satuan_prefill ?? '' }}" required
                                        placeholder="Contoh: Orang, Unit, Persen, Jiwa, Ha, Dokumen">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="klasifikasi_penyajian" class="col-sm-3 col-form-label">Klasifikasi Penyajian <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input id="klasifikasi_penyajian" name="klasifikasi_penyajian" type="text" class="form-control"
                                        value="{{ $klasifikasi_prefill ?? '' }}" required
                                        placeholder="Contoh: Menurut Kelompok Umur, Jenis Kelamin, Wilayah">
                                </div>
                            </div>

                            <!-- Group 3: Periode, Referensi & Wilayah -->
                            <h6 class="fw-bold text-primary mt-4 mb-3 border-bottom pb-2">
                                <i class="bi bi-clock-history me-1"></i> Periode, Referensi &amp; Wilayah
                            </h6>

                            <div class="row mb-3">
                                <label for="sumber_referensi" class="col-sm-3 col-form-label">Sumber Referensi <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <select id="sumber_referensi" style="width: 100%" name="sumber_referensi[]" class="form-select select2" multiple required>
                                        @if ($isIpSource)
                                            <option value="Kode Referensi IP (Bappenas)" selected>Kode Referensi IP (Bappenas)</option>
                                        @endif
                                        @foreach ($sumber as $sd)
                                            <option value="{{ $sd->sumber_data }}"
                                                {{ (!$isIpSource && $sd->sumber_data == 'Data Provinsi') ? 'selected' : '' }}>
                                                {{ $sd->sumber_data }}
                                            </option>
                                        @endforeach
                                        <option value="RPJMD">RPJMD</option>
                                        <option value="Renstra">Renstra</option>
                                        <option value="SDGs">SDGs</option>
                                        <option value="SPM">SPM</option>
                                        <option value="Data Provinsi">Data Provinsi</option>
                                    </select>
                                    <small class="text-muted">Dapat memilih lebih dari 1 sumber referensi.</small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="jadwal_pemutakhiran" class="col-sm-3 col-form-label">Jadwal Pemutakhiran / Periode Data <span class="text-danger">*</span></label>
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
                                            <option value="{{ $rad }}" {{ ($kategori_rad_prefill ?? '') === $rad ? 'selected' : '' }}>{{ $rad }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="level_data" class="col-sm-3 col-form-label">Level Data <span class="text-danger">*</span></label>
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
                                <label for="tahun" class="col-sm-3 col-form-label">Tahun Data <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <select id="tahun" style="width: 100%" name="tahun" class="form-select select2" required>
                                        @foreach ($tahun as $th)
                                            <option value="{{ $th->tahun }}"
                                                {{ ($th->tahun == ($tahun_sipd ?: date('Y'))) ? 'selected' : '' }}>
                                                {{ $th->tahun }}
                                            </option>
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
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-save me-1"></i> SIMPAN PERENCANAAN DATA
                                    </button>
                                    <a href="{{ route('data_walidata.create') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('js')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
        <script>
            $(document).ready(function() {
                $('.select2').select2();
            });
        </script>
    @endpush
@endsection
