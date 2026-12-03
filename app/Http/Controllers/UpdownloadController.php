<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class UpdownloadController extends Controller
{
    public function index()
    {
        $document = Document::orderBy('id', 'desc')->get();
        return view('pages.contents.administrator.download', compact('document'));
    }

    public function proses_upload(Request $request)
    {
        $isPanduan = $request->input('type') === 'PANDUAN';

        $this->validate($request, [
            'document' => $isPanduan ? 'required|file|mimes:pdf|max:40960' : 'required|file|mimes:xlsx,xls,pdf|max:20480',
            'keterangan' => 'required|string|max:255',
            'type' => 'required|string|max:100',
        ], [
            'document.required' => 'Silakan pilih file yang akan diunggah.',
            'document.mimes' => $isPanduan ? 'Buku Panduan harus berupa file PDF (.pdf).' : 'Format file harus PDF, XLS, atau XLSX.',
            'document.max' => $isPanduan ? 'Ukuran file PDF maksimal 40 MB.' : 'Ukuran file maksimal 20 MB.',
        ]);

        $upload = $request->file('document');
        $safeOriginal = preg_replace('/[^A-Za-z0-9._ -]/', '_', $upload->getClientOriginalName());
        $nama_file = date('YmdHis') . '-' . $safeOriginal;
        $path = $upload->storeAs('templates', $nama_file, 'public');

        if (!$path || !Storage::disk('public')->exists($path)) {
            return redirect('/upload-download')->with('error', 'Gagal menyimpan file ke server. Periksa izin folder storage.');
        }

        if ($isPanduan) {
            $panduanDir = public_path('panduan');
            if (!is_dir($panduanDir)) {
                mkdir($panduanDir, 0755, true);
            }
            $sourceFile = Storage::disk('public')->path($path);
            $targetFile = $panduanDir . '/buku-panduan-portal-satu-data.pdf';

            if (!copy($sourceFile, $targetFile)) {
                return redirect('/upload-download')->with('error', 'File tersimpan di arsip, tetapi gagal memperbarui Buku Panduan aktif di public/panduan.');
            }
        }

        Document::create([
            'document' => $nama_file,
            'path' => $path,
            'keterangan' => $request->keterangan,
            'type' => $request->type,
        ]);

        $msg = $isPanduan ? 'Buku Panduan Portal berhasil diunggah dan diperbarui!' : 'File berhasil diunggah!';
        Alert::success('Berhasil', $msg);

        return redirect('/upload-download')->with('success', $msg);
    }

    public function destroy($id)
    {
        Document::findOrFail($id)->delete();
        return redirect('/upload-download');
    }

    public function download($id)
    {
        $doc = Document::where('id', '=', $id)->firstOrFail();

        if (Storage::disk('public')->exists($doc->path)) {
            $downloadName = $doc->keterangan . '.' . pathinfo($doc->path, PATHINFO_EXTENSION);
            return Storage::disk('public')->download($doc->path, $downloadName);
        }

        if (Storage::exists($doc->path)) {
            $downloadName = $doc->keterangan . '.' . pathinfo($doc->path, PATHINFO_EXTENSION);
            return Storage::download($doc->path, $downloadName);
        }

        abort(404, 'File tidak tersedia pada server');
    }

    public function download_template($id)
    {
        return $this->download($id);
    }
}
