@extends('pages.main.layout')
@section('content')
@include('sweetalert::alert')

<div class="pagetitle">
    <h1>Daftar Infografis</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item">Daftar Infografis</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 mb-2 border-bottom">
                        <div>
                            <h5 class="card-title p-0 mb-0">Daftar Infografis</h5>
                            <small class="text-muted">Total {{ $blogs->count() }} infografis terdaftar</small>
                        </div>
                        <a href="{{ route('infografis.create') }}" class="btn btn-success btn-sm px-3 py-2">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Infografis
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle datatable mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="text-center" style="width: 50px;">No</th>
                                    <th scope="col" style="width: 120px;">Gambar</th>
                                    <th scope="col" style="width: 28%; min-width: 200px;">Judul</th>
                                    <th scope="col" style="min-width: 240px;">Ringkasan Konten</th>
                                    <th scope="col" class="text-center" style="width: 110px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($blogs as $index => $blog)
                                @php
                                    $plainContent = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($blog->content ?? ''))));
                                    $slideCount = $blog->images ? $blog->images->count() : 0;
                                @endphp
                                <tr>
                                    <td class="text-center text-muted small fw-medium">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="position-relative d-inline-block">
                                            @if(!empty($blog->image))
                                                <img class="rounded border shadow-sm"
                                                    style="width: 96px; height: 68px; object-fit: cover;"
                                                    src="{{ Storage::url('public/blogs/') . $blog->image }}"
                                                    alt="{{ $blog->title }}">
                                            @else
                                                <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted small"
                                                    style="width: 96px; height: 68px;">
                                                    <i class="bi bi-image fs-5"></i>
                                                </div>
                                            @endif
                                            @if($slideCount > 0)
                                                <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-1" style="font-size: 0.65rem;">
                                                    +{{ $slideCount }} slide
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark" style="line-height: 1.4;">{{ $blog->title }}</div>
                                        @if($blog->created_at)
                                            <div class="text-muted mt-1" style="font-size: 0.78rem;">
                                                <i class="bi bi-calendar3 me-1"></i>{{ $blog->created_at->format('d M Y') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="small text-secondary" style="line-height: 1.5;">
                                        {{ \Illuminate\Support\Str::limit($plainContent ?: '-', 150) }}
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <a href="{{ route('infografis.edit', ['id' => $blog->id]) }}"
                                                class="btn btn-sm btn-outline-primary" title="Edit Infografis">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form onsubmit="return confirm('Apakah Anda yakin ingin menghapus infografis ini?');"
                                                action="{{ route('infografis.delete', $blog->id) }}" class="d-inline">
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Infografis">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- End Table -->

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
