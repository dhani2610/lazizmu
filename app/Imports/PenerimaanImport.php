<?php

namespace App\Imports;

use App\Models\Penerimaan;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PenerimaanImport implements ToModel, WithHeadingRow
{
    protected $bulan_tahun;

    public function __construct($bulan_tahun)
    {
        $this->bulan_tahun = $bulan_tahun;
    }

    public function model(array $row)
    {
        return new Penerimaan([
            'kode' => $row['kode'] ?? null,
            'tanggal' => isset($row['tanggal']) && is_numeric($row['tanggal'])
                ? Carbon::instance(Date::excelToDateTimeObject($row['tanggal']))
                : ($row['tanggal'] ?? null),
            'keterangan' => $row['keterangan'] ?? null,
            'dana' => $row['dana'] ?? null,
            'program' => $row['program'] ?? null,
            'no_rekening' => $row['no_rekening'] ?? null,
            'cash_bank' => $row['cash_bank'] ?? null,
            'setoran' => $row['setoran'] ?? null,
            'saldo' => $row['saldo'] ?? null,
            'ar' => $row['ar'] ?? null,
            'bulan_tahun' => $this->bulan_tahun,
        ]);
    }
}
