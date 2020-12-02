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
            $province = Province::updateOrCreate([
                    'name' => $row[0],
                ], [
                    'name' => $row[0]
                ]);

            $district = District::updateOrCreate([
                'name' => $row[1],
                'province_id' => $province->id
            ], [
                'name' => $row[1],
                'province_id' => $province->id
            ]);

            $commune = Commune::updateOrCreate([
                'name' => $row[2],
                'district_id' => $district->id
            ], [
                'name' => $row[2],
                'district_id' => $district->id
            ]);

            $village = Village::updateOrCreate([
                'name' => $row[3],
                'commune_id' => $commune->id
            ], [
                'name' => $row[3],
                'commune_id' => $commune->id,
                'government_code' => $row[4]
            ]);
        }
    }
}