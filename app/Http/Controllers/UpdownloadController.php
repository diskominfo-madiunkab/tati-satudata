<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class UpdownloadController extends Controller
{
    public function index()
    {
        $document = Document::get();
        return view('pages.contents.administrator.download', compact('document'));
    }

    public function proses_upload(Request $request)
    {
        $isPanduan = $request->input('type') === 'PANDUAN';

        $this->validate($request, [
            'document' => $isPanduan ? 'required|mimes:pdf|max:51200' : 'required|mimes:xlsx,xls,pdf|max:20480',
            'keterangan' => 'required',
            'type' => 'required',
        ]);

        $upload = $request->file('document');
        $nama_file = date('Ymd') . '-' . $upload->getClientOriginalName();
        $path = $upload->storeAs('public/templates', $nama_file);

        if ($isPanduan) {
            $panduanDir = public_path('panduan');
            if (!is_dir($panduanDir)) {
                mkdir($panduanDir, 0755, true);
            }
            @copy(storage_path('app/' . $path), $panduanDir . '/buku-panduan-portal-satu-data.pdf');
        }

        Document::create([
            'document' => $nama_file,
            'path' => $path,
            'keterangan' => $request->keterangan,
            'type' => $request->type,
        ]);

        return redirect('/upload-download')->with('success', $isPanduan ? 'Buku Panduan Portal berhasil diperbarui!' : 'File berhasil diunggah!');
    }

    public function destroy($id)
    {
        Document::findOrFail($id)->delete();
        return redirect('/upload-download');
    }

    public function download($id)
    {
        $doc = Document::where('id', '=', $id)->firstOrFail();

        if (Storage::exists($doc->path)) {
            $downloadName = $doc->keterangan . '.' . pathinfo($doc->path, PATHINFO_EXTENSION);

            return Storage::download($doc->path, $downloadName);
        }

        abort(404, 'File tidak tersedia pada server');
    }

    public function download_template($id)
    {
        $doc = Document::where('id', '=', $id)->firstOrFail();
        // dd($doc);
        if (Storage::exists($doc->path)) {
            $downloadName = $doc->keterangan . '.' . pathinfo($doc->path, PATHINFO_EXTENSION);

            return Storage::download($doc->path, $downloadName);
        }

        abort(404, 'File tidak tersedia pada server');
    }
}
