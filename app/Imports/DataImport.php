<?php

namespace App\Imports;

use App\Models\Data;
use App\Models\Opd;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use RealRashid\SweetAlert\Facades\Alert;

HeadingRowFormatter::default('none');

class DataImport implements ToModel, WithHeadingRow, WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new DataImport,
        ];
    }

    public function model(array $row)
    {
        if (empty($row['Nama Data'])) {
            return null;
        }

        if (! isset($row['OPD'])) {
            throw new \Exception('Data tidak valid');
            // Alert::error('error', 'Data tidak valid');
        }

        $cek_opd = Opd::select('id')->where('nama_opd', '=', $row['OPD'])->first();

        if (! $cek_opd) {
            // Alert::error('error', 'OPD ' . $row['OPD']  . ' tidak ditemukan');
            throw new \Exception('OPD ' . $row['OPD'] . ' tidak ditemukan');
        }

        $existingData = Data::where('opd_id', $cek_opd->id)->where('nama_data', $row['Nama Data'])->where('tahun', $row['Tahun'])->first();
        // dd($existingData);
        if ($existingData) {
            // Alert::error('error', 'Data dengan nama ' . $row['Nama Data']  . '  sudah terdapat pada sistem');
            throw new \Exception('Data dengan nama ' . $row['Nama Data'] . '  sudah terdapat pada sistem');
        }
        $jadwalRilisRaw = $row['Jadwal Rilis'] ?? null;
        if (is_numeric($jadwalRilisRaw)) {
            $jadwalRilis = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($jadwalRilisRaw)->format('Y-m-d');
        } elseif (!empty($jadwalRilisRaw)) {
            try {
                $jadwalRilis = Carbon::createFromFormat('d-m-Y', trim((string) $jadwalRilisRaw))->format('Y-m-d');
            } catch (\Throwable $e) {
                $jadwalRilis = date('Y-m-d', strtotime((string) $jadwalRilisRaw));
            }
        } else {
            $jadwalRilis = date('Y-m-d');
        }

        $klasifikasiRaw = trim((string) ($row['Klasifikasi Data'] ?? ($row['Data Prioritas'] ?? '')));
        $isPrioritas = in_array(strtolower($klasifikasiRaw), ['ya', 'prioritas', '1', 'true'], true);
        $dataPrioritas = $isPrioritas ? 1 : 0;
        $klasifikasiData = $isPrioritas ? 'Prioritas' : 'Non-Prioritas';

        $sumberRef = $row['Sumber Referensi'] ?? ($row['Sumber data'] ?? 'RPJMD');
        $jadwalPemutakhiran = $row['Jadwal Pemutakhiran'] ?? ($row['Periode Data'] ?? 'Tahunan');

        $data = Data::create([
            'kode_ddd' => $row['Kode DDD'] ?? null,
            'kode_ddp' => $row['Kode DDP'] ?? null,
            'nama_data' => $row['Nama Data'],
            'opd_id' => $cek_opd->id,
            'jenis_data' => $row['Jenis Data'] ?? 'Indikator',
            'sumber_data' => $sumberRef,
            'sumber_referensi' => $sumberRef,
            'klasifikasi_data' => $klasifikasiData,
            'data_prioritas' => $dataPrioritas,
            'nama_standar' => $row['Nama Standar'] ?? null,
            'kode_standar_data' => $row['Kode Standar Data'] ?? null,
            'konsep' => $row['Konsep'] ?? null,
            'definisi' => $row['Definisi'] ?? null,
            'ukuran' => $row['Ukuran'] ?? null,
            'satuan' => $row['Satuan'] ?? null,
            'klasifikasi_penyajian' => $row['Klasifikasi Penyajian'] ?? null,
            'kategori_rad' => $row['Kategori RAD'] ?? null,
            'level_data' => $row['Level Data'] ?? 'Kabupaten',
            'periode_data' => $row['Periode Data'] ?? $jadwalPemutakhiran,
            'tahun' => $row['Tahun'] ?? date('Y'),
            'jadwal_rilis' => $jadwalRilis,
            'jadwal_pemutakhiran' => $jadwalPemutakhiran,
            'status_id' => Data::STATUS_DRAFT,
            'user_id' => auth()->id(),
        ]);

        // dd($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($data)
            ->log('mengimport data : ' . $data->nama_data);

        return $data;
    }
}
