<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Model\Role;
use App\Model\User;
use App\Model\Issue;
use App\Model\Order;
use App\Model\Driver;
use App\Model\Booking;
use App\Model\Product;
use App\Model\Customer;
use App\Model\Delivery;
use App\Model\Permission;
use App\Model\Compartment;
use App\Model\Maintenance;
use App\Model\VehicleModel;
use App\Exports\RoleReportExport;
use App\Exports\UserReportExport;
use App\Exports\DriverReportExport;
use App\Exports\BookingReportExport;
use App\Exports\VehicleReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CustomerReportExport;
use App\Exports\DeliveryReportExport;
use App\Exports\TripIssueReportExport;
use App\Model\ProductInventoryTracking;
use App\Exports\MaintenanceReportExport;
use App\Exports\DailyBookingReportExport;
use App\Exports\CustomerContractReportExport;
use App\Exports\EmptyCompartmentReportExport;
use App\Exports\ProductAdjustmentReportExport;

class ReportController extends Controller
{
    public function getDeliveryReport() 
    {
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';
        $status = request('status') ?? '';

        $products = Product::approved()->get();
        $data = Delivery::select('*')
            ->with(['orders' => function($q) {
                return $q->with('location', 'customer', 'truck', 'driver');
            }])
            ->when(filled($status), function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('delivery_date', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })
            ->orderBy('delivery_date', 'desc');
        $states = collect(config('delivery.states'))->take(3);

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new DeliveryReportExport($data, $products, $from_date, $to_date), 'DeliveryReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'from_date' => $from_date ?? '',
            'to_date' => $to_date ?? '',
            'status' => $status ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.delivery.index', compact('data', 'products', 'states', 'query_string'));
    }

