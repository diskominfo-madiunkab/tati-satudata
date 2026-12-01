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
        $query = StandarData::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('konsep', 'like', "%{$search}%")
                  ->orWhere('definisi', 'like', "%{$search}%")
                  ->orWhere('ukuran', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%")
                  ->orWhere('klasifikasi', 'like', "%{$search}%");
            });
        }

        $totalStandar = StandarData::count();
        $totalDenganKode = StandarData::whereNotNull('kode')->where('kode', '!=', '')->count();
        $standarData = $query->orderBy('id', 'desc')->paginate(20)->withQueryString();

        return view('pages.contents.produsen.standart_data.index', compact('standarData', 'totalStandar', 'totalDenganKode'));
    }

    /**
     * Display Master Standar Data for Walidata (Full Management)
     */
    public function index_walidata(Request $request)
    {
        $query = StandarData::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('konsep', 'like', "%{$search}%")
                  ->orWhere('definisi', 'like', "%{$search}%")
                  ->orWhere('ukuran', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%")
                  ->orWhere('klasifikasi', 'like', "%{$search}%");
            });
        }

        $totalStandar = StandarData::count();
        $totalDenganKode = StandarData::whereNotNull('kode')->where('kode', '!=', '')->count();
        $standarData = $query->orderBy('id', 'desc')->paginate(20)->withQueryString();

        // Tarik referensi SDSN BPS melalui API DNA BPS untuk ditampilkan secara tabel
        $sdsnSearch = trim((string) $request->get('sdsn_search', ''));
        $sdsnPage = max(1, intval($request->get('sdsn_page', 1)));
        $sdsnData = [];
        $sdsnTotal = 0;
        $sdsnLastPage = 1;
        $sdsnToken = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiMzMyNzc0MzAwZjczMjdkZjU0NjE0YzU1YzVmNTVhOTlhMjdmNjFiZTIwM2M2MDBiNjk3ZWZjY2U2NTVhZmE0YjgwNmUzMWVmZGIxZmQ3MjMiLCJpYXQiOjE3NjI0ODYxMDYuMDk4MTM4LCJuYmYiOjE3NjI0ODYxMDYuMDk4MTQyLCJleHAiOjE3OTQwMjIxMDYuMDcwNDM2LCJzdWIiOiIzOTgiLCJzY29wZXMiOltdfQ.elTIU65UH0JBp-C3uwm0yCYcZ2W_EJGhhcsMimYu9QWEXEjiqUqFbhe1c9Km21OK9zYMbfAarIRhvrDGruPMBiyKUidaMiwY6zgUky9tTwdv3NE7iXvzXbMiTeTFnZm1zJYj_8JGeaD-ScrJWQtX-5_g9gtYZO9TVViK5PDv7XEWhitDVhM0sRpIKcFZYe4AGSN9qnBkjKgXO4yiqXLdZb2kqHvGsTSMPWTtQ44DK8atRYw7KZWjwsYxhtH9tFSNv_4GjpHgpenqEggZCZd1XreY_S-5U8MfctoOV1CD-llQ5BkOBxJ-znKZwSTAWbiHF13RvkLhib5s_bunqSIe2A';

        $cacheKey = 'walidata_sdsn_bps_page_' . $sdsnPage . '_' . md5($sdsnSearch);
        $sdsnResponse = Cache::remember($cacheKey, 1800, function() use ($sdsnToken, $sdsnPage, $sdsnSearch) {
            try {
                $response = Http::withToken($sdsnToken)
                    ->timeout(4)
                    ->get('https://dna.web.bps.go.id/api/sdsn/search', [
                        'length' => 15,
                        'page' => $sdsnPage,
                        'search' => $sdsnSearch,
                    ]);
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (\Throwable $e) {
                // Fail silently
            }
            return null;
        });

        if ($sdsnResponse && isset($sdsnResponse['result']['data'])) {
            $sdsnData = $sdsnResponse['result']['data'];
            $sdsnTotal = $sdsnResponse['result']['total_items'] ?? count($sdsnData);
            $sdsnLastPage = max(1, (int) ($sdsnResponse['result']['last_page'] ?? ceil($sdsnTotal / 15)));
        }

        return view('pages.contents.walidata.standart_data.index', compact(
            'standarData', 'totalStandar', 'totalDenganKode',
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
