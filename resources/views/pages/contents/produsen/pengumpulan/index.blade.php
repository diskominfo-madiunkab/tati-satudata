@extends('pages.main.layout')

@section('content')
@php
$role = auth()->user()->hasAnyRole('produsen') ? 'produsen' : 'walidata';
@endphp

<div class="pagetitle">
    <h1>Daftar Pengumpulan Data</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item">Pengumpulan Data</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            {{-- <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Filter Data</h5>

                </div>
            </div> --}}

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Daftar Pengumpulan Data</h5>


                    @php
                        $isProdusenRole = auth()->user()->hasAnyRole('produsen');
                        $isWalidataPendukung = Auth::user()->role_id == 4;
                        $cntPengumpulan = \App\Models\Data::whereIn('status_id', [\App\Models\Data::STATUS_SETUJU, \App\Models\Data::STATUS_PROSES_PENGUMPULAN, \App\Models\Data::STATUS_SETUJU_STANDART_DATA, \App\Models\Data::STATUS_REVISI_STANDART_DATA, \App\Models\Data::STATUS_PENGAJUAN_STANDART_DATA])
                            ->when($isProdusenRole, fn($q) => $q->where('opd_id', auth()->user()->opd_id))
                            ->when($isWalidataPendukung, fn($q) => $q->where(fn($sub) => $sub->where('opd_id', auth()->user()->opd_id)->orWhere('data_prioritas', 1)))
                            ->count();
                        $cntLengkap = \App\Models\Data::whereIn('status_id', [\App\Models\Data::STATUS_PROSES_VERIFIKASI, \App\Models\Data::STATUS_REVISI, \App\Models\Data::STATUS_SIAP_PUBLIKASI, \App\Models\Data::STATUS_TERPUBLIKASI])
                            ->when($isProdusenRole, fn($q) => $q->where('opd_id', auth()->user()->opd_id))
                            ->when($isWalidataPendukung, fn($q) => $q->where(fn($sub) => $sub->where('opd_id', auth()->user()->opd_id)->orWhere('data_prioritas', 1)))
                            ->count();
                    @endphp
                    <ul class="nav nav-tabs nav-tabs-bordered d-flex text-center" role="tablist">
                        <li class="nav-item flex-fill" role="presentation">
                            <a href="/data_{{$role}}/pengumpulan"
                                class="nav-link w-100 {{$status == 'pengumpulan' ? 'active' : ''}}"
                                id="pengumpulan-tab"><i class="bi bi-folder"></i> Proses Pengumpulan <span class="badge bg-primary ms-1">{{ $cntPengumpulan }}</span></a>
                        </li>

                        <li class="nav-item flex-fill" role="presentation">
                            <a href="/data_{{$role}}/pengumpulan/lengkap"
                                class="nav-link w-100 {{isset($status) && $status == 'lengkap' ? 'active' : ''}}"
                                id="lengkap-tab"><i class="bi bi-check-all"></i> Telah Lengkap <span class="badge bg-success ms-1">{{ $cntLengkap }}</span></a>
                        </li>
                    </ul>

                    <div class="tab-content p-2">
                        <div class="tab-pane active" id="pengumpulan-tab">
                            {{-- @if(!isset($status))
                            <p>Halaman ini berisi daftar data yang telah disetujui dan tahap proses pengumpulan.</p>
                            @else
                            <p>Halaman ini berisi daftar data yang siap untuk diverifikasi.</p>
                            @endif --}}
                            <div class="card">

                                <div class="card-body">
                                    <h5 class="card-title">Filter Data</h5>

                                    <div class="row mb-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <select id="tahun" name="tahun" class="form-select select2"
                                                    aria-label="Default select example">
                                                    @php
                                                    $year = date('Y');
                                                    @endphp
                                                    </option>
                                                    <option value="">Semua Tahun</option>
                                                    @foreach( $tahun as $th)
                                                    {{-- <option value="{{ $th->tahun }}" {{ $th->tahun == $year ?
                                                        'selected'
                                                        : ''}}>{{ $th->tahun }}</option> --}}
                                                    <option value="{{ $th->tahun }}">{{ $th->tahun }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if (Auth::user()->role_id == '2'|| Auth::user()->role_id == '4' ||
                                            Auth::user()->role_id == '5')
                                            <div class="col-md-6">
                                                <select id="opd" name="opd" class="form-select select2"
                                                    aria-label="Default select example">
                                                    {{-- <option value="" disabled selected hidden>Pilih OPD</option>
                                                    --}}
                                                    <option value="">Semua OPD</option>
                                                    @foreach( $opd as $op)
                                                    <option value="{{ $op->id }}">{{ $op->nama_opd }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id='data-kosong' style="display:none;">
                                <p class="alert alert-danger text-center"></p>
                            </div>
                            <div id="div-table" class="table-responsive">
                                <table id="id-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Nama Data</th>
                                            <th scope="col">Jenis</th>
                                            <th scope="col">Tahun</th>
                                            <th scope="col">Produsen Data</th>
                                            <th scope="col">Sumber Referensi</th>
                                            <th scope="col">Progres</th>
                                            <th scope="col"> </th>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="isiTable" style="text-align: left;
                                                                                    vertical-align: top;">

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- @push('js')
<script>
    $(document).ready(function(){
        $(".filter").on('change', function(){
            let tahun = $("#tahun").val()
            let opd = $("#opd").val()
        console.log([tahun,opd])
        })
    })
</script>
@endpush --}}

