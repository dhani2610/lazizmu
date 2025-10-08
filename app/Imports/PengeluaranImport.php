<?php

namespace App\Imports;

use App\Models\Pengeluaran;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PengeluaranImport implements ToModel, WithHeadingRow
{
    protected $bulan_tahun;

    public function __construct($bulan_tahun)
    {
        $this->bulan_tahun = $bulan_tahun;
    }

    public function model(array $row)
    {
        // dd($row);
        return new Pengeluaran([
            'tanggal' => is_numeric($row['tanggal']) ? Carbon::instance(Date::excelToDateTimeObject($row['tanggal'])) : null ,
            'keterangan' => $row['keterangan'] ?? null,
            'tipe' => $row['ziaqk'] ?? null,
            'pembayaran' => $row['pembayaran'] ?? null,
            'asnaf' => $row['asnaf'] ?? null,
            'jenis' => $row['jenis'] ?? null,
            'program' => $row['program'] ?? null,
            'kredit' => $row['kredit'] ?? null,
            'saldo' => $row['saldo'] ?? null,
            'latitude' => $row['lattitude'] ?? null,
            'longitude' => $row['longitude'] ?? null,
            'bulan_tahun' => $this->bulan_tahun,
        ]);
    }
}
