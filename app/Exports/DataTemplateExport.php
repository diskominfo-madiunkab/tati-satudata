<?php

namespace App\Exports;

use App\Models\Opd;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DataTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        $opds = Opd::select('nama_opd')
            ->whereNotIn('nama_opd', ['Adminstrator', 'Administrator', 'TATI'])
            ->orderBy('nama_opd')
            ->pluck('nama_opd')
            ->values()
            ->all();

        return [
            new DataTemplateMainSheet($opds),
            new DataTemplateReferenceSheet($opds),
        ];
    }
}

class DataTemplateMainSheet implements FromArray, WithHeadings, WithTitle, WithStyles, ShouldAutoSize, WithEvents
{
    protected array $opds;

    public function __construct(array $opds)
    {
        $this->opds = $opds;
    }

    public function title(): string
    {
        return 'Template Import Data';
    }

    public function headings(): array
    {
        return [
            'Nama Data',
            'OPD',
            'Jenis Data',
            'Sumber Referensi',
            'Klasifikasi Data',
            'Tahun',
            'Jadwal Rilis',
            'Jadwal Pemutakhiran',
            'Periode Data',
            'Level Data',
            'Kode DDD',
            'Kode DDP',
            'Kode Standar Data',
            'Nama Standar',
            'Konsep',
            'Definisi',
            'Ukuran',
            'Satuan',
            'Klasifikasi Penyajian',
            'Kategori RAD',
        ];
    }

    public function array(): array
    {
        $sampleOpd = $this->opds[0] ?? 'Dinas Komunikasi dan Informatika';
        $year = (int) date('Y');

        return [
            [
                'Contoh: Jumlah Menara Telekomunikasi Aktif',
                $sampleOpd,
                'Indikator',
                'RPJMD, RKPD',
                'Prioritas',
                $year,
                '31-12-' . $year,
                'Tahunan',
                'Tahunan',
                'Kecamatan',
                '',
                '',
                '10110023',
                'Jumlah Menara Telekomunikasi',
                'Menara Telekomunikasi',
                'Banyaknya menara telekomunikasi yang beroperasi aktif di wilayah Kabupaten Madiun',
                'Total',
                'Unit',
                'Wilayah; Tahun',
                '',
            ],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1D4ED8'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ],
            2 => [
                'font' => ['italic' => true, 'color' => ['rgb' => '475569'], 'size' => 10],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F8FAFC'],
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        $opdCount = max(1, count($this->opds));

        return [
            AfterSheet::class => function (AfterSheet $event) use ($opdCount) {
                $sheet = $event->sheet->getDelegate();
                $sheet->freezePane('A2');
                $sheet->getRowDimension(1)->setRowHeight(28);

                $sheet->getStyle('A1:T2')->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'CBD5E1'],
                        ],
                    ],
                ]);

                // Apply dropdown validations for rows 2..200
                $applyListValidation = function (string $col, string $formula) use ($sheet) {
                    for ($row = 2; $row <= 200; $row++) {
                        $validation = $sheet->getCell($col . $row)->getDataValidation();
                        $validation->setType(DataValidation::TYPE_LIST);
                        $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
                        $validation->setAllowBlank(true);
                        $validation->setShowInputMessage(true);
                        $validation->setShowErrorMessage(true);
                        $validation->setShowDropDown(true);
                        $validation->setFormula1($formula);
                    }
                };

                // OPD dropdown from Sheet 2 column A
                $applyListValidation('B', "='Referensi OPD & Panduan'!\$A\$2:\$A\$" . ($opdCount + 1));
                $applyListValidation('C', '"Indikator,Variabel"');
                $applyListValidation('E', '"Prioritas,Non-Prioritas"');
                $applyListValidation('H', '"Tahunan,Semesteran,Triwulanan,Bulanan"');
                $applyListValidation('I', '"Tahunan,Bulanan,Triwulan,Semester"');
                $applyListValidation('J', '"Kabupaten,Kecamatan,Nama Perangkat Daerah"');
            },
        ];
    }
}

class DataTemplateReferenceSheet implements FromArray, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    protected array $opds;

    public function __construct(array $opds)
    {
        $this->opds = $opds;
    }

    public function title(): string
    {
        return 'Referensi OPD & Panduan';
    }

    public function headings(): array
    {
        return [
            'Daftar Nama OPD Valid (Salin Persis)',
            'Kolom Template',
            'Keterangan / Nilai yang Didukung',
        ];
    }

    public function array(): array
    {
        $guides = [
            ['Nama Data', 'Wajib diisi. Nama indikator/variabel (hapus baris contoh sebelum import).'],
            ['OPD', 'Wajib diisi. Pilih dari dropdown atau salin persis dari kolom A sheet ini.'],
            ['Jenis Data', 'Isi: Indikator atau Variabel (default: Indikator).'],
            ['Sumber Referensi', 'Contoh: RPJMD, RKPD, SDGs, SPM, LPPD (bisa lebih dari satu, pisahkan dengan koma).'],
            ['Klasifikasi Data', 'Isi: Prioritas atau Non-Prioritas (default: Non-Prioritas).'],
            ['Tahun', 'Wajib 4 digit tahun, contoh: ' . date('Y') . '.'],
            ['Jadwal Rilis', 'Format DD-MM-YYYY atau YYYY-MM-DD, contoh: 31-12-' . date('Y') . '.'],
            ['Jadwal Pemutakhiran', 'Isi: Tahunan, Semesteran, Triwulanan, atau Bulanan.'],
            ['Periode Data', 'Isi: Tahunan, Bulanan, Triwulan, atau Semester.'],
            ['Level Data', 'Isi: Kabupaten, Kecamatan, atau Nama Perangkat Daerah.'],
            ['Kode DDD / Kode DDP', 'Opsional. Kode Daftar Data Daerah / Prioritas.'],
            ['Kode Standar Data / Nama Standar', 'Opsional. Kode & nama standar data SDSN/internal.'],
            ['Konsep, Definisi, Ukuran, Satuan, Klasifikasi Penyajian', 'Opsional. Otomatis disinkronkan ke Standar Data & Metadata saat diimport.'],
            ['Kategori RAD', 'Opsional. Kategori Rencana Aksi Daerah (jika ada).'],
        ];

        $maxRows = max(count($this->opds), count($guides));
        $rows = [];
        for ($i = 0; $i < $maxRows; $i++) {
            $rows[] = [
                $this->opds[$i] ?? '',
                $guides[$i][0] ?? '',
                $guides[$i][1] ?? '',
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0F766E'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }
}