@push('js')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.css" />
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script>
    $(document).ready(function () {
        $('.select2').select2();
    });
</script>
<script>
    var role = "{{ $role }}";
    var status = '{{ $status }}'; // Mengambil status dari suatu sumber
    function getStatusUrl() {
    var role = "{{ $role }}";
    // console.log(role);
    var status = '{{ $status }}'; // Mengambil status dari suatu sumber
    var url;
    // Cek status dan sesuaikan URL
    if (status === 'lengkap') {
        if(role === 'produsen'){
            url = "{{ route('pengumpulan-lengkap.produsen') }}";
        }else{
            url = "{{ route('pengumpulan-lengkap.wali') }}";
        }
    } else {
        if(role === 'produsen'){
        url = "{{ route('pengumpulan.produsen') }}";
        }else{
        url = "{{ route('pengumpulan.wali') }}";
        }
        
    }
    return url;
    }


    $(document).ready(function() {
    // Function to set filters from local storage
    function setFiltersFromLocalStorage() {
        if (localStorage.getItem('tahun')) {
            $('#tahun').val(localStorage.getItem('tahun')).trigger('change');
        }
        if (localStorage.getItem('opd')) {
            $('#opd').val(localStorage.getItem('opd')).trigger('change');
        }
    }

    // Save filter values to local storage when changed
    $('#tahun').on('change', function() {
        localStorage.setItem('tahun', $(this).val());
    });

    $('#opd').on('change', function() {
        localStorage.setItem('opd', $(this).val());
    });

    // Apply filters from local storage on page load
    setFiltersFromLocalStorage();
    var table = $('#id-table').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": getStatusUrl(),
            "type": "GET",
            "data": function(d) {
                d.opd = $('#opd').val();
                d.tahun = $('#tahun').val();
            },
          "dataSrc": function(response) {
        var tahun = $('#tahun').val();
        if (response.data.length === 0) {
        $('#data-kosong .alert').text('Data Tahun ' + tahun + ' Kosong');
        $('#data-kosong').show();
        } else {
        $('#data-kosong').hide();
        }
        return response.data;
        }
        },
        "columns": [
            { "data": "no" },
            { "data": "nama_data" },
            { "data": "jenis_data" },
            { "data": "tahun" },
            { "data": "opd.nama_opd" }, // Assuming 'opd' is a nested property of your data
            { "data": "sumber_data" },
             { 
                "data": "progress",
                "render": function(progress, type, full, meta) {
                    var progressHTML = '<div class="progress">' +
                        '<div class="progress-bar progress-bar-striped bg-primary progress-bar-animated" ' +
                        ' role="progressbar" style="width: ' + progress + '%" ' +
                        ' aria-valuenow="100" aria-valuemin="0" ' +
                        ' aria-valuemax="100" title="Total: ' + progress + '%">' +
                        '</div>' +
                        '</div>';
                    return progressHTML;
                }
            },
            {
            "data": "prioritas",
            "orderable": false,
            "searchable": false,
            "render": function(progress, type, full, meta) {
            var buttonsHtml = '<div class="d-flex flex-column gap-2">';
                if (full.data_prioritas == null | full.data_prioritas == 0) {
                buttonsHtml += '<i class="bi bi-star"></i>';
                } else{
                buttonsHtml += '<i style="color:orange" class="bi bi-star-fill"></i>';
                }
                buttonsHtml += '</div>';
            
            return buttonsHtml;
            }
            },
            {
            "data": "progress",
            "orderable": false,
            "searchable": false,
            "render": function(progress, type, full, meta) {
            var buttonsHtml = '<div class="d-flex flex-row gap-2">';
            
                if (full.status_id == 10 || full.status_id == 3) {
                buttonsHtml += '<a class="btn btn-outline-primary btn-sm btn-block" style="width: 100px;" href="/data_' + role + '/pengumpulan/' + full.id + '/data">';
                    buttonsHtml += '<i class="bi bi-files"></i>';
            
                    if (role == 'produsen' && (full.status_id != 1 || full.status_id != 3 || full.status_id != 4)) {
                    buttonsHtml += ' Input Berkas</a>';
                } else if (role == 'produsen') {
                buttonsHtml += ' View Berkas</a>';
                } else {
                buttonsHtml += ' Berkas</a>';
                }
            
                // buttonsHtml += '<a class="btn btn-outline-primary btn-sm" href="/data_' + role + '/pengumpulan/' + full.id + '/standar">';
                //     buttonsHtml += '<i class="bi bi-sim-fill"></i> Standar Data</a>';
                buttonsHtml += '<a class="btn btn-outline-success btn-sm btn-block" style="width: 100px;" href="/data_' + role + '/pengumpulan/' + full.id + '/' + full.jenis_data.toLowerCase() + '">';
                    buttonsHtml += '<i class="bi bi-bar-chart"></i> Metadata ' + full.jenis_data + '</a>';
            
                if (role == 'produsen' && progress >= 60 && (full.status_id == 3 || full.status_id == 10 ||
                full.status_id == 4)) {
                buttonsHtml += '<a class="btn btn-verify btn-outline-success btn-block" style="width: 100px;" href="/data_produsen/pengumpulan/' + full.id + '/verifikasi">';
                    buttonsHtml += '<i class="bi bi-check"></i> Siap Verifikasi</a>';
                }
                } else {
                // buttonsHtml += '<a class="btn btn-outline-primary btn-sm" href="/data_' + role + '/pengumpulan/' + full.id + '/data">';
                //     buttonsHtml += '<i class="bi bi-cloud-upload"></i> Upload Berkas</a>';
               buttonsHtml += '<a class="btn btn-outline-primary btn-sm btn-block" style="width: 100px;" href="/data_' + role + '/detail-data/' + full.id + '">'; 
                buttonsHtml +='<i class="bi bi-eye"></i> Detail Data</a>' ;
                }
            
                buttonsHtml += '</div>';
            
            return buttonsHtml;
            }
            }
        ]
    });

    // Event untuk filter ketika nilai opd atau tahun berubah
    $('#opd, #tahun').change(function() {
        table.draw();
    });

    $(document).ready(function() {
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-danger'
        },
        buttonsStyling: false
    });

    // Menambahkan event listener pada tombol verifikasi di luar tabel
    $(document).on('click', 'a.btn-verify', function (e) {
        e.preventDefault();
        let url = $(this).attr('href');

        swalWithBootstrapButtons.fire({
            title: 'Apakah Anda yakin?',
            text: 'Pastikan semua metadata sudah terisi lengkap sebelum memasuki proses verifikasi!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ajukan Verifikasi!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{csrf_token()}}'
                    },
                    success: function(response) {
                        Swal.fire(response.ok ? 'Sukses' : 'Gagal', response.message, response.ok ? 'success' : 'error')
                        .then(() => {
                            // Refresh halaman setelah berhasil
                            if (response.ok) {
                                window.location.reload();
                            }
                        });
                    },
                    error: function() {
                        Swal.fire('Error', 'Terjadi galat saat memproses permintaan', 'error');
                    }
                });
            }
        });
    });
});

});

    

