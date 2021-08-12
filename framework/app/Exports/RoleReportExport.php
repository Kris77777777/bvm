<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class RoleReportExport implements FromView
{
    public function __construct($data, $permissions)
    {
        $this->data = $data;
        $this->permissions = $permissions;
    }

    public function view(): View
    {
        $data = $this->data;
        $permissions = $this->permissions;

        return view('exports.role_report', compact('data', 'permissions'));
    }
}
