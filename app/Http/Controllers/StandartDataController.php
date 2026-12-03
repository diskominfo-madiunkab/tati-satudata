<?php

namespace App\Http\Controllers;

use App\Models\StandarData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RealRashid\SweetAlert\Facades\Alert;

class StandartDataController extends Controller
{
    /**
     * Display Master Standar Data for Produsen (Read-Only reference)
     */
    public function index(Request $request)
    {
        $filter = in_array($request->get('filter'), ['valid', 'coded', 'all'], true)
            ? $request->get('filter')
            : 'valid';
        $search = trim((string) $request->get('search', ''));

        $filteredIds = $this->getFilteredStandarIds($filter, $search);
        $standarData = StandarData::whereIn('id', $filteredIds)
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        $totalStandar = $this->getFilteredStandarIds('valid')->count();
        $totalDenganKode = $this->getFilteredStandarIds('coded')->count();

        return view('pages.contents.produsen.standart_data.index', compact('standarData', 'totalStandar', 'totalDenganKode', 'filter'));
    }

    /**
     * Query helper: return deduplicated IDs of valid standard data rows.
     */
    private function getFilteredStandarIds(string $mode = 'valid', string $search = '')
    {
        $base = StandarData::query();

        if ($mode === 'valid' || $mode === 'coded') {
            $base->whereNotNull('konsep')
                ->where('konsep', '!=', '')
                ->where('konsep', '!=', '-')
                ->whereNotNull('definisi')
                ->where('definisi', '!=', '')
                ->where('definisi', '!=', '-');
        }

        if ($mode === 'coded') {
            $base->whereNotNull('kode')
                ->where('kode', '!=', '')
                ->where('kode', '!=', '-');
        }

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('konsep', 'like', "%{$search}%")
                  ->orWhere('definisi', 'like', "%{$search}%")
                  ->orWhere('ukuran', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%")
                  ->orWhere('klasifikasi', 'like', "%{$search}%");
            });
        }

        if ($mode === 'all') {
            return $base->orderBy('id', 'desc')->pluck('id');
        }

        return $base->selectRaw('MAX(id) as max_id')
            ->groupBy('kode', 'konsep')
            ->pluck('max_id')
            ->sortDesc()
            ->values();
    }

    /**
     * Display Master Standar Data for Walidata (Full Management)
     */
    public function index_walidata(Request $request)
    {
        $filter = in_array($request->get('filter'), ['valid', 'coded', 'all'], true)
            ? $request->get('filter')
            : 'valid';
        $search = trim((string) $request->get('search', ''));

        $filteredIds = $this->getFilteredStandarIds($filter, $search);
        $standarData = StandarData::whereIn('id', $filteredIds)
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        $totalStandar = $this->getFilteredStandarIds('valid')->count();
        $totalDenganKode = $this->getFilteredStandarIds('coded')->count();

        // Tarik referensi SDSN BPS melalui API DNA BPS untuk ditampilkan secara tabel
        $sdsnSearch = trim((string) $request->get('sdsn_search', ''));
        $sdsnPage = max(1, intval($request->get('sdsn_page', 1)));
        $sdsnData = [];
        $sdsnTotal = 0;
        $sdsnLastPage = 1;
        $sdsnToken = config('services.bps_sdsn.token');
        $sdsnBaseUrl = rtrim(config('services.bps_sdsn.base_url', 'https://dna.web.bps.go.id/api'), '/');

        $cacheKey = 'walidata_sdsn_bps_v2_page_' . $sdsnPage . '_' . md5($sdsnSearch);
        $sdsnResponse = Cache::get($cacheKey);

        if (!$sdsnResponse && !empty($sdsnToken)) {
            try {
                $params = [
                    'length' => 15,
                    'page' => $sdsnPage,
                ];
                if ($sdsnSearch !== '') {
                    if (preg_match('/^\d+$/', $sdsnSearch)) {
                        $params['sdscode'] = $sdsnSearch;
                    } else {
                        $params['title'] = $sdsnSearch;
                    }
                }

                $response = Http::withToken($sdsnToken)
                    ->acceptJson()
                    ->timeout(15)
                    ->get($sdsnBaseUrl . '/sdsn/search', $params);

                if ($response->successful()) {
                    $json = $response->json();
                    if (isset($json['result']['data'])) {
                        $sdsnResponse = $json;
                        Cache::put($cacheKey, $sdsnResponse, 1800);
                    }
                }
            } catch (\Throwable $e) {
                // Fail silently
            }
        }

        if ($sdsnResponse && isset($sdsnResponse['result']['data'])) {
            $sdsnData = $sdsnResponse['result']['data'];
            $sdsnTotal = $sdsnResponse['result']['total_items'] ?? count($sdsnData);
            $sdsnLastPage = max(1, (int) ($sdsnResponse['result']['last_page'] ?? ceil($sdsnTotal / 15)));
        }

        return view('pages.contents.walidata.standart_data.index', compact(
            'standarData', 'totalStandar', 'totalDenganKode', 'filter',
            'sdsnData', 'sdsnTotal', 'sdsnPage', 'sdsnLastPage', 'sdsnSearch'
        ));
    }

    /**
     * Store a new Master Standar Data (Walidata)
     */
    public function storeMaster(Request $request)
    {
        $request->validate([
            'konsep' => 'required|string|max:255',
            'definisi' => 'nullable|string',
            'ukuran' => 'nullable|string|max:255',
            'satuan' => 'nullable|string|max:255',
            'klasifikasi' => 'nullable|string|max:255',
            'kode' => 'nullable|string|max:100',
        ]);

        StandarData::create([
            'konsep' => $request->konsep,
            'definisi' => $request->definisi,
            'ukuran' => $request->ukuran,
            'satuan' => $request->satuan,
            'klasifikasi' => $request->klasifikasi ?? 'Tidak ada',
            'kode' => $request->kode,
        ]);

        Alert::success('Berhasil', 'Standar Data berhasil ditambahkan ke database master!');
        return redirect()->route('walidata.standar-data.index');
    }

    /**
     * Update an existing Master Standar Data (Walidata)
     */
    public function updateMaster(Request $request, $id)
    {
        $request->validate([
            'konsep' => 'required|string|max:255',
            'definisi' => 'nullable|string',
            'ukuran' => 'nullable|string|max:255',
            'satuan' => 'nullable|string|max:255',
            'klasifikasi' => 'nullable|string|max:255',
            'kode' => 'nullable|string|max:100',
        ]);

        $item = StandarData::findOrFail($id);
        $item->update([
            'konsep' => $request->konsep,
            'definisi' => $request->definisi,
            'ukuran' => $request->ukuran,
            'satuan' => $request->satuan,
            'klasifikasi' => $request->klasifikasi ?? 'Tidak ada',
            'kode' => $request->kode,
        ]);

        Alert::success('Berhasil', 'Standar Data berhasil diperbarui!');
        return redirect()->route('walidata.standar-data.index');
    }

    /**
     * Delete a Master Standar Data (Walidata)
     */
    public function destroyMaster($id)
    {
        $item = StandarData::findOrFail($id);
        $item->delete();

        Alert::success('Berhasil', 'Standar Data berhasil dihapus!');
        return redirect()->route('walidata.standar-data.index');
    }

    /**
     * Combined search across Internal DB (standar_data) and Live API SDSN BPS
     * Supports pagination (db_page, api_page, source) for infinite scroll and deduplication.
     */
    public function searchCombined(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $source = $request->get('source', 'all'); // 'all', 'db', 'api'
        $dbPage = max(1, intval($request->get('db_page', 1)));
        $apiPage = max(1, intval($request->get('api_page', 1)));
        $perPage = 25;

        // 1. Search Internal DB (standar_data)
        $dbItems = [];
        $dbTotal = 0;
        $dbHasMore = false;

        if ($source === 'all' || $source === 'db') {
            $dedupIds = $this->getFilteredStandarIds('valid', $q);
            $dbTotal = $dedupIds->count();
            $offset = ($dbPage - 1) * $perPage;
            $pageIds = $dedupIds->slice($offset, $perPage)->values();
            $dbHasMore = ($offset + $perPage) < $dbTotal;

            if ($pageIds->isNotEmpty()) {
                $dbItems = StandarData::select('id', 'kode', 'konsep', 'definisi', 'ukuran', 'satuan', 'klasifikasi')
                    ->whereIn('id', $pageIds)
                    ->orderBy('id', 'desc')
                    ->get()
                    ->map(function ($row) {
                        $kode = trim((string) ($row->kode ?? ''));
                        return [
                            'source' => 'db',
                            'source_label' => 'Internal DB',
                            'kode' => ($kode !== '' && $kode !== '-') ? $kode : '',
                            'nama_standar' => trim((string) $row->konsep),
                            'konsep' => trim((string) $row->konsep),
                            'definisi' => trim((string) ($row->definisi ?? '')),
                            'ukuran' => trim((string) ($row->ukuran ?? '')),
                            'satuan' => trim((string) ($row->satuan ?? '')),
                            'klasifikasi' => trim((string) ($row->klasifikasi ?? '')),
                        ];
                    })
                    ->values()
                    ->all();
            }
        }

        // 2. Search Live API SDSN BPS
        $apiItems = [];
        $apiTotal = 0;
        $apiHasMore = false;
        $apiStatus = 'skipped';

        if ($source === 'all' || $source === 'api') {
            $apiStatus = 'unavailable';
            $sdsnToken = config('services.bps_sdsn.token');
            $sdsnBaseUrl = rtrim(config('services.bps_sdsn.base_url', 'https://dna.web.bps.go.id/api'), '/');

            if (!empty($sdsnToken)) {
                $cacheKey = 'walidata_sdsn_ac_v2_p' . $apiPage . '_' . md5(strtolower($q));
                $cached = Cache::get($cacheKey);

                if (is_array($cached) && isset($cached['items'])) {
                    $apiItems = $cached['items'];
                    $apiTotal = $cached['total'] ?? count($apiItems);
                    $apiHasMore = $cached['has_more'] ?? false;
                    $apiStatus = 'ok';
                } else {
                    try {
                        $params = [
                            'length' => $perPage,
                            'page' => $apiPage,
                        ];
                        if ($q !== '') {
                            if (preg_match('/^\d+$/', $q)) {
                                $params['sdscode'] = $q;
                            } else {
                                $params['title'] = $q;
                            }
                        }

                        $response = Http::withToken($sdsnToken)
                            ->acceptJson()
                            ->timeout(12)
                            ->get($sdsnBaseUrl . '/sdsn/search', $params);

                        if ($response->successful()) {
                            $json = $response->json();
                            if (isset($json['result']['data']) && is_array($json['result']['data'])) {
                                $seen = [];
                                $mapped = [];
                                foreach ($json['result']['data'] as $item) {
                                    $kode = trim((string) ($item['kode_sds'] ?? ($item['code'] ?? '')));
                                    $nama = trim((string) ($item['nama_data'] ?? ($item['data_name'] ?? '')));
                                    $konsep = trim((string) ($item['konsep'] ?? ($item['concept'] ?? '')));
                                    $definisi = trim((string) ($item['definisi'] ?? ($item['definition'] ?? '')));
                                    $klasifikasi = trim((string) ($item['klasifikasi_penyajian'] ?? ($item['klasifikasi'] ?? '')));
                                    $ukuran = trim((string) ($item['ukuran'] ?? ''));
                                    $satuan = trim((string) ($item['satuan'] ?? ''));

                                    $dedupKey = strtolower(($kode !== '' ? $kode : '') . '|' . ($nama !== '' ? $nama : $konsep));
                                    if (isset($seen[$dedupKey])) {
                                        continue;
                                    }
                                    $seen[$dedupKey] = true;

                                    $mapped[] = [
                                        'source' => 'api',
                                        'source_label' => 'API SDSN BPS',
                                        'kode' => ($kode !== '' && $kode !== '-') ? $kode : '',
                                        'nama_standar' => $nama !== '' ? $nama : $konsep,
                                        'konsep' => $konsep !== '' ? $konsep : $nama,
                                        'definisi' => $definisi,
                                        'ukuran' => ($ukuran !== '' && $ukuran !== '-') ? $ukuran : '',
                                        'satuan' => ($satuan !== '' && $satuan !== '-') ? $satuan : '',
                                        'klasifikasi' => ($klasifikasi !== '' && $klasifikasi !== '-') ? $klasifikasi : '',
                                    ];
                                }

                                $apiItems = $mapped;
                                $apiTotal = (int) ($json['result']['total_items'] ?? count($apiItems));
                                $apiLastPage = (int) ($json['result']['last_page'] ?? 1);
                                $apiHasMore = $apiPage < $apiLastPage;
                                $apiStatus = 'ok';

                                Cache::put($cacheKey, [
                                    'items' => $apiItems,
                                    'total' => $apiTotal,
                                    'has_more' => $apiHasMore,
                                ], 600);
                            }
                        }
                    } catch (\Throwable $e) {
                        $apiStatus = 'error';
                    }
                }
            }
        }

        return response()->json([
            'query' => $q,
            'db' => $dbItems,
            'db_total' => $dbTotal,
            'db_page' => $dbPage,
            'db_has_more' => $dbHasMore,
            'api' => $apiItems,
            'api_total' => $apiTotal,
            'api_page' => $apiPage,
            'api_has_more' => $apiHasMore,
            'api_status' => $apiStatus,
        ]);
    }

    /* Legacy routes redirect to master index */
    public function revisi() { return redirect()->route('produsen.standar-data.index'); }
    public function setuju() { return redirect()->route('produsen.standar-data.index'); }
    public function revisi_walidata() { return redirect()->route('walidata.standar-data.index'); }
    public function setuju_walidata() { return redirect()->route('walidata.standar-data.index'); }
    public function verifikasiStandarData($id) { return redirect()->route('walidata.standar-data.index'); }
    public function verify(Request $request, $id) { return redirect()->route('walidata.standar-data.index'); }
    public function getKomentar($id) { return response()->json([]); }
    public function komentar(Request $request, $id) { return response()->json(['status' => 'success']); }
}
