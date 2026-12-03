<?php

namespace App\Imports;

use App\Models\Data;
use App\Models\Opd;
use App\Models\StandarData;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;

HeadingRowFormatter::default('none');

class DataImport implements ToModel, WithHeadingRow, WithMultipleSheets
{
    public int $importedCount = 0;

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    private function getVal(array $row, array $keys, $default = null)
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row) && $row[$key] !== null && trim((string) $row[$key]) !== '') {
                return trim((string) $row[$key]);
            }
        }

        // Case-insensitive fallback on trimmed header keys
        $normalized = [];
        foreach ($row as $k => $v) {
            $normalized[strtolower(trim((string) $k))] = $v;
        }
        foreach ($keys as $key) {
            $lk = strtolower(trim($key));
            if (array_key_exists($lk, $normalized) && $normalized[$lk] !== null && trim((string) $normalized[$lk]) !== '') {
                return trim((string) $normalized[$lk]);
            }
        }

        return $default;
    }

    public function model(array $row)
    {
        $rawNamaData = $this->getVal($row, ['Nama Data']);
        if (empty($rawNamaData)) {
            return null;
        }

        // Skip untouched sample row from template
        if (stripos($rawNamaData, 'Contoh:') === 0) {
            return null;
        }

        $cleanNamaData = preg_replace('/[^\p{L}\p{N}\s\-.,_()%\/\'\"\[\]:]/u', '', strip_tags($rawNamaData));

        $opdName = $this->getVal($row, ['OPD', 'Produsen Data', 'Produsen Data (PIC)']);
        if (empty($opdName)) {
            throw new \Exception('Kolom OPD wajib diisi untuk data "' . $cleanNamaData . '".');
        }

        $cekOpd = Opd::select('id', 'nama_opd')
            ->whereRaw('LOWER(TRIM(nama_opd)) = ?', [strtolower($opdName)])
            ->first();

        if (! $cekOpd) {
            throw new \Exception('OPD "' . $opdName . '" tidak ditemukan. Pastikan nama OPD sesuai Sheet "Referensi OPD & Panduan".');
        }

        $tahun = (int) ($this->getVal($row, ['Tahun'], date('Y')));
        if ($tahun < 1900 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $existingData = Data::where('opd_id', $cekOpd->id)
            ->where('nama_data', $cleanNamaData)
            ->where('tahun', $tahun)
            ->first();

        if ($existingData) {
            throw new \Exception('Data "' . $cleanNamaData . '" tahun ' . $tahun . ' untuk OPD "' . $cekOpd->nama_opd . '" sudah terdapat pada sistem.');
        }

        // Parse Jadwal Rilis (Excel serial, DD-MM-YYYY, or YYYY-MM-DD)
        $jadwalRilisRaw = $row['Jadwal Rilis'] ?? $this->getVal($row, ['Jadwal Rilis']);
        if (is_numeric($jadwalRilisRaw)) {
            $jadwalRilis = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($jadwalRilisRaw)->format('Y-m-d');
        } elseif (! empty($jadwalRilisRaw)) {
            $strDate = trim((string) $jadwalRilisRaw);
            try {
                if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $strDate)) {
                    $jadwalRilis = Carbon::createFromFormat('d-m-Y', $strDate)->format('Y-m-d');
                } elseif (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $strDate)) {
                    $jadwalRilis = Carbon::createFromFormat('d/m/Y', $strDate)->format('Y-m-d');
                } else {
                    $jadwalRilis = Carbon::parse($strDate)->format('Y-m-d');
                }
            } catch (\Throwable $e) {
                $jadwalRilis = date('Y-m-d');
            }
        } else {
            $jadwalRilis = date('Y-m-d');
        }

        $klasifikasiRaw = (string) ($this->getVal($row, ['Klasifikasi Data', 'Data Prioritas'], ''));
        $isPrioritas = in_array(strtolower($klasifikasiRaw), ['ya', 'prioritas', '1', 'true'], true);
        $dataPrioritas = $isPrioritas ? 1 : 0;
        $klasifikasiData = $isPrioritas ? 'Prioritas' : 'Non-Prioritas';

        $jenisRaw = (string) ($this->getVal($row, ['Jenis Data'], 'Indikator'));
        $jenisData = strcasecmp($jenisRaw, 'Variabel') === 0 ? 'Variabel' : 'Indikator';

        $sumberRef = $this->getVal($row, ['Sumber Referensi', 'Sumber data', 'Sumber Data'], 'RPJMD');
        $jadwalPemutakhiran = $this->getVal($row, ['Jadwal Pemutakhiran', 'Periode Data'], 'Tahunan');
        $periodeData = $this->getVal($row, ['Periode Data', 'Jadwal Pemutakhiran'], 'Tahunan');
        $levelData = $this->getVal($row, ['Level Data'], 'Kabupaten');

        $kodeStandar = $this->getVal($row, ['Kode Standar Data']);
        $namaStandar = $this->getVal($row, ['Nama Standar']);
        $konsep = $this->getVal($row, ['Konsep']);
        $definisi = $this->getVal($row, ['Definisi']);
        $ukuran = $this->getVal($row, ['Ukuran']);
        $satuan = $this->getVal($row, ['Satuan']);
        $klasifikasiPenyajian = $this->getVal($row, ['Klasifikasi Penyajian']);

        // Auto-lengkapi dari Master Standar Data internal jika kode/nama standar cocok
        if (! empty($kodeStandar) || ! empty($namaStandar)) {
            $matchedStandar = StandarData::query()
                ->when(! empty($kodeStandar), fn ($q) => $q->where('kode', $kodeStandar))
                ->when(empty($kodeStandar) && ! empty($namaStandar), fn ($q) => $q->where('konsep', $namaStandar))
                ->first();
            if ($matchedStandar) {
                $kodeStandar = $kodeStandar ?: $matchedStandar->kode;
                $konsep = $konsep ?: $matchedStandar->konsep;
                $definisi = $definisi ?: $matchedStandar->definisi;
                $ukuran = $ukuran ?: $matchedStandar->ukuran;
                $satuan = $satuan ?: $matchedStandar->satuan;
                $klasifikasiPenyajian = $klasifikasiPenyajian ?: $matchedStandar->klasifikasi;
            }
        }

        $data = Data::create([
            'kode_ddd' => $this->getVal($row, ['Kode DDD']),
            'kode_ddp' => $this->getVal($row, ['Kode DDP']),
            'nama_data' => $cleanNamaData,
            'opd_id' => $cekOpd->id,
            'jenis_data' => $jenisData,
            'sumber_data' => $sumberRef,
            'sumber_referensi' => $sumberRef,
            'klasifikasi_data' => $klasifikasiData,
            'data_prioritas' => $dataPrioritas,
            'nama_standar' => $namaStandar,
            'kode_standar_data' => $kodeStandar,
            'konsep' => $konsep,
            'definisi' => $definisi,
            'ukuran' => $ukuran,
            'satuan' => $satuan,
            'klasifikasi_penyajian' => $klasifikasiPenyajian,
            'kategori_rad' => $this->getVal($row, ['Kategori RAD']),
            'level_data' => $levelData,
            'periode_data' => $periodeData,
            'tahun' => $tahun,
            'jadwal_rilis' => $jadwalRilis,
            'jadwal_pemutakhiran' => $jadwalPemutakhiran,
            'status_id' => Data::STATUS_DRAFT,
            'user_id' => auth()->id(),
        ]);

        // Sinkronisasi ke relasi standar_data agar langsung terbaca di Pengumpulan & Metadata
        if (! empty($konsep) || ! empty($definisi) || ! empty($ukuran) || ! empty($satuan) || ! empty($klasifikasiPenyajian) || ! empty($kodeStandar)) {
            $data->standar()->updateOrCreate(
                ['data_id' => $data->id],
                [
                    'kode' => $kodeStandar,
                    'konsep' => $konsep,
                    'definisi' => $definisi,
                    'ukuran' => $ukuran,
                    'satuan' => $satuan,
                    'klasifikasi' => $klasifikasiPenyajian,
                ]
            );
        }

        $this->importedCount++;

        activity()
            ->causedBy(auth()->id())
            ->performedOn($data)
            ->log('mengimport data : ' . $data->nama_data);

        return $data;
    }
}
