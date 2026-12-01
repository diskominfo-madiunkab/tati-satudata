<?php

namespace Tests\Feature;

use App\Models\Data;
use App\Models\Opd;
use App\Models\PublikasiGuest;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuditV3FixesTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake([
            'ckan-data.madiunkab.go.id/*' => Http::response(['success' => true, 'result' => ['count' => 0, 'results' => []]], 200),
            'data.go.id/*' => Http::response([
                'status' => true,
                'meta' => [
                    'regulation' => 'Keputusan Menteri PPN/Kepala Bappenas Nomor KEP. 26A/M.PPN/HK/05/2025 Tentang Kode Referensi Indikator Pembangunan',
                    'release_date' => '2025-11-10',
                ],
                'data' => [
                    [
                        'kode_kabkota' => '35.19',
                        'kode_provinsi' => '35',
                        'kode_kecamatan' => '35.19.01',
                        'nama_kecamatan' => 'Kebonsari',
                        'KodeIndikator' => '01.01.003',
                        'NamaIndikator' => 'Indeks Survei dan Pemetaan Hidro-Oseanografi',
                        'Parent/Child' => 'Parent',
                        'Definisi' => 'Luas wilayah perairan pedalaman...',
                        'RumusPerhitungan' => 'Formulasi penghitungan...',
                        'Satuan' => 'Indeks',
                    ],
                ],
            ], 200),
            'dna.web.bps.go.id/*' => Http::response([
                'result' => [
                    'total_items' => 1,
                    'last_page' => 1,
                    'data' => [
                        [
                            'kode_sds' => 'SDS-001',
                            'nama_data' => 'Jumlah Penduduk',
                            'konsep' => 'Penduduk',
                            'definisi' => 'Semua orang yang berdomisili di wilayah geografis RI',
                            'ukuran' => 'Jumlah',
                            'satuan' => 'Jiwa',
                        ],
                    ],
                ],
            ], 200),
            '*' => Http::response([], 200),
        ]);
    }

    public function test_task_1_bot_and_head_requests_do_not_inflate_visitor_counter(): void
    {
        $day = date('j');
        $month = date('n');
        $year = date('Y');
        $before = Visitor::where('nama', 'pengunjung')->where('tgl', $day)->where('bln', $month)->where('thn', $year)->sum('jumlah');

        $this->withHeaders(['User-Agent' => 'curl/8.0.1'])->get('/')->assertStatus(200);
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])->head('/')->assertStatus(200);

        $afterBot = Visitor::where('nama', 'pengunjung')->where('tgl', $day)->where('bln', $month)->where('thn', $year)->sum('jumlah');
        $this->assertEquals($before, $afterBot);
    }

    public function test_task_2_katalog_excludes_rejected_data_and_shows_definisi_satuan(): void
    {
        $opd = Opd::first();
        Data::create([
            'nama_data' => 'Data Ditolak Audit V3 ' . time(),
            'opd_id' => $opd->id,
            'jenis_data' => 'Indikator',
            'sumber_data' => 'RPJMD',
            'status_id' => Data::STATUS_TOLAK,
            'tahun' => date('Y'),
            'user_id' => 1,
        ]);

        $response = $this->get('/katalog-data');
        $response->assertStatus(200);
        $response->assertSee('Definisi');
        $response->assertSee('Satuan');
        $response->assertDontSee('Data Ditolak Audit V3');
    }

    public function test_task_3_dataset_sumber_filter_and_interpretasi_textarea(): void
    {
        $opd = Opd::first();
        $uniqueName = 'Dataset Sumber Audit ' . time();
        Data::create([
            'nama_data' => $uniqueName,
            'opd_id' => $opd->id,
            'jenis_data' => 'Indikator',
            'sumber_data' => 'RPJMD',
            'sumber_referensi' => 'RPJMD',
            'status_id' => Data::STATUS_TERPUBLIKASI,
            'tahun' => date('Y'),
            'user_id' => 1,
        ]);

        $resMatch = $this->get('/dataset?sumber=RPJMD');
        $resMatch->assertStatus(200);
        $resMatch->assertSee($uniqueName);

        $resMiss = $this->get('/dataset?sumber=SPM');
        $resMiss->assertStatus(200);
        $resMiss->assertDontSee($uniqueName);
    }

    public function test_task_4_kode_referensi_has_5_tabs_dasar_hukum_and_kebonsari(): void
    {
        Cache::forget('bappenas_kecamatan_3519');
        Cache::forget('bappenas_kode_referensi_ip_1401');

        $resWilayah = $this->get('/kode-referensi?tab=wilayah');
        $resWilayah->assertStatus(200);
        $resWilayah->assertSee('Kode Referensi IP');
        $resWilayah->assertSee('SDSN');
        $resWilayah->assertSee('Dasar Hukum Acuan');
        $resWilayah->assertSee('Kebonsari');

        $resIp = $this->get('/kode-referensi?tab=ip');
        $resIp->assertStatus(200);
        $resIp->assertSee('01.01.003');
        $resIp->assertSee('Indeks Survei dan Pemetaan Hidro-Oseanografi');

        $resSdsn = $this->get('/kode-referensi?tab=sdsn');
        $resSdsn->assertStatus(200);
        $resSdsn->assertSee('SDS-001');
    }

    public function test_task_5_publikasi_shows_terbit_in_jadwal_and_hides_admin_frekuensi_content(): void
    {
        PublikasiGuest::create([
            'title' => 'Buku Statistik Terbit Audit ' . time(),
            'status' => 'Terbit',
            'tahun' => '2026',
            'jadwal_rencana_terbit' => 'Agustus 2026',
            'jadwal_terbit' => '15 Agustus 2026',
            'content' => 'Ringkasan tidak perlu muncul di tabel jadwal',
            'image' => '',
            'pdf_path' => '',
        ]);

        $resGuest = $this->get('/publikasi-guest');
        $resGuest->assertStatus(200);
        $resGuest->assertSee('Jadwal Rencana Terbit');
        $resGuest->assertSee('Jadwal Terbit');
        $resGuest->assertSee('Buku Statistik Terbit Audit');
        $resGuest->assertDontSee('Ringkasan tidak perlu muncul di tabel jadwal');

        $admin = User::where('role_id', 1)->first();
        $resCreate = $this->actingAs($admin)->get('/publikasi-admin/create');
        $resCreate->assertStatus(200);
        $resCreate->assertDontSee('Frekuensi Terbit');
        $resCreate->assertDontSee('Konten / Ringkasan');
    }

    public function test_task_6_7_8_infografis_visualisasi_and_geoportal(): void
    {
        $resInfo = $this->get('/infografis-guest');
        $resInfo->assertStatus(200);
        $resInfo->assertSee('Menampilkan Koleksi Infografis dari dataset yang telah dikumpulkan pada Portal Satu Data Kabupaten Madiun');
        $resInfo->assertSee('https://geoportal.madiunkab.go.id');

        $admin = User::where('role_id', 1)->first();
        $resCreateInfo = $this->actingAs($admin)->get('/infografis/create');
        $resCreateInfo->assertStatus(200);
        $resCreateInfo->assertDontSee('URL Tableau (Opsional)');

        $this->get('/visualisasi-guest')->assertStatus(200);
        $this->actingAs($admin)->get('/visualisasi-admin')->assertStatus(200);
    }

    public function test_task_9_admin_dashboard_redirects_and_upload_panduan_exists(): void
    {
        $admin = User::where('role_id', 1)->first();
        $this->actingAs($admin)->get('/d_administrator')->assertRedirect('/opd');

        $resFiles = $this->actingAs($admin)->get('/upload-download');
        $resFiles->assertStatus(200);
        $resFiles->assertSee('Upload Buku Panduan Portal (PDF)');
    }

    public function test_task_10_11_12_walidata_rekap_sdsn_and_perencanaan_prioritas(): void
    {
        $walidata = User::where('role_id', 2)->first();
        $opd = Opd::first();

        $resRekap = $this->actingAs($walidata)->get('/d_walidata/rekap');
        $resRekap->assertStatus(200);
        $resRekap->assertSee('Prioritas:');

        $resStandar = $this->actingAs($walidata)->get('/data_walidata/standar-data?tab=sdsn');
        $resStandar->assertStatus(200);
        $resStandar->assertSee('SDS-001');

        $resCreate = $this->actingAs($walidata)->get('/data_walidata/create');
        $resCreate->assertStatus(200);
        $resCreate->assertSee('Tambah Data E-Walidata');
        $resCreate->assertSee('Nama Standar');
        $resCreate->assertSee('RAD.06.01 DATA PENDIDIKAN');

        $uniqueName = 'Data Prioritas Test ' . time();
        $this->actingAs($walidata)->post('/data_walidata/store', [
            'nama_data' => $uniqueName,
            'opd_id' => $opd->id,
            'klasifikasi_data' => 'Prioritas',
            'jenis_data' => 'Indikator',
            'konsep' => 'Konsep Uji',
            'definisi' => 'Definisi Uji',
            'ukuran' => 'Jumlah',
            'satuan' => 'Unit',
            'klasifikasi_penyajian' => 'Wilayah',
            'sumber_referensi' => ['RPJMD'],
            'jadwal_pemutakhiran' => 'Tahunan',
            'level_data' => 'Kabupaten',
            'tahun' => date('Y'),
        ])->assertRedirect('/data_walidata/draft');

        $created = Data::where('nama_data', $uniqueName)->first();
        $this->assertNotNull($created);
        $this->assertEquals(1, $created->data_prioritas);
        $this->assertEquals('Prioritas', $created->klasifikasi_data);
    }

    public function test_task_14_15_produsen_draft_json_pengumpulan_page_and_metadata_validation(): void
    {
        $produsen = User::where('role_id', 3)->first();

        // Tab Draft Produsen AJAX returns JSON, not HTML
        $resJson = $this->actingAs($produsen)->get('/data_produsen/draft', [
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json',
        ]);
        $resJson->assertStatus(200);
        $resJson->assertJsonStructure(['data']);

        $dataItem = Data::create([
            'nama_data' => 'Data Pengumpulan Produsen ' . time(),
            'opd_id' => $produsen->opd_id,
            'jenis_data' => 'Indikator',
            'sumber_data' => 'RPJMD',
            'status_id' => Data::STATUS_SETUJU_STANDART_DATA,
            'tahun' => date('Y'),
            'user_id' => $produsen->id,
        ]);

        // Pengumpulan data page must return 200 OK (no DB class not found error)
        $this->actingAs($produsen)->get("/data_produsen/pengumpulan/{$dataItem->id}/data")->assertStatus(200);

        // Incomplete metadata variabel must fail validation
        $this->actingAs($produsen)->post("/data_produsen/pengumpulan/{$dataItem->id}/simpan-variabel", [
            'nama' => 'Var Uji',
            'alias' => 'VU',
        ])->assertSessionHasErrors(['referensi_pemilihan', 'referensi_waktu', 'klasifikasi_isian', 'aturan_validasi', 'kalimat_pertanyaan', 'umum']);

        // Incomplete metadata indikator must fail validation
        $this->actingAs($produsen)->post("/data_produsen/pengumpulan/{$dataItem->id}/simpan-indikator", [
            'nama' => 'Ind Uji',
            'konsep' => 'Konsep',
            'definisi' => 'Definisi',
        ])->assertSessionHasErrors(['interpretasi', 'ukuran', 'satuan', 'klasifikasi_penyajian', 'komposit', 'level_estimasi', 'umum']);
    }
}
