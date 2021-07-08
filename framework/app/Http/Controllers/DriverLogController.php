<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\DriverLogsModel;

class DriverLogController extends Controller
{
    public function driver_logs() {
        $only_columns = ['date'];
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';

       $order = in_array(request('order'), $only_columns) ? request('order') : 'date';
       $data = DriverLogsModel::with('vehicle', 'driver')
            ->when(filled(request('name')), function ($q){
               $q->whereHas('driver', function ($query) {
                   $query->where('first_name','LIKE', '%' . request('name') . '%')
                    ->orWhere('last_name','LIKE', '%' . request('name') . '%');
               });
           })
           ->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('date', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })
           ->orderBy($order, request('sort') ?? 'desc')
           ->paginate(15)
           ->appends([
               'name' => request('name'),
               'from_date' => $from_date,
               'to_date' => $to_date,
               'sort' => request('sort'),
               'order' => request('order'),
           ]);
        $query_string = request()->input();

       return view('vehicles.driver_logs', compact('data', 'query_string'));
   }
}
