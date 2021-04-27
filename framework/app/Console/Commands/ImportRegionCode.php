<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Imports\ExcelLocationImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportRegionCode extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'region:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import province, district, commune and village name with code.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->importLocation();
    }

    /**
     * Import region
     */
    public function importLocation()
    {
        ini_set('memory_limit', '-1');
        $file = public_path('/files/BVM_region_code.xlsx');

        Excel::import(new ExcelLocationImport, $file);
    }
}
