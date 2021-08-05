<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class CustomerReportExport implements FromView
{
    public function __construct($data, $products, $run_date)
    {
        $this->data = $data;
        $this->run_date = $run_date;
        $this->products = $products;
    }

    public function view(): View
    {
        $data = $this->data;
        $run_date = $this->run_date;
        $products = $this->products;

        return view('exports.customer_report', compact('data', 'run_date', 'products'));
    }
}
