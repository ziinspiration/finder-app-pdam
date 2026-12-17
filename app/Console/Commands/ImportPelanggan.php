<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
class ImportPelanggan extends Command {
    protected $signature = 'finder:import {file}';
    protected $description = 'Import master pelanggan dari Excel';
    public function handle(): int {
        $file = $this->argument('file');
        if (!is_file($file)) { $this->error('File tidak ditemukan.'); return self::FAILURE; }
        $reader = IOFactory::createReaderForFile($file);
        $reader->setReadDataOnly(true);
        $reader->setLoadSheetsOnly('Sheet1');
        $book = $reader->load($file);
        $sheet = $book->getSheetByName('Sheet1');
        $headers = ['No.Samb','Nama','Alamat','Kode Golongan','Nama Golongan','Kode Diameter','Nama Diameter','Kode Rayon','Nama Rayon','Kode Wilayah','Nama Wilayah','Kode Kelurahan','Nama Kelurahan','Nama Kecamatan','No. Rekening','No.SeriMeter','Nama Kolektif','Nama Flag','Nama Status','Latitude','Longitude'];
        if (!$sheet || $sheet->rangeToArray('B5:V5')[0] !== $headers) { $this->error('Header Excel tidak sesuai.'); return self::FAILURE; }
        $fields = ['no_sambungan','nama','alamat','kode_golongan','nama_golongan','kode_diameter','nama_diameter','kode_rayon','nama_rayon','kode_wilayah','nama_wilayah','kode_kelurahan','nama_kelurahan','nama_kecamatan','no_rekening','no_seri_meter','nama_kolektif','nama_flag','nama_status','latitude','longitude'];
        $rows = []; $seen = []; $missing = 0; $now = now();
        foreach ($sheet->rangeToArray('B6:V'.$sheet->getHighestDataRow(), null, false, false) as $i => $values) {
            $values = array_map(fn($v) => trim((string)$v) === '' ? null : trim((string)$v), $values);
            if (!array_filter($values, fn($v)=>$v !== null)) continue;
            $id = $values[0];
            if (!$id || !preg_match('/^\d{5}$/D', $id) || isset($seen[$id])) { $this->error('Nomor sambungan tidak valid atau duplikat pada baris '.($i+6)); return self::FAILURE; }
            $seen[$id] = true;
            $row = array_combine($fields, $values);
            $lat = $row['latitude']; $lng = $row['longitude'];
            if (!is_numeric($lat) || !is_numeric($lng) || abs((float)$lat)>90 || abs((float)$lng)>180 || ((float)$lat===0.0 && (float)$lng===0.0)) {
                $row['latitude'] = $row['longitude'] = null; $missing++;
            }
            $row['created_at']=$now; $row['updated_at']=$now; $rows[]=$row;
        }
        if (!$rows) { $this->error('Data kosong.'); return self::FAILURE; }
        DB::transaction(function() use ($rows, $fields) {
            foreach (array_chunk($rows, 250) as $chunk) DB::table('pelanggan')->upsert($chunk, ['no_sambungan'], array_merge(array_slice($fields,1), ['updated_at']));
        });
        $book->disconnectWorksheets();
        $this->info(count($rows).' pelanggan diproses; '.$missing.' tanpa koordinat valid.');
        return self::SUCCESS;
    }
}