    public function getCustomerContractReport() 
    {
        $run_date = request('run_date') ?? '';
        $data = Customer::orderBy('created_at', 'desc');

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new CustomerContractReportExport($data, $run_date), 'CustomerContractReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'run_date' => $run_date ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.customer.contract', compact('data', 'query_string'));
    }

    public function getCustomerReport() 
    {
        $run_date = request('run_date') ?? '';
        $products = Product::approved()->get();
        $data = Customer::with('province', 'premise_type', 'station_type')
            ->withCount('stations')
            ->orderBy('created_at', 'desc');

        if(request('export')) {
            $data = $data->get();

            return Excel::download(new CustomerReportExport($data, $products, $run_date), 'CustomerReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'run_date' => $run_date ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.customer.info', compact('data', 'query_string', 'products'));
    }

    public function getDriverReport() 
    {
        $run_date = request('run_date') ?? '';
        $data = Driver::with(['vehicle' => function($q) {
            return $q->with('compartments');
        }])->orderBy('created_at', 'desc');

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new DriverReportExport($data, $run_date), 'DriverReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'run_date' => $run_date ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.driver.index', compact('data', 'query_string'));
    }

    public function getVehicleReport() 
    {
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';
        $compartments = Compartment::get();
        $data = VehicleModel::with('compartments')
            ->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('created_at', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })->orderBy('created_at', 'desc');

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new VehicleReportExport($data, $compartments, $from_date, $to_date), 'VehicleReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'from_date' => $from_date ?? '',
            'to_date' => $to_date ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.vehicle.index', compact('data', 'compartments', 'query_string'));
    }

    public function getProductAdjustmentReport() 
    {
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';
        $data = ProductInventoryTracking::with('stock_adjustment_type', 'product')
            ->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('created_at', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })->orderBy('created_at', 'desc');

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new ProductAdjustmentReportExport($data, $from_date, $to_date), 'ProductAdjustmentReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'from_date' => $from_date ?? '',
            'to_date' => $to_date ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.product.adjustment', compact('data', 'query_string'));
    }

    public function getMaintenanceReport() 
    {
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';
        $data = Maintenance::with('maintenance_vendors', 'repair_issue', 'vehicle')
            ->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('created_at', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })
            ->orderBy('created_at', 'desc');

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new MaintenanceReportExport($data, $from_date, $to_date), 'MaintenaceReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'from_date' => $from_date ?? '',
            'to_date' => $to_date ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.maintenance.index', compact('data', 'query_string'));
    }

    public function getBookingReport() 
    {
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';
        $products = Product::select('id', 'name')->get();

        $data = Order::select('*')
            ->join('bookings', 'bookings.id', '=', 'orders.booking_id')
            ->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('bookings.booking_date', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })->orderBy('bookings.booking_date', 'desc')
            ->groupBy('bookings.booking_date');
            
        $bookings = Booking::select('*')
            ->with('customer', 'vehicle')
            ->with(['orders' => function($q) {
                return $q->with('customer');
            }])
            ->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('booking_date', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })->orderBy('booking_date', 'desc')->get();

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new BookingReportExport($data, $from_date, $to_date, $products, $bookings), 'BookingReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'from_date' => $from_date ?? '',
            'to_date' => $to_date ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.booking.index', compact('data', 'bookings', 'query_string', 'products'));
    }

    public function getEmptyCompartmentReport() 
    {
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';
        $data = Order::select('*')
            ->join('deliveries', 'deliveries.id', '=', 'orders.delivery_id')
            ->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('deliveries.delivery_date', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })
            ->groupBy('deliveries.delivery_date')
            ->groupBy('orders.customer_location_id')
            ->orderBy('deliveries.delivery_date', 'desc');

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new EmptyCompartmentReportExport($data, $from_date, $to_date), 'EmptyCompartmentReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'from_date' => $from_date ?? '',
            'to_date' => $to_date ?? '',
        ]);

        $query_string = request()->input();

        return view('reports.delivery.empty_compartment', compact('data', 'query_string'));
    }

    public function getUserReport() 
    {
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';
        $data = User::with('manager')->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('created_at', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })
            ->orderBy('created_at', 'desc');

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new UserReportExport($data, $from_date, $to_date), 'UserReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'from_date' => $from_date ?? '',
            'to_date' => $to_date ?? '',
        ]);

        $query_string = request()->input();

        return view('reports.user.index', compact('data', 'query_string'));
    }

    public function getRoleReport() 
    {
        $role_id = request('role_id') ?? '';
        $data = User::with('roles')
            ->whereHas('roles', function($q) use ($role_id){
                $q->where('role_id', $role_id);
            });

        $permissions = Permission::with( 'module', 'action')
                            ->has('module')
                            ->has('action')
                            ->whereHas('roles', function($q) use ($role_id){
                                $q->where('role_id', $role_id);
                            })
                            ->get()
                            ->sortBy(function ($permission) {
                                return [$permission->module->sort, $permission->id];
                            })
                            ->groupBy('module.slug');

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new RoleReportExport($data, $permissions), 'RoleReport-'.Carbon::now().'.xlsx');
        }
        $data = $data->paginate(15)->appends([
            'role_id' => $role_id ?? ''
        ]);

        $roles = Role::approved()->get();
        $query_string = request()->input();

        return view('reports.user.role', compact('data', 'query_string', 'roles', 'permissions'));
    }

    public function getTripIssueReport() 
    {
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';
        $data = Issue::when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('created_at', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })
            ->where('from_type', Delivery::class)
            ->with('trip_issue', 'from', 'driver')
            ->orderBy('created_at', 'desc');

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new TripIssueReportExport($data, $from_date, $to_date), 'TripIssueReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'from_date' => $from_date ?? '',
            'to_date' => $to_date ?? '',
        ]);

        $query_string = request()->input();

        return view('reports.delivery.trip_issue', compact('data', 'query_string'));
    }

    public function getDailyBookingReport() 
    {
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';
        $products = Product::select('id', 'name')->get();

        $data = Booking::select('*')
            ->with('customer', 'vehicle')
            ->with(['orders' => function($q) {
                return $q->with('customer');
            }])
            ->when(filled($to_date), function($q) use ($from_date, $to_date){
                $q->whereBetween('booking_date', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })
            // ->groupBy('booking_date')
            // ->groupBy('vehicle_id')
            ->orderBy('booking_date', 'desc');

        if(request('export')) {
            $data = $data->get();
            
            return Excel::download(new DailyBookingReportExport($data, $from_date, $to_date, $products), 'DailyBookingReport-'.Carbon::now().'.xlsx');
        }

        $data = $data->paginate(15)->appends([
            'from_date' => $from_date ?? '',
            'to_date' => $to_date ?? '',
        ]);
        $query_string = request()->input();

        return view('reports.booking.daily', compact('data', 'query_string', 'products'));
    }
}
