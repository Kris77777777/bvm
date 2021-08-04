<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Model\Order;
use App\Model\Product;
use App\Model\Customer;
use App\Model\Delivery;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DeliveryReportExport;
use App\Exports\CustomerContractReportExport;

class ReportController extends Controller
{
    public function getDeliveryReport() 
    {
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';

        $products = Product::approved()->get();
        $data = Order::with('location', 'customer', 'truck', 'driver')
            ->whereHas('delivery', function($q) {
                $q->where('status', 'completed');
            })
            ->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereHas('delivery', function($q) use ($from_date, $to_date){
                    $q->whereBetween('delivery_date', [$from_date." 00:00:00", $to_date." 23:59:59"]);
                });
            });

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new DeliveryReportExport($data, $products, $from_date, $to_date), 'DeliveryReport-'.Carbon::now().'.xlsx');
        }else {
            $data = $data->paginate(15);
        }

        $data = $data->appends([
            'from_date' => $from_date ?? '',
            'to_date' => $to_date ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.delivery.index', compact('data', 'products', 'query_string'));
    }

    public function getCustomerContractReport() 
    {
        $run_date = request('run_date') ?? '';
        $data = Customer::query();

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new CustomerContractReportExport($data, $run_date), 'CustomerContractReport-'.Carbon::now().'.xlsx');
        }else {
            $data = $data->paginate(15);
        }

        $data = $data->appends([
            'run_date' => $run_date ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.customer.contract', compact('data', 'query_string'));
    }
}
