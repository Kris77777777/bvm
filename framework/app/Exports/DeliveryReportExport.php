<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class DeliveryReportExport implements FromView
{
    public function __construct($data, $products, $from_date, $to_date)
    {
        $this->data = $data;
        $this->products = $products;
        $this->from_date = $from_date;
        $this->to_date = $to_date;
    }

    public function view(): View
    {
        $data = $this->data;
        $products = $this->products;
        $from_date = $this->from_date;
        $to_date = $this->to_date;

        return view('exports.delivery_report', compact('data', 'products', 'from_date', 'to_date'));
    }
}
