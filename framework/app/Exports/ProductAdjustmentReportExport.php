<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ProductAdjustmentReportExport implements FromView
{
    public function __construct($data, $from_date, $to_date)
    {
        $this->data = $data;
        $this->from_date = $from_date;
        $this->to_date = $to_date;
    }

    public function view(): View
    {
        $data = $this->data;
        $from_date = $this->from_date;
        $to_date = $this->to_date;

        return view('exports.product_adjustment_report', compact('data', 'from_date', 'to_date'));
    }
}
