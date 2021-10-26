<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class DailyBookingReportExport implements FromView
{
    public function __construct($data, $from_date, $to_date, $products)
    {
        $this->data = $data;
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->products = $products;
    }

    public function view(): View
    {
        $data = $this->data;
        $from_date = $this->from_date;
        $to_date = $this->to_date;
        $products = $this->products;

        return view('exports.daily_booking_report', compact('data', 'from_date', 'to_date', 'products'));
    }
}
