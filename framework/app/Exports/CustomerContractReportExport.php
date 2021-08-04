<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class CustomerContractReportExport implements FromView
{
    public function __construct($data, $run_date)
    {
        $this->data = $data;
        $this->run_date = $run_date;
    }

    public function view(): View
    {
        $data = $this->data;
        $run_date = $this->run_date;

        return view('exports.customer_contract_report', compact('data', 'run_date'));
    }
}
