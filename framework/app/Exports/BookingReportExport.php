<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BookingReportExport implements FromView
{
    public function __construct($data, $from_date, $to_date, $products, $bookings)
    {
        $this->data = $data;
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->products = $products;
        $this->bookings = $bookings;
    }

    public function view(): View
    {
        $data = $this->data;
        $from_date = $this->from_date;
        $to_date = $this->to_date;
        $products = $this->products;
        $bookings = $this->bookings;

        return view('exports.booking_report', compact('data', 'from_date', 'to_date', 'products', 'bookings'));
    }
}
