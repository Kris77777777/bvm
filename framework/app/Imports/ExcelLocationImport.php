<?php

namespace App\Imports;

use App\Model\Province;
use App\Model\District;
use App\Model\Commune;
use App\Model\Village;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use DB;

class ExcelLocationImport implements ToCollection, WithStartRow, WithCalculatedFormulas
{
    public function startRow(): int
    {
        return 2;
    }

    public function collection(Collection $rows)
    {
        DB::table('provinces')->truncate();
        DB::table('districts')->truncate();
        DB::table('communes')->truncate();
        DB::table('villages')->truncate();

        set_time_limit(300);

        foreach ($rows as $row) 
        {
            $code = explode('-', $row[10]);
            $province = Province::updateOrCreate([
                    'name_kh' => $row[2],
                    'name' => $row[3], //Name in English
                    'code' => $code[0]
                ], [
                    'name' => $row[3],
                    'code' => $code[0]
                ]);

            $district = District::updateOrCreate([
                'name_kh' => $row[4],
                'name' => $row[5], //Name in English
                'province_id' => $province->id,
                'code' => $code[1]
            ], [
                'name' => $row[5],
                'province_id' => $province->id,
                'code' => $code[1]
            ]);

            $commune = Commune::updateOrCreate([
                'name_kh' => $row[6],
                'name' => $row[7], //Name in English
                'district_id' => $district->id,
                'code' => $code[2]
            ], [
                'name' => $row[7],
                'district_id' => $district->id,
                'code' => $code[2]
            ]);

            $village = Village::updateOrCreate([
                'name_kh' => $row[8],
                'name' => $row[9], //Name in English
                'commune_id' => $commune->id,
                'code' => $code[3]
            ], [
                'name' => $row[9],
                'commune_id' => $commune->id,
                'code' => $code[3]
            ]);
        }
    }
}