</script>
@endpush

@push('js')
<script>
    $(document).ready( function () {
        $('#btnFilter').click(function(){
            var status = '{{ $status }}';
            var role = '{{ $role }}';
            var STATUS_SETUJU = '{{\App\Models\Data::STATUS_SETUJU}}';
            var STATUS_PROSES_PENGUMPULAN = '{{\App\Models\Data::STATUS_PROSES_PENGUMPULAN}}';
            var STATUS_REVISI = '{{\App\Models\Data::STATUS_REVISI}}';
            
            var formData = {
                tahun : $('#tahun').val(),
                status : status,
                role : role,
                opd : $('#opd').val(),
            }
            if (role == 'produsen') {
                url = '{{route("filter_pengumpulan")}}'
            } else if (role == 'walidata'){
                url = '{{route("filter_pengumpulan_walidata")}}'
            }
            console.log(status);
            console.log(role);
            console.log(STATUS_PROSES_PENGUMPULAN);
            console.log(STATUS_REVISI);
            console.log(STATUS_SETUJU);
            console.log(formData);
            var divviewdata = document.getElementById('div-table');
            var divdatakosong = document.getElementById('data-kosong');
            divviewdata.style.display = 'block';
            divdatakosong.style.display = 'none';
            $('#isiTable').empty();
            $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
            });
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                success: function success(result) {
                    console.log(result);
                    $('#isiTable').empty();
                    
                    var no = 1;
                    var first = true;
                    result.data.forEach(function(datas, i) {
                        if(datas.standar == null){
                        var standar = 0;
                        }else{
                        var standar = 0;
                        for(var key in datas.standar){
                        standar++;
                        }
                        }

                        if(datas.indikator == null){
                            var indikator = 0
                        }else{
                           var indikator = 0;
                           for(var key in datas.indikator){
                                indikator++;
                           }
                        }
                        if(datas.variabel == null){
                        var variabel = 0;
                        }else{
                        var variabel = 0;
                        for(var key in datas.variabel){
                        variabel++;
                        }
                        }

                        if(datas.berkas == null){
                        var berkas = 0;
                        }else{
                        var berkas = 0;
                        for(var key in datas.berkas){
                        berkas++;
                        }
                        } 
                        var progress = datas.progress;
                        var progress_bar = 0;

                        progress = progress != 0 ? progress : 0;
                        
                        if (progress >= 100) {
                         progress_bar = Math.min(100, progress);
                        }
                        
                        if (standar != 0) {
                        progress += 15;
                        }
                        
                        if (indikator !=0  && variabel == 0) {
                        progress += 25;
                        }
                        
                        if (indikator == 0 && variabel != 0) {
                        progress += 25;
                        }
                        
                        if (berkas != 0) {
                        progress += 50;
                        }
                        
                         progress_bar = Math.min(100, progress);
                         console.log([progress_bar]);

                        // var statusId = '';
                        // if (datas.status_id == STATUS_SETUJU) {
                        //     statusId = 'Proses Pengumpulan';
                        // } else {
                        //     statusId = 'Telah Lengkap';
                        // }


                        var classProgress = '<div class="progress"> <div class="progress-bar progress-bar-striped bg-primary progress-bar-animated" role="progressbar" style="width:'+progress_bar+'%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" title="Total:'+progress_bar+'%"></div> </div>';

                        var tableRow = '<tr>' +
                            '<td>' + (i + 1) + '</td>' +
                            '<td>' + datas.nama_data + '</td>' +
                            '<td>' + datas.jenis_data + '</td>' +
                            '<td>' + datas.tahun + '</td>' +
                            '<td>' + datas.opd.nama_opd + '</td>' +
                            '<td>' + datas.sumber_data + '</td>' +
                            '<td>' + classProgress +'</td>';
                        tableRow += '<td>';
                        if (datas.status_id == STATUS_SETUJU || datas.status_id == STATUS_PROSES_PENGUMPULAN){
                            tableRow += '<div class="d-flex flex-column gap-2">' +
                            '<a class="btn btn-outline-primary btn-sm" href="/data_' + role + '/pengumpulan/' + datas.id + '/data"><i class="bi bi-cloud-upload"></i>';
                                if(role == 'produsen' || datas.status_id != STATUS_SETUJU || datas.status_id != STATUS_PROSES_PENGUMPULAN || datas.status_id != STATUS_REVISI){
                                    tableRow += 'Input Data';
                                }else{
                                    tableRow += 'Detail Data';
                                }
                               tableRow += '</a>' +
                            '<a class="btn btn-outline-primary btn-sm" href="/data_' + role + '/pengumpulan/' + datas.id + '/standar"><i class="bi bi-sim-fill"></i> Standar Data</a>' +
                            '<a class="btn btn-outline-success btn-sm" href="/data_' + role + '/pengumpulan/' + datas.id + '/' + datas.jenis_data.toLowerCase() + '"><i class="bi bi-bar-chart"></i> Metadata ' + datas.jenis_data + '</a>';
                              if (typeof status !== 'undefined' && role == 'produsen' && progress_bar >= 60 && (datas.status_id ==
                            STATUS_PROSES_PENGUMPULAN || datas.status_id == STATUS_SETUJU || datas.status_id == STATUS_REVISI)){
                            tableRow += '<a class="btn btn-verify btn-outline-success" href="/data_produsen/pengumpulan/' + datas.id + '/verifikasi">Siap Verifikasi<i class="bi bi-check"></i></a>';
                            }
                            tableRow += '</div>';
                        }else{
                            tableRow += '<div class="d-flex flex-column gap-2">' + 
                                '<a class="btn btn-outline-primary btn-sm" href="/data_' + role + '/pengumpulan/' + datas.id + '/data"><i class="bi bi-cloud-upload"></i> Upload Berkas</a>' +
                            '<a class="btn btn-outline-primary btn-sm" href="/data_' + role + '/detail-data/' + datas.id + '"><i class="bi bi-eye"></i> Detail</a>';
                        }
                        tableRow += 
                            '</td>' +
                            '</tr>';
                               

                        $('#isiTable').append(tableRow);
                    });
                }
            })
        }
        );
        
        $('#searchInput').keyup(function() {
        var searchValue = $(this).val().toLowerCase();
        filterTable(searchValue);
        });
        
        function filterTable(value) {
        $('#isiTable tr').filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
        }
        
        
        $('#searchInput').keyup(function() {
        var searchValue = $(this).val().toLowerCase();
        filterTable(searchValue);
        // Also, add the following lines to send the search query to the server
        var status = '{{ $status }}';
        var role = '{{ $role }}';
        var STATUS_SETUJU = '{{\App\Models\Data::STATUS_SETUJU}}';
        var STATUS_PROSES_PENGUMPULAN = '{{\App\Models\Data::STATUS_PROSES_PENGUMPULAN}}';
        var STATUS_REVISI = '{{\App\Models\Data::STATUS_REVISI}}';
        
        var formData = {
        tahun : $('#tahun').val(),
        status : status,
        role : role,
        opd : $('#opd').val(),
        searchQuery: searchValue
        }
        if (role == 'produsen') {
        url = '{{ route("search_data_produsen") }}'
        } else if (role == 'walidata'){
        url = '{{ route("search_data") }}'
        }
        console.log(status);
        console.log(role);
        console.log(STATUS_PROSES_PENGUMPULAN);
        console.log(STATUS_REVISI);
        console.log(STATUS_SETUJU);
        console.log(formData);
        var divviewdata = document.getElementById('div-table');
        var divdatakosong = document.getElementById('data-kosong');
        divviewdata.style.display = 'block';
        divdatakosong.style.display = 'none';
        $('#isiTable').empty();
        $.ajaxSetup({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
        });
        $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        success: function success(result) {
        $('#isiTable').empty();
        console.log(result);
        
        
        var no = 1;
        var first = true;
        result.data.forEach(function(datas, i) {
        if(datas.standar == null){
        var standar = 0;
        }else{
        var standar = 0;
        for(var key in datas.standar){
        standar++;
        }
        }
        
        if(datas.indikator == null){
        var indikator = 0
        }else{
        var indikator = 0;
        for(var key in datas.indikator){
        indikator++;
        }
        }
        if(datas.variabel == null){
        var variabel = 0;
        }else{
        var variabel = 0;
        for(var key in datas.variabel){
        variabel++;
        }
        }
        
        if(datas.berkas == null){
        var berkas = 0;
        }else{
        var berkas = 0;
        for(var key in datas.berkas){
        berkas++;
        }
        }
        var progress = datas.progress;
        var progress_bar = 0;
        
        progress = progress != 0 ? progress : 0;
        
        if (progress >= 100) {
        progress_bar = Math.min(100, progress);
        }
        
        if (standar != 0) {
        progress += 15;
        }
        
        if (indikator !=0 && variabel == 0) {
        progress += 25;
        }
        
        if (indikator == 0 && variabel != 0) {
        progress += 25;
        }
        
        if (berkas != 0) {
        progress += 50;
        }
        
        progress_bar = Math.min(100, progress);
        console.log([progress_bar]);
        
        // var statusId = '';
        // if (datas.status_id == STATUS_SETUJU) {
        // statusId = 'Proses Pengumpulan';
        // } else {
        // statusId = 'Telah Lengkap';
        // }
        
        
        var classProgress = '<div class="progress"> <div class="progress-bar progress-bar-striped bg-primary progress-bar-animated" role="progressbar" style="width:'+progress_bar+'%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" title="Total:'+progress_bar+'%"></div></div>';
        
        var tableRow = '<tr>' +
            '<td>' + (i + 1) + '</td>' +
            '<td>' + datas.nama_data + '</td>' +
            '<td>' + datas.jenis_data + '</td>' +
            '<td>' + datas.tahun + '</td>' +
            '<td>' + datas.opd.nama_opd + '</td>' +
            '<td>' + datas.sumber_data + '</td>' +
            '<td>' + classProgress +'</td>';
            tableRow += '<td>';
                if (datas.status_id == STATUS_SETUJU || datas.status_id == STATUS_PROSES_PENGUMPULAN){
                tableRow += '<div class="d-flex flex-column gap-2">' +
                    '<a class="btn btn-outline-primary btn-sm" href="/data_' + role + '/pengumpulan/' + datas.id + '/data"><i class="bi bi-cloud-upload"></i>';
                        if(role == 'produsen' || datas.status_id != STATUS_SETUJU || datas.status_id !=
                        STATUS_PROSES_PENGUMPULAN || datas.status_id != STATUS_REVISI){
                        tableRow += 'Input Data';
                        }else{
                        tableRow += 'Detail Data';
                        }
                        tableRow += '</a>' +
                    '<a class="btn btn-outline-primary btn-sm" href="/data_' + role + '/pengumpulan/' + datas.id + '/standar"><i class="bi bi-sim-fill"></i> Standar Data</a>' +
                    '<a class="btn btn-outline-success btn-sm" href="/data_' + role + '/pengumpulan/' + datas.id + '/' + datas.jenis_data.toLowerCase() + '"><i class="bi bi-bar-chart"></i> Metadata ' + datas.jenis_data + '</a>';
                    if (typeof status !== 'undefined' && role == 'produsen' && progress_bar >= 60 && (datas.status_id ==
                    STATUS_PROSES_PENGUMPULAN || datas.status_id == STATUS_SETUJU || datas.status_id == STATUS_REVISI)){
                    tableRow += '<a class="btn btn-verify btn-outline-success" href="/data_produsen/pengumpulan/' + datas.id + '/verifikasi">Siap Verifikasi<i class="bi bi-check"></i></a>';
                    }
                    tableRow += '</div>';
                }else{
                tableRow += '<div class="d-flex flex-column gap-2">' +
                    '<a class="btn btn-outline-primary btn-sm" href="/data_' + role + '/pengumpulan/' + datas.id + '/data"><i class="bi bi-cloud-upload"></i> Upload Berkas</a>' +
                    '<a class="btn btn-outline-primary btn-sm" href="/data_' + role + '/detail-data/' + datas.id + '"><i class="bi bi-eye"></i> Detail</a>';
                    }
                    tableRow +=
                    '</td>' +
            '</tr>';
        
        
        $('#isiTable').append(tableRow);
        });
        }
        })
        
        });
    });
</script>
@endpush
@endsection


@push('js')

@endpush