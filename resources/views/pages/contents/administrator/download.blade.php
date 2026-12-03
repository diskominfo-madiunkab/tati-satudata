@extends('pages.main.layout')
@section('content')
    @include('sweetalert::alert')
    <div class="pagetitle">
        <h1>Upload Download</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item">Daftar File</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Daftar File</h5>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Gagal mengunggah file:</strong>
                                <ul class="mb-0 mt-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @php
                            $panduanPath = public_path('panduan/buku-panduan-portal-satu-data.pdf');
                            $panduanVersion = file_exists($panduanPath) ? filemtime($panduanPath) : time();
                        @endphp

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <button type="button" class="btn btn-md btn-warning" data-bs-toggle="modal"
                                data-bs-target="#basicModal"><i class="bi bi-upload me-1"></i> Upload File / Template</button>
                            <button type="button" class="btn btn-md btn-primary" data-bs-toggle="modal"
                                data-bs-target="#panduanModal"><i class="bi bi-book me-1"></i> Upload Buku Panduan Portal (PDF)</button>
                            <a href="/panduan/buku-panduan-portal-satu-data.pdf?v={{ $panduanVersion }}" target="_blank" class="btn btn-md btn-outline-info">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Lihat Buku Panduan Aktif
                            </a>
                        </div>

                        <!-- Modal Upload Buku Panduan Portal -->
                        <div class="modal fade" id="panduanModal" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title"><i class="bi bi-book me-2"></i>Upload Buku Panduan Portal (PDF)</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="/upload-proses" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="type" value="PANDUAN">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">File Buku Panduan (PDF)</label>
                                                <input type="file" name="document" class="form-control" accept=".pdf" required>
                                                <div class="form-text text-muted">File PDF yang diunggah akan langsung menggantikan Buku Panduan Portal aktif yang diunduh oleh Walidata & Produsen Data.</div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Keterangan / Versi Panduan</label>
                                                <textarea class="form-control" name="keterangan" rows="2" placeholder="Contoh: Buku Panduan Portal Satu Data Tahun 2026" required>Buku Panduan Portal Satu Data</textarea>
                                            </div>
                                            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-cloud-upload me-1"></i> Unggah & Terbitkan Buku Panduan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Table with stripped rows -->
                        <div class="modal fade" id="basicModal" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Upload File / Template</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="/upload-proses" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="input-group mb-3">
                                                <input type="file" name="document" class="form-control"
                                                    aria-label="Recipient's username" aria-describedby="button-addon2"
                                                    required>

                                            </div>
                                            <div class="form-group">
                                                <b>Type</b>
                                                <select id="type" name="type" class="form-select"
                                                    aria-label="Default select example" required>
                                                    <option value="" disabled selected>Pilih</option>
                                                    <option value="DATA">TEMPLATE DATA</option>
                                                    <option value="OPD">TEMPLATE OPD</option>
                                                    <option value="USER">TEMPLATE USER</option>
                                                    <option value="INDIKATOR">TEMPLATE INDIKATOR</option>
                                                    <option value="VARIABEL">TEMPLATE VARIABEL</option>
                                                    <option value="PANDUAN">PANDUAN</option>
                                                    <option value="TEMPLATE BERKAS DATA">TEMPLATE BERKAS DATA</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <b>Keterangan</b>
                                                <textarea class="form-control" name="keterangan" required></textarea>
                                            </div>
                                            <br>
                                            <button class="btn btn-primary float-left" type="submit"
                                                id="button-addon2">Import</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Document</th>
                                    <th scope="col">Keterangan</th>
                                    <th scope="col">Tipe</th>
                                    <th scope="col">Opsi</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                @foreach ($document as $dt)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $dt->document }}</td>
                                        <td>{{ $dt->keterangan }}</td>
                                        <td>{{ $dt->type }}</td>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td>
                                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                                            action="{{ url('/upload-hapus', $dt->id) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"><i
                                                                    class="bi bi-trash"></i></button>
                                                        </form>
                                                    </td>
                                                    <td>
                                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                                            action="{{ url('/download', $dt->id) }}">

                                                            <button type="submit" class="btn btn-sm btn-info"><i
                                                                    class="bi bi-download"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>


                                            </table>
                                        </td>


                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
