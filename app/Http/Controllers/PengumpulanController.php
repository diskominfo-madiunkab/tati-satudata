<?php

namespace App\Http\Controllers;

use App\Exports\DataExport;
use App\Imports\MetadataIndikatorImport;
use App\Imports\MetadataVariabelImport;
use App\Models\Berkas;
use App\Models\Data;
use App\Models\Document;
use App\Models\GrafikData;
use App\Models\MasterTahun;
use App\Models\Opd;
use App\Models\StandarData;
use App\Models\Verifikasi;
use App\Models\VisualData;
use App\Models\VisualHeader;
use App\Models\VisualIsi;
use App\Models\VisualTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravolt\Indonesia\Models\Province;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class PengumpulanController extends Controller
{
    public function storeDataByFilter(Request $request)
    {
        // dd($request);
        // dd($request->all());
        $id_data = $request->input('id_data');
        $id_table = $request->input('id_table');
        $selectedAxisX = $request->input('axis_x');
        $selectedAxisY = $request->input('axis_y');
        $selectedCategory = $request->input('kategori');

        // foreach ($id_table as $k => $v_table) {
        $grafik = GrafikData::where('id_table', $id_table)->first();

        if ($grafik) {
            // dd('atas');
            $grafik->update([
                'id_data' => $id_data,
                // 'id_table' => $v_table,
                'axis_x' => $selectedAxisX,
                'axis_y' => $selectedAxisY,
                'kategori' => $selectedCategory,
            ]);
        } else {
            // dd('bawah');
            $grafik = GrafikData::create([
                'id_data' => $id_data,
                'id_table' => $id_table,
                'axis_x' => $selectedAxisX,
                'axis_y' => $selectedAxisY,
                'kategori' => $selectedCategory,
            ]);
        }
        // }
        // return redirect()->route('pengumpulan.visual.grafik', ['id' => $id_data])->with('success', 'Form submitted successfully!');
        return redirect()->back()->with('active_tab', 'grafik');
    }

    public function pengumpulan(Request $request)
    {
        $year = date('Y');
        // $year = '2022';
        $data = Data::whereIn('status_id', [Data::STATUS_SETUJU, Data::STATUS_PROSES_PENGUMPULAN, Data::STATUS_SETUJU_STANDART_DATA, Data::STATUS_REVISI_STANDART_DATA, Data::STATUS_PENGAJUAN_STANDART_DATA])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->with(['opd', 'status', 'berkas', 'indikator', 'variabel', 'standar', 'kegiatan'])
            ->where('tahun', $year)
            ->latest()
            ->get();
        $status = 'pengumpulan';
        // dd($data);
        // $opd = Opd::all();
        $opdsQuery = Opd::select('id', 'nama_opd')
            ->whereNotIn('nama_opd', ['Adminstrator', 'Administrator', 'TATI']);
        $opd = $opdsQuery->get();
        $tahun = MasterTahun::where('is_active', 1)->get();

        if ($request->ajax()) {
            // dd($request->all());
            $query =
                Data::whereIn('status_id', [Data::STATUS_SETUJU, Data::STATUS_PROSES_PENGUMPULAN, Data::STATUS_SETUJU_STANDART_DATA, Data::STATUS_REVISI_STANDART_DATA, Data::STATUS_PENGAJUAN_STANDART_DATA])
                ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
                ->with(['opd', 'status', 'berkas', 'indikator', 'variabel', 'standar', 'kegiatan']);
            if (Auth::user()->role_id == 4) {
                $query->where(function ($q) {
                    $q->where('data.opd_id', auth()->user()->opd_id)
                        ->orWhere('data_prioritas', 1);
                });
            }
            // ->latest();
            // dd($query->get());

            // if (
            //     $request->opd != null && $request->tahun != null
            // ) {
            //     $query->where('opd_id', $request->opd)->where('tahun', $request->tahun);
            // } elseif ($request->opd == null && $request->tahun != null) {
            //     $query->where('tahun', $request->tahun);
            // }
            if ($request->tahun != null) {
                $query->where('tahun', $request->tahun);
            }

            if ($request->opd) {
                $query->where('opd_id', $request->opd);
            }


            $data = $query->orderBy(
                'tahun',
                'DESC'
            )->get()->map(function ($item) {
                $item->progress = $item->calculateProgress();

                // Menambahkan nilai progress ke setiap item
                return $item;
            });

            // data
            // Tambahkan nomor urut secara manual pada setiap baris data
            $no = 1;
            foreach ($data as $row) {
                $row->no = $no++;
            }
            // dd($data);

            return DataTables::of($data)
                ->addColumn('status', function ($row) {
                    // Tambahkan aksi di sini jika diperlukan
                })
                ->addColumn('action', function ($row) {
                    // Tambahkan aksi di sini jika diperlukan
                })
                ->make(true);
        }

        return view('pages.contents.produsen.pengumpulan.index', compact('data', 'opd', 'tahun', 'status'));
    }

    public function pengumpulan_lengkap(Request $request)
    {
        $year = date('Y');
        // $year = '2022';
        $data = Cache::remember('data:pengumpulan:lengkap:' . auth()->user()->opd_id, 30, fn() => Data::whereIn('status_id', [Data::STATUS_PROSES_VERIFIKASI, Data::STATUS_REVISI, Data::STATUS_SIAP_PUBLIKASI, Data::STATUS_TERPUBLIKASI])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->with(['opd', 'status', 'berkas', 'indikator', 'variabel', 'standar', 'kegiatan'])
            ->where('tahun', $year)
            ->latest()
            ->get());
        // dd($data);
        $status = 'lengkap';
        // $opd = Opd::all();
        $opdsQuery = Opd::select('id', 'nama_opd')
            ->whereNotIn('nama_opd', ['Adminstrator', 'Administrator', 'TATI']);
        $opd = $opdsQuery->get();
        $tahun = MasterTahun::where('is_active', 1)->get();
        if ($request->ajax()) {
            // dd($request->all());
            $query =
                Data::whereIn('status_id', [Data::STATUS_PROSES_VERIFIKASI, Data::STATUS_REVISI, Data::STATUS_SIAP_PUBLIKASI, Data::STATUS_TERPUBLIKASI])
                ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
                ->with(['opd', 'status', 'berkas', 'indikator', 'variabel', 'standar', 'kegiatan']);
            if (Auth::user()->role_id == 4) {
                $query->where(function ($q) {
                    $q->where('data.opd_id', auth()->user()->opd_id)
                        ->orWhere('data_prioritas', 1);
                });
            }
            // ->latest();
            // dd($query->get());
            if ($request->tahun != null) {
                $query->where('tahun', $request->tahun);
            }

            if ($request->opd) {
                $query->where('opd_id', $request->opd);
            }
            // if (
            //     $request->opd != null && $request->tahun != null
            // ) {
            //     $query->where('opd_id', $request->opd)->where('tahun', $request->tahun);
            // } elseif ($request->opd == null && $request->tahun != null) {
            //     $query->where('tahun', $request->tahun);
            // }


            $data = $query->orderBy(
                'tahun',
                'DESC'
            )->get()->map(function ($item) {
                $item->progress = $item->calculateProgress();

                // Menambahkan nilai progress ke setiap item
                return $item;
            });

            // Tambahkan nomor urut secara manual pada setiap baris data
            $no = 1;
            foreach ($data as $row) {
                $row->no = $no++;
            }
            // dd($data);

            return DataTables::of($data)
                ->addColumn('status', function ($row) {
                    // Tambahkan aksi di sini jika diperlukan
                })
                ->addColumn('action', function ($row) {
                    // Tambahkan aksi di sini jika diperlukan
                })
                ->make(true);
        }
        return view('pages.contents.produsen.pengumpulan.index', compact('data', 'status', 'opd', 'tahun'));
    }

    public function filter_pengumpulan(Request $request)
    {
        // dd($request->all());
        $status = $request->status;
        if ($status == 'pengumpulan') {
            $year = $request->tahun;
            $opd = $request->opd;
            $data = Data::whereIn('status_id', [Data::STATUS_SETUJU, Data::STATUS_PROSES_PENGUMPULAN, Data::STATUS_SETUJU_STANDART_DATA, Data::STATUS_REVISI_STANDART_DATA, Data::STATUS_PENGAJUAN_STANDART_DATA])
                ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
                ->with(['opd', 'status', 'berkas', 'indikator', 'variabel', 'standar', 'kegiatan'])
                ->latest();

            if (!empty($year) && empty($opd)) {
                $data = $data->where('tahun', $year);
            } elseif (empty($year) && !empty($opd)) {
                $data = $data->where('opd_id',  $opd);
            } elseif (!empty($year) && !empty($opd)) {
                $data = $data->where('tahun', $year)->where('opd_id',  $opd);
            }

            return response()->json(array(
                "success" => true,
                "data" => $data->get()
            ));
        } elseif ($status == 'lengkap') {
            $year = $request->tahun;
            $opd = $request->opd;
            $data = Data::whereIn('status_id', [Data::STATUS_PROSES_VERIFIKASI, Data::STATUS_REVISI, Data::STATUS_SIAP_PUBLIKASI, Data::STATUS_TERPUBLIKASI])
                ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
                ->with(['opd', 'status', 'berkas', 'indikator', 'variabel', 'standar', 'kegiatan'])
                ->latest();

            if (!empty($year) && empty($opd)) {
                $data = $data->where('tahun', $year);
            } elseif (empty($year) && !empty($opd)) {
                $data = $data->where('opd_id',  $opd);
            } elseif (!empty($year) && !empty($opd)) {
                $data = $data->where('tahun', $year)->where('opd_id',  $opd);
            }

            return response()->json(array(
                "success" => true,
                "data" => $data->get()
            ));
        }
    }

    public function detailData($id)
    {
        // dd('sadas');

        // $get_visual_data = VisualData::all();
        $get_visual_data = VisualTable::where('id_data', $id)->get();
        $get_berkas = Berkas::where('data_id', $id)->get();
        // dd($get_visual_data);

        // Mengambil data tabel berdasarkan nama
        $namaTabels = VisualTable::where('id_data', $id)->get();
        // dd($namaTabels);
        $tables = []; // Initialize an empty array
        $headers = []; // Initialize an empty array
        $rows = []; // Initialize an empty array
        $data = Data::with([
            'opd',
            'berkas'
        ])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->findOrFail($id);

        // dd($data->berkas);
        if ($data->berkas != null) {
            if ($namaTabels->isNotEmpty()) {
                foreach ($namaTabels as $namaTabel) {
                    // dd($namaTabel);
                    $namaTabel = VisualTable::where('id', $namaTabel->id)->where('id_data', $id)->first();

                    if ($namaTabel) {
                        // Mengambil data header terurut berdasarkan urutan menyamping
                        $headers = VisualHeader::where('id_namatabel', $namaTabel->id)
                            ->orderBy('urutan_menyamping')
                            ->get();

                        // Mengambil data isi terurut berdasarkan urutan kebawah
                        $rows = VisualIsi::where('id_namatabel', $namaTabel->id)
                            ->orderBy('urutan_kebawah')
                            ->get()
                            ->groupBy('urutan_kebawah');


                        // Mengambil data isi terurut berdasarkan urutan kebawah
                        $rows_grafik = VisualIsi::where('id_namatabel', $namaTabel->id)
                            ->orderBy('id_header')
                            ->get()
                            ->groupBy('id_header');

                        $tables[] = [
                            'table' => $namaTabel,
                            'headers' => $headers,
                            'rows_grafik' => $rows_grafik,
                            'rows' => $rows
                        ];
                        // break;
                    }
                }
            }
        }
        // dd($data->berkas, $tables);

        // dd($tables);

        // ->when(auth()->user()->hasAnyRole('produsen'), fn ($q) => $q->where('opd_id', auth()->user()->opd_id))

        // $berkasData = $get_visual_data->berkas->transform(function ($b) use ($get_visual_data) {

        //     return [
        //         'id' => $b->id,
        //         'name' => $b->name,
        //         'created_at' => $b->created_at,
        //         // 'previewUrl' => Storage::url($b->path),
        //         'previewUrl' => route('filepreview', ['payload' => Crypt::encryptString($b->path)]),
        //     ];
        // })->toArray();



        $data->load('verifikasi');

        $existingBerkas = $data->berkas->map(function ($b) use ($data) {

            // dd($b->path, url($b->path));
            return [
                'name' => $b->name,
                'size' => $b->size,
                'previewUrl' => route('filepreview', ['payload' => Crypt::encryptString($b->path)]),
                'deleteUrl' => route('delete-berkas', [$data->id, $b->id]),
            ];
        })->toArray();
        // dd($existingBerkas[0]['previewUrl']);

        // if (!in_array($data->status_id, [Data::STATUS_SETUJU, Data::STATUS_PROSES_PENGUMPULAN, Data::STATUS_REVISI, Data::STATUS_SIAP_PUBLIKASI])) {
        //     return redirect()->back()->with('errors', 'Status Data belum selesai');
        // }
        // dd($existingBerkas);
        $tahun = MasterTahun::where('is_active', 1)->get();
        $cek_axis_x = GrafikData::where('id_data', $data->id)->first();

        // dd('bawah');
        if ($cek_axis_x == null) {
            $existingData = GrafikData::where('id_data', $data->id)
                ->join('visual_headers', 'grafik_data.kategori', '=', 'visual_headers.id')
                ->join('visual_headers as vh_axis_x', 'grafik_data.axis_x', '=', 'vh_axis_x.id')
                ->join('visual_headers as vh_axis_y', 'grafik_data.axis_y', '=', 'vh_axis_y.id')
                ->select('grafik_data.*', 'visual_headers.header', 'vh_axis_x.header as axis_x_header', 'vh_axis_y.header as axis_y_header')
                ->get();
        } else {
            if ($cek_axis_x->axis_x == 0) {
                // dd('atas');
                $existingData = GrafikData::where('id_data', $data->id)
                    // ->join('visual_headers', 'grafik_data.kategori', '=', 'visual_headers.id')
                    // ->join('visual_headers as vh_axis_x', 'grafik_data.axis_x', '=', 'vh_axis_x.id')
                    // ->join('visual_headers as vh_axis_y', 'grafik_data.axis_y', '=', 'vh_axis_y.id')
                    // ->select('grafik_data.*', 'kategoriHeader.header', 'axisXHeader.header as axis_x_header', 'axisYHeader.header as axis_y_header')
                    ->get();
            } else {
                // dd('bawah');
                $existingData = GrafikData::where('id_data', $data->id)
                    ->join('visual_headers', 'grafik_data.kategori', '=', 'visual_headers.id')
                    ->join('visual_headers as vh_axis_x', 'grafik_data.axis_x', '=', 'vh_axis_x.id')
                    ->join('visual_headers as vh_axis_y', 'grafik_data.axis_y', '=', 'vh_axis_y.id')
                    ->select('grafik_data.*', 'visual_headers.header', 'vh_axis_x.header as axis_x_header', 'vh_axis_y.header as axis_y_header')
                    ->get();
            }
        }

        // dd($existingData);
        // dd(sizeOf($existingData));

        $axis_x = [];
        $axis_y = [];
        $kategori = [];
        $seriesData = [];
        $seriesDataLine = [];

        // dd($existingData);

        foreach ($existingData as $item) {
            if ($item->header == "Tahun") {
                $kategori = VisualIsi::where(
                    'id_header',
                    $item->kategori
                )
                    ->orderBy('id_header')
                    ->pluck('isi')
                    ->unique()
                    ->values()
                    ->toArray();
            } else {
                $kategori = VisualIsi::where('id_header', $item->kategori)
                    ->orderBy('id_header')
                    ->pluck('isi')
                    ->toArray();
            }

            if ($item->axis_x_header == "Tahun") {
                $axis_x = VisualIsi::where('id_header', $item->axis_x)
                    ->orderBy('id_header')
                    ->pluck('isi')
                    ->unique()
                    ->toArray();
            } else {
                $axis_x = VisualIsi::where('id_header', $item->axis_x)
                    ->orderBy('id_header')
                    ->pluck('isi')
                    ->unique()
                    ->toArray();
            }

            if ($item->axis_y_header == "Tahun") {
                $axis_y = VisualIsi::where('id_header', $item->axis_y)
                    ->orderBy('id_header')
                    ->pluck('isi')
                    ->unique()
                    ->toArray();
            } else {
                $axis_y = VisualIsi::where('id_header', $item->axis_y)
                    ->orderBy('id_header')
                    ->pluck('isi')
                    ->toArray();
            }

            foreach ($kategori as $index => $name) {
                if ($item->header == "Tahun") {
                    $noUrut = VisualIsi::where('id_namatabel', $item->id_table)->pluck('urutan_kebawah')->unique()->toArray();
                    $noUrutTahun = VisualIsi::where('id_namatabel', $item->id_table)->whereIn('urutan_kebawah', $noUrut)->where('isi', $name)->pluck('urutan_kebawah');
                    $data1 = VisualIsi::where('id_namatabel', $item->id_table)->where('id_header', $item->axis_y)->whereIn('urutan_kebawah', $noUrutTahun)->pluck('isi')->toArray();

                    $seriesData[$item->id][] = [
                        'name' => $name,
                        'data' => $data1
                    ];
                } else {
                    $seriesData[$item->id][] = [
                        'name' => $name,
                        'data' => array_map('intval', explode(',', $axis_y[$index]))
                    ];
                }
            }

            foreach ($axis_x as $index => $name) {
                if ($item->header == "Tahun") {
                    $noUrut = VisualIsi::where('id_namatabel', $item->id_table)->pluck('urutan_kebawah')->unique()->toArray();
                    $noUrutTahun = VisualIsi::where('id_namatabel', $item->id_table)->whereIn('urutan_kebawah', $noUrut)->where('isi', $name)->pluck('urutan_kebawah');
                    $data1 = VisualIsi::where('id_namatabel', $item->id_table)->where('id_header', $item->axis_y)->whereIn('urutan_kebawah', $noUrutTahun)->pluck('isi')->toArray();

                    $seriesDataLine[$item->id][] = [
                        'name' => $name,
                        'data' => $data1
                    ];
                } else {
                    $seriesDataLine[$item->id][] = [
                        'name' => $name,
                        'data' => array_map('intval', explode(',', $axis_y[$index]))
                    ];
                }
            }
        }

        $kategori = json_encode($kategori);
        $axis_y = json_encode($axis_y);
        $axis_x = json_encode($axis_x);
        $document = Document::where('type', 'TEMPLATE BERKAS DATA')->get();
        $districts = DB::table('indonesia_districts')
            ->where('city_code', '3519')
            ->orderBy('code')
            ->get()
            ->map(function ($d) {
                $d->name = ucwords(strtolower(str_ireplace('KEBON SARI', 'Kebonsari', (string) $d->name)));
                return $d;
            });

        // Cari data historis tahun sebelumnya untuk dataset yang sama (Opsi A: Auto-merge time-series)
        $prevGrid = null;
        if (!empty($data->tahun)) {
            $prevCandidates = Data::where('opd_id', $data->opd_id)
                ->where('id', '!=', $data->id)
                ->where('tahun', '<', $data->tahun)
                ->where(function ($q) use ($data) {
                    if (!empty($data->kode_ddd)) {
                        $q->where('kode_ddd', $data->kode_ddd)
                          ->orWhere('nama_data', $data->nama_data);
                    } else {
                        $q->where('nama_data', $data->nama_data);
                    }
                })
                ->orderBy('tahun', 'desc')
                ->orderBy('id', 'desc')
                ->limit(5)
                ->get();

            foreach ($prevCandidates as $cand) {
                if (!empty($cand->data_grid_json)) {
                    $decoded = json_decode($cand->data_grid_json, true);
                    if (is_array($decoded) && !empty($decoded['headers']) && !empty($decoded['rows'])) {
                        $prevGrid = [
                            'data_id' => $cand->id,
                            'tahun' => $cand->tahun,
                            'headers' => array_values($decoded['headers']),
                            'rows' => array_values($decoded['rows']),
                        ];
                        break;
                    }
                }

                $candTable = VisualTable::where('id_data', $cand->id)->first();
                if ($candTable) {
                    $candHeaders = VisualHeader::where('id_namatabel', $candTable->id)
                        ->orderBy('urutan_menyamping')
                        ->get();
                    $candRowsGrouped = VisualIsi::where('id_namatabel', $candTable->id)
                        ->orderBy('urutan_kebawah')
                        ->get()
                        ->groupBy('urutan_kebawah');

                    if ($candHeaders->isNotEmpty() && $candRowsGrouped->isNotEmpty()) {
                        $pHeaders = $candHeaders->pluck('header')->values()->all();
                        $pRows = [];
                        foreach ($candRowsGrouped->values() as $rGroup) {
                            $rowVals = [];
                            foreach ($candHeaders as $ch) {
                                $cell = $rGroup->firstWhere('id_header', $ch->id);
                                $rowVals[] = $cell ? (string) $cell->isi : '';
                            }
                            $pRows[] = $rowVals;
                        }
                        $prevGrid = [
                            'data_id' => $cand->id,
                            'tahun' => $cand->tahun,
                            'headers' => $pHeaders,
                            'rows' => $pRows,
                        ];
                        break;
                    }
                }
            }
        }

        if ($data->status_id == 7) {
            Alert::info('Perhatian!', 'Jika ingin revisi berkas, harap hapus terlebih dahulu berkas yang akan di revisi!');
        }
        // dd($seriesDataLine);
        return view('pages.contents.produsen.pengumpulan.edit-data', compact(
            'document',
            'data',
            'existingBerkas',
            'get_visual_data',
            'get_berkas',
            'namaTabels',
            'tahun',
            'tables',
            'headers',
            'rows',
            'existingData',
            'axis_x',
            'axis_y',
            'kategori',
            'seriesData',
            'seriesDataLine',
            'districts',
            'prevGrid'
        ));
    }

    public function standarData($id, Request $request)
    {

        $data = Data::with(['opd', 'standar'])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->find($id);

        $year = date('Y') - 1;
        // $existingData = Data::where('nama_data', trim($data->nama_data))->where('tahun', trim($year))->count();
        $existingData = Data::where('nama_data', 'like', '%' . $data->nama_data . '%')
            // ->where('tahun', $year)
            ->count();
        // dd($existingData);

        // dd($existingData);
        $getdata = [];
        if ($existingData > 0) {
            // $year = date('Y');
            $getdata = Data::with(['opd', 'standar'])
                ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
                ->find($id);
            // dd($getdata->standar());

            if ($request->filled('definisi')) {
                $validated = $request->validate([
                    'kode' => 'required|string',
                    'konsep' => 'required|string',
                    'definisi' => 'required|string',
                    'klasifikasi' => 'required|string',
                    'ukuran' => 'required|string',
                    'satuan' => 'required|string'
                ]);

                $getdata->standar()->updateOrCreate(
                    ['data_id' => $getdata->id],
                    array_merge(['data_id' => $getdata->id], $validated)
                );
                $getdata->update(['status_id' => Data::STATUS_PENGAJUAN_STANDART_DATA]);
                activity()->causedBy(auth()->id())->performedOn($data)->log('Data standar data di perbarui : ' . $data->nama_data);

                $getdata->refresh();

                Alert::success('Berhasil', 'Standar data berhasil disimpan');
                // return redirect('/data_produsen/pengumpulan');
            }
        }
        // dd($getdata);

        if ($request->filled('definisi')) {
            $validated = $request->validate([
                'kode' => 'required|string',
                'konsep' => 'required|string',
                'definisi' => 'required|string',
                'klasifikasi' => 'required|string',
                'ukuran' => 'required|string',
                'satuan' => 'required|string'
            ]);

            $data->standar()->updateOrCreate(
                ['data_id' => $data->id],
                array_merge(['data_id' => $data->id], $validated)
            );
            $data->update(['status_id' => Data::STATUS_PENGAJUAN_STANDART_DATA]);
            activity()->causedBy(auth()->id())->performedOn($data)->log('Data standar data di perbarui : ' . $data->nama_data);

            $data->refresh();
            // dd($data);

            Alert::success('Berhasil', 'Standar data berhasil disimpan');
            // return redirect('/data_produsen/pengumpulan');
        }

        return view('pages.contents.produsen.pengumpulan.standar', compact('data', 'getdata', 'existingData'));
    }

    public function uploadBerkas($id, Request $request)
    {
        $request->validate([
            'berkas' => 'required|file'
        ]);

        $data = Data::when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))->findOrFail($id);
        dd($data);

        if ($data->status_id != Data::STATUS_SETUJU && $data->status_id != Data::STATUS_REVISI) {
            return response()->json(['message' => 'invalid'], 403);
        }

        $fileName = $request->file('berkas')->getClientOriginalName();
        $storedPath = $request->file('berkas')->storeAs('public/exports/' . Str::slug($data->nama_data) . '/' . $data->tahun . '/', $fileName);

        if (!$storedPath) {
            return response([], 500);
        }

        $berkas = $data->berkas()->create([
            'name' => $fileName,
            'size' => Storage::size($storedPath),
            'path' => $storedPath
        ]);

        return response()->json([
            'name' => $berkas->name,
            'size' => $berkas->size
        ]);
    }

    public function deleteBerkas($dataId, $berkasId)
    {
        $berkas = Berkas::findOrFail($berkasId);

        if (Storage::exists($berkas->path)) {
            Storage::delete($berkas->path);
        }

        Verifikasi::where('data_id', $dataId)->where('category', 'berkas')->where('field', $berkasId)->delete();
        $berkas->delete();

        return response()->noContent();
    }

    public function metadata($id)
    {
        $data = Data::when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))->findOrFail($id);

        if (in_array(strtolower($data->jenis_data), ['variabel', 'indikator'])) {
            $data->with(strtolower($data->jenis_data));
        }

        return view('pages.contents.produsen.pengumpulan.' . strtolower($data->jenis_data), compact('data'));
    }

    public function indikator($id)
    {

        $data = Data::with(['indikator', 'standar'])->findOrFail($id);
        // dd($data);


        $year = date('Y') - 1;
        $now = date('Y');
        // $existingData = Data::where('nama_data', trim($data->nama_data))->where('tahun', trim($year))->count();
        $existingData = Data::where('opd_id', auth()->user()->opd_id)->where('nama_data', 'like', '%' . $data->nama_data . '%')->where('tahun', $year)->count();
        // $existingData = Data::where('opd_id', auth()->user()->opd_id)->where('nama_data', 'like', '%' . $data->nama_data . '%')->where('tahun', $year)->first();
        $cekexistingData = Data::where('opd_id', auth()->user()->opd_id)->where('nama_data', 'like', '%' . $data->nama_data . '%')->where('tahun', $now)->with('indikator')->first();
        // dd($cekexistingData);
        // dd($existingData2->indikator);
        $getdata = [];
        if ($existingData > 0) {
            // dd('a');
            // $year = date('Y');
            $getdata = Data::with(['opd', 'standar', 'indikator'])
                // ->where('id', $id)
                // ->where('opd_id', auth()->user()->opd_id)
                // ->where('tahun', $year)
                ->where('id', $data->id)
                ->first();
            if (isset($cekexistingData->indikator)) {
                // dd('b');
                $getdata = Data::with(['opd', 'standar', 'indikator'])
                    // ->where('id', $id)
                    // ->where('opd_id', auth()->user()->opd_id)
                    // ->where('tahun', $now)
                    ->where('id', $data->id)
                    ->first();
            }
        }
        // dd($getdata);

        if ($data->status_id == Data::STATUS_REVISI) {
            $data->load('verifikasi');
        }
        $document = Document::where('type', 'INDIKATOR')->get();
        return view('pages.contents.produsen.pengumpulan.form-indikator', compact('data', 'existingData', 'getdata', 'document'));
    }

    public function importIndikator($id, Request $request)
    {
        $data = Data::findOrFail($id);

        $indikatorData = Excel::toCollection(new MetadataIndikatorImport($data->id, $data->nama_data), $request->file('metadata'));

        $meta = data_get($indikatorData, '0.0', []);
        if ($meta->count() < 11) {
            Alert::error('Gagal', 'Berkas excel tidak valid. Data kosong! Pastikan Anda menggunakan template yang sudah disediakan');
            return redirect()->back();
        }

        $import = new MetadataIndikatorImport($data->id, $data->nama_data);
        $import->model($meta->all());

        Alert::success('Berhasil', 'Import metadata berhasil. Silahkan periksa kembali hasil import metadata');
        return redirect()->back();
    }

    public function simpanIndikator($id, Request $request)
    {
        $data = Data::with(['indikator'])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->findOrFail($id);

        $hasExistingMetodeImage = $data->indikator && Str::startsWith((string) $data->indikator->metode, 'public/');
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'nama' => 'required',
            'konsep' => 'required',
            'definisi' => 'required',
            'interpretasi' => 'required',
            'metode' => $hasExistingMetodeImage ? 'nullable' : 'required_without:metode_image',
            'ukuran' => 'required',
            'satuan' => 'required',
            'klasifikasi_penyajian' => 'required',
            'komposit' => 'required',
            'publikasi_indikator_pembangun' => 'required',
            'nama_indikator_pembangun' => 'required',
            'nama_variabel_pembangun' => 'required',
            'level_estimasi' => 'required',
            'umum' => 'required',
            'metode_image' => 'nullable|image',
        ], [
            'nama.required' => 'Nama Indikator wajib diisi.',
            'konsep.required' => 'Konsep wajib diisi.',
            'definisi.required' => 'Definisi wajib diisi.',
            'interpretasi.required' => 'Interpretasi wajib diisi.',
            'metode.required_without' => 'Metode / Rumus Penghitungan wajib diisi.',
            'ukuran.required' => 'Ukuran wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi.',
            'klasifikasi_penyajian.required' => 'Klasifikasi wajib diisi.',
            'komposit.required' => 'Apakah Indikator Komposit wajib dipilih.',
            'publikasi_indikator_pembangun.required' => 'Publikasi ketersediaan indikator pembangun wajib diisi.',
            'nama_indikator_pembangun.required' => 'Nama Indikator Pembangun wajib diisi.',
            'nama_variabel_pembangun.required' => 'Nama Variabel Pembangun wajib diisi.',
            'level_estimasi.required' => 'Level Estimasi wajib diisi.',
            'umum.required' => 'Apakah Indikator Dapat Diakses Umum wajib dipilih.',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal Menyimpan', 'Masih ada isian Metadata Indikator yang kosong. Seluruh atribut metadata wajib diisi!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $formData = $request->all();
        if ($request->hasFile('metode_image')) {
            $formData['metode'] = $request->file('metode_image')->storeAs('public/exports/' . Str::slug($data->nama_data), $request->file('metode_image')->getClientOriginalName());
        }

        $data->indikator()->updateOrCreate(
            ['data_id' => $data->id],
            array_merge($formData, ['data_id' => $data->id])
        );

        $updateStandarData = [];
        $standarDataFields = ['konsep', 'definisi', 'satuan', 'ukuran'];
        foreach ($standarDataFields as $field) {
            if ($request->filled($field)) {
                $updateStandarData[$field] = $request->get($field);
            }
        }

        $data->standar()->updateOrCreate(
            ['data_id' => $data->id],
            $updateStandarData
        );

        Alert::success('Berhasil', 'Metadata Indikator berhasil disimpan');

        return redirect()->to(url()->previous(back()));
    }

    public function variabel($id)
    {
        $data = Data::with(['variabel', 'standar'])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->findOrFail($id);

        $year = date('Y') - 1;
        $now = date('Y');
        $existingData = Data::where('opd_id', auth()->user()->opd_id)->where('nama_data', 'like', '%' . $data->nama_data . '%')->where('tahun', $year)->count();
        $cekexistingData = Data::where('opd_id', auth()->user()->opd_id)->where('nama_data', 'like', '%' . $data->nama_data . '%')->where('tahun', $now)->with('variabel')->first();

        $getdata = [];
        if ($existingData > 0) {
            // $year = date('Y');
            $getdata = Data::with(['opd', 'standar', 'variabel'])
                ->where('opd_id', auth()->user()->opd_id)
                ->where('tahun', $year)->where('nama_data', $data->nama_data)
                ->first();
            if (isset($cekexistingData->variabel)) {
                $getdata = Data::with(['opd', 'standar', 'variabel'])
                    ->where('opd_id', auth()->user()->opd_id)
                    ->where('tahun', $now)->where('nama_data', $data->nama_data)
                    ->first();
            }
        }
        // dd($getdata);


        if ($data->status_id == Data::STATUS_REVISI) {
            $data->load('verifikasi');
        }
        $document = Document::where('type', 'VARIABEL')->get();

        return view('pages.contents.produsen.pengumpulan.form-variabel', compact('document', 'data', 'existingData', 'getdata'));
    }

    public function importVariabel($id, Request $request)
    {
        if (!$request->hasFile('metadata')) {
            return redirect()->back()->with([
                Alert::error('Gagal', 'Berkas excel tidak valid. Data kosong! Pastikan Anda menggunakan template yang sudah disediakan')
            ]);
        }

        $data = Data::findOrFail($id);

        $indikatorData = Excel::toCollection(new MetadataVariabelImport($data->id, $data->nama_data), $request->file('metadata'));

        $meta = data_get($indikatorData, '0.0', []);
        if ($meta->count() < 10) {
            Alert::error('Gagal', 'Berkas excel tidak valid. Data kosong! Pastikan Anda menggunakan template yang sudah disediakan');
            return redirect()->back();
        }

        $import = new MetadataVariabelImport($data->id, $data->nama_data);
        $import->model($meta->all());

        Alert::success('Berhasil', 'Import metadata berhasil. Silahkan periksa kembali hasil import metadata');
        return redirect()->back();
    }

    public function simpanVariabel($id, Request $request)
    {
        $data = Data::when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->findOrFail($id);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'nama' => 'required',
            'alias' => 'required',
            'konsep' => 'required',
            'definisi' => 'required',
            'referensi_pemilihan' => 'required',
            'referensi_waktu' => 'required',
            'tipe_data' => 'required',
            'ukuran' => 'required',
            'satuan' => 'required',
            'klasifikasi_isian' => 'required',
            'aturan_validasi' => 'required',
            'kalimat_pertanyaan' => 'required',
            'umum' => 'required',
        ], [
            'nama.required' => 'Nama Variabel wajib diisi.',
            'alias.required' => 'Alias wajib diisi.',
            'konsep.required' => 'Konsep wajib diisi.',
            'definisi.required' => 'Definisi wajib diisi.',
            'referensi_pemilihan.required' => 'Referensi Pemilihan wajib diisi.',
            'referensi_waktu.required' => 'Referensi Waktu wajib diisi.',
            'tipe_data.required' => 'Tipe Data wajib dipilih.',
            'ukuran.required' => 'Ukuran wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi.',
            'klasifikasi_isian.required' => 'Klasifikasi Isian wajib diisi.',
            'aturan_validasi.required' => 'Aturan Validasi wajib diisi.',
            'kalimat_pertanyaan.required' => 'Kalimat Pertanyaan wajib diisi.',
            'umum.required' => 'Apakah Variabel Dapat Diakses Umum wajib dipilih.',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal Menyimpan', 'Masih ada isian Metadata Variabel yang kosong. Seluruh atribut metadata wajib diisi!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data->variabel()->updateOrCreate(
            ['data_id' => $data->id],
            array_merge($request->all(), ['data_id' => $data->id])
        );

        $updateStandarData = [];
        // Tidak termasuk klasifikasi_isian karena tidak boleh mengubah klasifikasi di standar_data
        $standarDataFields = ['konsep', 'definisi', 'satuan', 'ukuran'];
        foreach ($standarDataFields as $field) {
            if ($request->filled($field)) {
                $updateStandarData[$field] = $request->get($field);
            }
        }

        $data->standar()->updateOrCreate(
            ['data_id' => $data->id],
            $updateStandarData
        );
        Alert::success('Berhasil', 'Metadata Variabel berhasil disimpan');
        return redirect()->back();
    }

    public function kegiatan($id)
    {
        $data = Data::with(['kegiatan'])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->findOrFail($id);
        $provinces = Province::pluck('name', 'code');
        return view('pages.contents.produsen.pengumpulan.kegiatan', compact('data', 'provinces'));
    }

    public function simpanKegiatan($id, Request $request)
    {
        $data = Data::with(['kegiatan'])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->findOrFail($id);
        $data->kegiatan()->updateOrCreate(
            ['data_id' => $data->id],
            array_merge($request->all(), ['data_id' => $data->id]),
        );

        Alert::success('Berhasil', 'Metadata berhasil disimpan');

        return redirect()->back()->withInput();
    }

    public function simpanVariabelDikumpulkan($id, Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'definisi' => 'required|string',
            'konsep' => 'required|string',
            'referensi_waktu' => 'required|date',
        ]);
        $data = Data::with(['kegiatan'])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->findOrFail($id);

        if (empty($data->kegiatan)) {
            $data->kegiatan()->create([
                'variabel_dikumpulkan' => [$validated]
            ]);
        } else {
            $variable = $data->kegiatan->variabel_dikumpulkan;
            $variable[] = $validated;
            $data->kegiatan->update(['variabel_dikumpulkan' => $variable]);
        }

        return response()->noContent();
    }

    public function simpanPublikasi($id, Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'rencana_rilis' => 'required|date',
        ]);
        $data = Data::with(['kegiatan'])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->findOrFail($id);

        if (empty($data->kegiatan)) {
            $data->kegiatan()->create([
                'rencana_publikasi' => [$validated]
            ]);
        } else {
            $daftarPublikasi = $data->kegiatan->rencana_rilis;
            $daftarPublikasi[] = $validated;
            $data->kegiatan->update(['rencana_rilis' => $daftarPublikasi]);
        }

        return response()->noContent();
    }

    public function simpanGrid($id, Request $request)
    {
        if (!auth()->check() || !auth()->user()->hasAnyRole('produsen')) {
            return response()->json([
                'ok' => false,
                'message' => 'Hanya Produsen Data yang dapat mengisi atau menyimpan data pengumpulan.',
            ], 403);
        }

        $data = Data::where('opd_id', auth()->user()->opd_id)->findOrFail($id);

        $request->validate([
            'headers' => 'required|array',
            'rows' => 'required|array',
        ]);

        $headers = $request->input('headers');
        $rows = $request->input('rows');
        $namaTabel = $request->input('nama_tabel') ?: $data->nama_data;

        $gridPayload = [
            'nama_tabel' => $namaTabel,
            'level_data' => $request->input('level_data', $data->level_data),
            'periode_data' => $request->input('periode_data', $data->periode_data),
            'headers' => $headers,
            'rows' => $rows,
            'updated_at' => now()->toDateTimeString(),
        ];

        $data->update([
            'data_grid_json' => json_encode($gridPayload),
            'level_data' => $request->input('level_data', $data->level_data),
            'periode_data' => $request->input('periode_data', $data->periode_data),
        ]);

        // Sync to visual_tables, visual_headers, and visual_isis
        $vTable = VisualTable::updateOrCreate(
            ['id_data' => $data->id],
            ['namatabel' => $namaTabel]
        );

        VisualHeader::where('id_namatabel', $vTable->id)->delete();
        VisualIsi::where('id_namatabel', $vTable->id)->delete();

        $headerMap = [];
        foreach ($headers as $colIdx => $headerName) {
            $vh = VisualHeader::create([
                'id_namatabel' => $vTable->id,
                'header' => $headerName,
                'urutan_menyamping' => $colIdx + 1,
            ]);
            $headerMap[$colIdx] = $vh->id;
        }

        $now = now();
        $bulkCells = [];
        foreach ($rows as $rowIdx => $rowCols) {
            foreach ($rowCols as $colIdx => $cellVal) {
                if (isset($headerMap[$colIdx])) {
                    $bulkCells[] = [
                        'id_namatabel' => $vTable->id,
                        'id_header' => $headerMap[$colIdx],
                        'urutan_kebawah' => $rowIdx + 1,
                        'isi' => $cellVal ?? '',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }
        foreach (array_chunk($bulkCells, 500) as $chunk) {
            VisualIsi::insert($chunk);
        }

        activity()->causedBy(auth()->id())->performedOn($data)->log('Menyimpan data grid tabular untuk: ' . $data->nama_data);

        // Auto-generate file .xlsx dari input Grid agar proses publikasi ke CKAN tetap memiliki resource Excel
        $berkas = self::syncGridExcelToBerkas($data, $headers, $rows, $vTable->id);

        return response()->json([
            'ok' => true,
            'message' => 'Data tabular berhasil disimpan!',
            'data' => $gridPayload,
            'berkas' => $berkas ? [
                'id' => $berkas->id,
                'name' => $berkas->name,
                'size' => $berkas->size,
            ] : null,
        ]);
    }

    /**
     * Generate (atau perbarui) file Excel (.xlsx) dari data grid tabular
     * dan simpan/sinkronkan ke tabel berkas agar selalu tersedia untuk publikasi CKAN.
     */
    public static function syncGridExcelToBerkas(Data $data, array $headers, array $rows, ?int $visualTableId = null): ?Berkas
    {
        if (empty($headers)) {
            return null;
        }

        try {
            $slug = Str::slug($data->nama_data ?: ('data-' . $data->id));
            $fileName = Str::limit($slug, 120, '') . ($data->tahun ? '-' . $data->tahun : '') . '.xlsx';
            $relativePath = 'grid-exports/' . $data->id . '/' . $fileName;

            \Maatwebsite\Excel\Facades\Excel::store(
                new \App\Exports\GridDataExport($headers, $rows),
                $relativePath,
                'public',
                \Maatwebsite\Excel\Excel::XLSX
            );

            if (!Storage::disk('public')->exists($relativePath)) {
                return null;
            }

            $size = (int) Storage::disk('public')->size($relativePath);

            $lookup = ['data_id' => $data->id];
            if ($visualTableId !== null) {
                $lookup['visual_id'] = $visualTableId;
            } else {
                $lookup['path'] = $relativePath;
            }

            return Berkas::updateOrCreate($lookup, [
                'name' => $fileName,
                'size' => $size,
                'path' => $relativePath,
                'tahun' => $data->tahun ? (string) $data->tahun : null,
                'visual_id' => $visualTableId,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('[syncGridExcelToBerkas] Gagal generate Excel dari grid | Data ID: ' . $data->id . ' | ' . $e->getMessage());
            return null;
        }
    }

    public function siapVerifikasi($id)
    {
        $data = Data::with(['kegiatan', 'standar', 'indikator', 'variabel', 'visualtable'])
            ->when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))
            ->findOrFail($id);

        // Sinkronisasi otomatis dari kolom tabel `data` ke relasi `standar_data` jika belum tersinkron
        if (
            (!$data->standar || empty($data->standar->konsep) || empty($data->standar->definisi) || empty($data->standar->satuan))
            && (!empty($data->konsep) || !empty($data->definisi) || !empty($data->satuan))
        ) {
            $data->standar()->updateOrCreate(
                ['data_id' => $data->id],
                [
                    'kode' => optional($data->standar)->kode ?: $data->kode_standar_data,
                    'konsep' => optional($data->standar)->konsep ?: $data->konsep,
                    'definisi' => optional($data->standar)->definisi ?: $data->definisi,
                    'ukuran' => optional($data->standar)->ukuran ?: $data->ukuran,
                    'satuan' => optional($data->standar)->satuan ?: $data->satuan,
                    'klasifikasi' => optional($data->standar)->klasifikasi ?: $data->klasifikasi_penyajian,
                ]
            );
            $data->load('standar');
        }

        if (!$data->standar || empty($data->standar->konsep) || empty($data->standar->definisi) || empty($data->standar->satuan)) {
            $msg = 'Mohon lengkapi seluruh Standar Data (Konsep, Definisi, Satuan, Ukuran, Klasifikasi) terlebih dahulu!';
            if (!request()->ajax() && !request()->wantsJson()) {
                Alert::error('Gagal', $msg);
                return redirect()->back();
            }
            return response()->json(['ok' => false, 'message' => $msg]);
        }

        $jenisData = strtolower($data->jenis_data);
        if ($jenisData == 'variabel' && !$data->variabel) {
            $msg = 'Mohon lengkapi isian Metadata Variabel terlebih dahulu!';
            if (!request()->ajax() && !request()->wantsJson()) {
                Alert::error('Gagal', $msg);
                return redirect()->back();
            }
            return response()->json(['ok' => false, 'message' => $msg]);
        }

        if ($jenisData == 'indikator' && !$data->indikator) {
            $msg = 'Mohon lengkapi isian Metadata Indikator terlebih dahulu!';
            if (!request()->ajax() && !request()->wantsJson()) {
                Alert::error('Gagal', $msg);
                return redirect()->back();
            }
            return response()->json(['ok' => false, 'message' => $msg]);
        }

        if ($data->status_id == Data::STATUS_PROSES_VERIFIKASI) {
            $msg = 'Data ini sedang dalam proses verifikasi Walidata.';
            if (!request()->ajax() && !request()->wantsJson()) {
                Alert::info('Informasi', $msg);
                return redirect()->back();
            }
            return response()->json(['ok' => false, 'message' => $msg]);
        }

        $data->update(['progress' => 100, 'status_id' => Data::STATUS_PROSES_VERIFIKASI]);

        activity()->causedBy(auth()->id())->performedOn($data)->log('Data diajukan ke tahap verifikasi');

        if (!request()->ajax() && !request()->wantsJson()) {
            Alert::success('Berhasil', 'Sukses! Data telah diajukan ke tahap verifikasi Walidata.');
            return redirect()->back();
        }

        return response()->json(['ok' => true, 'message' => 'Sukses! Data dalam tahap verifikasi']);
    }

    public function exportData($id)
    {
        $data = Data::when(auth()->user()->hasAnyRole('produsen'), fn($q) => $q->where('opd_id', auth()->user()->opd_id))->findOrFail($id);

        return Excel::download(new DataExport($data), 'testexcel-' . Str::random(10) . '.xlsx');
    }
}
