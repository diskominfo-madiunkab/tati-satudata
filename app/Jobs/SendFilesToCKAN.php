<?php

namespace App\Jobs;

use App\Exports\IndikatorExport;
use App\Exports\VariabelExport;
use App\Services\CkanApi\Facades\CkanApi;
use Exception;
use GuzzleHttp\Psr7\MimeType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SendFilesToCKAN implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $data;
    private $datasetId;

    public function __construct($data, $datasetId)
    {
        $this->data = $data;
        $this->datasetId = $datasetId;
    }

    public function handle()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        // Catatan Rencana Pengembangan 2026: File Metadata.xlsx tidak perlu ikut di-export ke CKAN.
        // CKAN hanya menerima resource berkas data utama.
        // Jika berkas kosong namun data grid tabular tersedia, auto-generate file .xlsx terlebih dahulu.
        $this->data->loadMissing('berkas');
        if ($this->data->berkas->isEmpty() && !empty($this->data->data_grid_json)) {
            $grid = json_decode($this->data->data_grid_json, true);
            if (is_array($grid) && !empty($grid['headers']) && is_array($grid['headers'])) {
                $vTableId = \App\Models\VisualTable::where('id_data', $this->data->id)->value('id');
                \App\Http\Controllers\PengumpulanController::syncGridExcelToBerkas(
                    $this->data,
                    $grid['headers'],
                    $grid['rows'] ?? [],
                    $vTableId
                );
                $this->data->load('berkas');
            }
        }

        foreach ($this->data->berkas as $berkas) {
            $existsPublic = Storage::disk('public')->exists($berkas->path);
            $existsDefault = Storage::exists($berkas->path);
            if (!$existsPublic && !$existsDefault) {
                Log::error(sprintf('[SendFilesToCKAN] File not found | ID: %s - Path: %s', $this->data->id, $berkas->path));
                continue;
            }

            $fileUrl = $existsPublic
                ? safe_storage_url($berkas->path, 'public')
                : safe_storage_url($berkas->path);

            $res = CkanApi::resource()->create(array_filter([
                'package_id' => $this->datasetId,
                'url' => asset($fileUrl),
                'name' => $berkas->name,
                'format' => $ext = pathinfo($berkas->name, PATHINFO_EXTENSION),
                'mimetype' => MimeType::fromExtension($ext)
            ]));

            if (isset($res['result'])) {
                $berkas->update([
                    'resource_id' => $res['result']['id']
                ]);
            } else {
                Log::error('[SendFilesToCKAN] Failed to upload file to ckan ' . $berkas->id, [json_encode($res)]);
            }
        }
    }
}

function safe_storage_url($path, $disk = null)
{
    $url = $disk ? Storage::disk($disk)->url($path) : Storage::url($path);
    $parsed = parse_url($url);
    $encodedPath = implode('/', array_map('rawurlencode', explode('/', $parsed['path'] ?? '')));
    return asset($encodedPath);
}
