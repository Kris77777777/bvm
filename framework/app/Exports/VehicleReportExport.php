<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class VehicleReportExport implements FromView
{
    public function __construct($data, $compartments, $from_date, $to_date)
    {
        $this->data = $data;
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->compartments = $compartments;
    }

    public function view(): View
    {
        $data = $this->data;
        $from_date = $this->from_date;
        $to_date = $this->to_date;
        $compartments = $this->compartments;

        return view('exports.vehicle_report', compact('data', 'compartments', 'from_date', 'to_date'));
    }
}
