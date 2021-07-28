<?php
namespace App\Http\Controllers;
use DB;
use Auth;
// use App\Model\PartsModel;
use Carbon\Carbon;
use App\Model\User;
use App\Model\Order;
use App\Core\DateLib;
use App\Model\Driver;
use App\Model\Vendor;
use App\Model\Booking;
use App\Model\Expense;
use App\Model\Product;
use App\Model\Bookings;
use App\Model\Delivery;
use App\Model\Tracking;
use App\Model\Compartment;
use App\Model\IncomeModel;
use App\Model\Maintenance;
use App\Model\ReviewModel;
use App\Model\VehicleModel;
use App\Model\VehicleInspection;
use App\Model\ProductInventoryTracking;

class HomeController extends Controller
{
	public function index1()
	{
		if (isset($_GET['year'])) {
			$pass_year = $_GET['year'];
		} else {
			$pass_year = date("Y");
		}
		$years = DB::select(DB::raw("select distinct year(date) as years from income  union select distinct year(date) as years from expense order by years desc"));
		$y = array();
		foreach ($years as $year) {
			$y[$year->years] = $year->years;
		}
		if ($years == null) {

			$y[date('Y')] = date('Y');
		}
		$index['year_select'] = $pass_year;
		$index['years'] = $y;
		$index['drivers'] = User::whereUser_type("D")->get()->count();
		$index['reviews'] = ReviewModel::all()->count();
		$index['customers'] = User::whereUser_type("C")->get()->count();
		$index['users'] = User::whereUser_type("O")->get()->count();
		$index['vehicles'] = VehicleModel::all()->count();
		$index['vendors'] = Vendor::all()->count();
		// $index['parts'] = PartsModel::all()->count();
		$index['bookings'] = Bookings::all()->count();
		$index['customers'] = User::whereUser_type("C")->get()->count();
		$index['income'] = IncomeModel::whereRaw('year(date) = ? and month(date)=?', [date("Y"), date("n")])->sum("amount");
		$index['expense'] = Expense::whereRaw('year(date) = ? and month(date)=?', [date("Y"), date("n")])->sum("amount");
		$index['yearly_income'] = $this->yearly_income($pass_year);
		$index['yearly_expense'] = $this->yearly_expense($pass_year);
		$index['expenses'] = DB::select(DB::raw("select sum(amount) as expense, vehicle_id from expense where deleted_at is null and year(date)=" . date("Y") . " and month(date)=" . date("n") . " group by vehicle_id"));
		$vv = array();
		$all_vehicles = VehicleModel::get();
		foreach ($all_vehicles as $key) {
			$vv[$key->id] = $key->make . "-" . $key->model . "-" . $key->license_plate;
		}
		$index['vehicle_name'] = $vv;
		$products = Product::with(['inventory_trackings' => function($q) { $q->where('status', 'pending'); }])->get();
		$index['products'] = $products;

		return view('dashboard.index', $index);
	}

	public function index()
	{
		$period = '';
		$query_string = request()->input();
		$data = [];
		$product_deliveried = Product::get()->map(function($product) {
			return (object) [
				'product_name' => $product->name ?? '',
				'total_amount' => Order::period('finish_date', request('period'))->where('product_id', $product->id)->where('status', 'completed')->sum('amount')
			];
		});

		$confirmed_deliveries = Delivery::period('created_at', request('period'))->whereHas('trackings', function($q) {
			$q->where('message', trim('delivery.confirmed'));
		})
		->with(['orders' => function($q) {
			$q->with('location');
		}])->get();

		$data['total_delivery_distance'] = $confirmed_deliveries->map(function($delivery) {
												return $delivery->orders->max('location.distance');
											})->sum() ?? 0;
		$data['total_delivery_trip'] = count($confirmed_deliveries);
		$data['total_empty_compartment'] = Compartment::period('created_at', request('period'))->free()->count();
		$data['total_delivery_location'] = Order::whereHas('delivery', function($q) { $q->period('created_at', request('period'))->where('status', 'confirmed'); })->count();
		$data['total_truck_on_idle'] = VehicleModel::period('created_at', request('period'))->whereNotIn('id', Delivery::where('status', 'start_delivery')->get()->pluck('vehicle_id'))->count();
		$data['total_truck_on_delivery'] = VehicleModel::whereIn('id', Delivery::where('status', 'start_delivery')->period('created_at', request('period'))->get()->pluck('vehicle_id'))->count();
		$data['total_of_maintenance'] = Maintenance::period('created_at', request('period'))->count();
		$data['total_of_inspection'] = VehicleInspection::period('created_at', request('period'))->count();

		//Delivery mission consumption blog
		$data['total_mission_allowance'] = Delivery::period('created_at', request('period'))->confirm()->select(DB::raw('sum(mission_allowance + second_driver_mission_allowance + additional_mission_allowance) as total'))->get()->pluck('total')[0];
		$data['total_fuel_for_mission'] = Delivery::period('created_at', request('period'))->confirm()->select(DB::raw('sum(fuel_for_mission + additional_fuel_for_mission) as total'))->get()->pluck('total')[0];
		$data['total_fuel_allowance_city_detour'] = Delivery::period('created_at', request('period'))->confirm()->get()->sum('additional_fuel_for_mission');
		$allowance_products_for_pump = Product::get()->map(function($product) {
			return (object) [
				'product_name' => $product->name ?? '',
				'total_amount' => Delivery::period('created_at', request('period'))->confirm()->select(DB::raw('sum(fuel_for_mission + additional_fuel_for_mission) as total'))->where('product_id', $product->id)->get()->pluck('total')[0]
			];
		});
		$data['total_fuel_consumption'] = $allowance_products_for_pump->sum('total_amount') + $data['total_fuel_for_mission'] + $data['total_fuel_allowance_city_detour'];
		
		//Stock blog
		$consume_customer_addition_products = Product::get()->map(function($product) {
			return (object) [
				'product_name' => $product->name ?? '',
				'total_amount' => ProductInventoryTracking::period('created_at', request('period'))->where('product_id', $product->id)->where('stock_adjustment_type_id', 4)->sum('qty') //id 4 is adjustment for customer
			];
		});
		$private_truck_delivery_products = Product::get()->map(function($product) {
			return (object) [
				'product_name' => $product->name ?? '',
				'total_amount' => ProductInventoryTracking::period('created_at', request('period'))->where('product_id', $product->id)->where('stock_adjustment_type_id', 8)->sum('qty') //id 8 is delivery by private truck
			];
		});

		$morning_stock_adjustment_products = Product::get()->map(function($product) {
			return (object) [
				'product_name' => $product->name ?? '',
				'total_amount' => ProductInventoryTracking::period('created_at', request('period'))->where('product_id', $product->id)->where('stock_adjustment_type_id', 1)->sum('qty') //id 1 is morning stock adjustmen
			];
		});

		//Do block
		$total_do_deliveried = 0;
		if($product_deliveried->where('product_name', 'DO')) {
			$total_do_deliveried = $product_deliveried->sum('total_amount');
		}
		
		$total_do_allowance_for_pump = 0;
		if($allowance_products_for_pump->where('product_name', 'DO')) {
			$total_do_allowance_for_pump = $allowance_products_for_pump->sum('total_amount');
		}

		$total_do_consume_for_customer = 0;
		if($consume_customer_addition_products->where('product_name', 'DO')) {
			$total_do_consume_for_customer = $consume_customer_addition_products->sum('total_amount');
		}

		$total_do_private_truck_delivery = 0;
		if($private_truck_delivery_products->where('product_name', 'DO')) {
			$total_do_private_truck_delivery = $private_truck_delivery_products->sum('total_amount');
		}

		//EA92 block
		$total_ea92_deliveried = 0;
		if($product_deliveried->where('product_name', 'EA92')) {
			$total_ea92_deliveried = $product_deliveried->sum('total_amount');
		}
		
		$total_ea92_allowance_for_pump = 0;
		if($allowance_products_for_pump->where('product_name', 'EA92')) {
			$total_ea92_allowance_for_pump = $allowance_products_for_pump->sum('total_amount');
		}

		$total_ea92_consume_for_customer = 0;
		if($consume_customer_addition_products->where('product_name', 'EA92')) {
			$total_ea92_consume_for_customer = $consume_customer_addition_products->sum('total_amount');
		}

		$total_ea92_private_truck_delivery = 0;
		if($private_truck_delivery_products->where('product_name', 'EA92')) {
			$total_ea92_private_truck_delivery = $private_truck_delivery_products->sum('total_amount');
		}

		//EA95
		$total_ea95_deliveried = 0;
		if($product_deliveried->where('product_name', 'EA95')) {
			$total_ea95_deliveried = $product_deliveried->sum('total_amount');
		}
		
		$total_ea95_allowance_for_pump = 0;
		if($allowance_products_for_pump->where('product_name', 'EA95')) {
			$total_ea95_allowance_for_pump = $allowance_products_for_pump->sum('total_amount');
		}

		$total_ea95_consume_for_customer = 0;
		if($consume_customer_addition_products->where('product_name', 'EA95')) {
			$total_ea95_consume_for_customer = $consume_customer_addition_products->sum('total_amount');
		}

		$total_ea95_private_truck_delivery = 0;
		if($private_truck_delivery_products->where('product_name', 'EA95')) {
			$total_ea95_private_truck_delivery = $private_truck_delivery_products->sum('total_amount');
		}

		$stock_outflow_products = Product::get()->map(function($product) use(
			$data, $total_do_deliveried, $total_do_allowance_for_pump, $total_do_consume_for_customer, $total_do_private_truck_delivery,
			$total_ea92_deliveried, $total_ea92_allowance_for_pump, $total_ea92_consume_for_customer, $total_ea92_private_truck_delivery,
			$total_ea95_deliveried, $total_ea95_consume_for_customer, $total_ea95_private_truck_delivery){
			$amount = 0;
			if($product->name == 'DO') {
				$amount = $total_do_deliveried + $data['total_fuel_for_mission'] + $data['total_fuel_allowance_city_detour'] + $total_do_allowance_for_pump + $total_do_consume_for_customer + $total_do_private_truck_delivery;
			}

			if($product->name == 'EA92') {
				$amount = $total_ea92_deliveried + $total_ea92_allowance_for_pump + $total_ea92_consume_for_customer + $total_ea92_private_truck_delivery;
			}

			if($product->name == 'EA95') {
				$amount = $total_ea95_deliveried + $total_ea95_consume_for_customer + $total_ea95_private_truck_delivery;
			}

			return (object) [
				'product_name' => $product->name ?? '',
				'total_amount' => $amount
			];
		});

		$data['total_product_consumption_for_customer'] = $consume_customer_addition_products->sum('total_amount');
		$data['total_product_private_delivery'] = $private_truck_delivery_products->sum('total_amount');
		$data['total_morning_stock_adjustment'] = $morning_stock_adjustment_products->sum('total_amount');
		$data['total_cancel_booking'] =  Tracking::period('created_at', request('period'))->where('message', trim('bookings.cancelled'))->count();
		$data['total_amentment_booking'] =  Tracking::period('created_at', request('period'))->where('message', trim('bookings.updated'))->count();


		return view('dashboard.index', compact(
			'product_deliveried',
			'query_string', 
			'allowance_products_for_pump',
			'consume_customer_addition_products',
			'morning_stock_adjustment_products',
			'private_truck_delivery_products',
			'stock_outflow_products',
			'data'
		));
	}

	public function operation_dashboard()
	{
		$now = Carbon::now();
		$data = [];
		$query_string = request()->input();
		$data['total_truck_on_mission'] = Delivery::period('created_at', request('period'))->onDelivery()->count();
		$data['total_truck_on_returing_mission'] = VehicleModel::period('updated_at', request('period'))->returning()->count();
		$data['total_truck_on_idle'] = VehicleModel::period('created_at', request('period'))->whereNotIn('id', Delivery::where('status', 'start_delivery')->get()->pluck('vehicle_id'))->count();
		$data['total_truck_under_maintenace'] = Maintenance::period('request_date', request('period'))->count();
		$data['total_truck_under_inspection'] = VehicleInspection::period('inspection_date', request('period'))->count();
		$data['total_truck_repair_day_count'] = 0;
		$data['total_truck_inspection_overdue'] = 0;
		$data['total_driver_assigned_to_truck'] = Driver::period('updated_at', request('period'))->whereNotNull('vehicle_id')->count();
		$data['total_driver_not_assigned_to_truck'] = Driver::period('updated_at', request('period'))->whereNull('vehicle_id')->count();
		$data['total_driver_license_due_in_15days'] = Driver::period('license_expiry_date', request('period'))->whereDate('license_expiry_date', '>', $now)->get()->count(function($q) use($now) {
														return Carbon::parse($q->license_expiry_date)->diffInDays($now) <= 15;
													});
		$data['total_driver_license_expired'] = Driver::period('license_expiry_date', request('period'))->whereDate('license_expiry_date', '<', $now)->get()->count(function($q) use($now){
													return Carbon::parse($q->license_expiry_date)->diffInDays($now);
												});;
		$data['total_delivery_pending_confirm'] = Delivery::period('updated_at', request('period'))->whereIn('status', ['preparation', 'approved'])->count();

		return view('dashboard.index', compact('query_string', 'data'));
	}

	private function yearly_income($year)
	{
		$incomes = DB::select('select monthname(date) as mnth,sum(amount) as tot from income where year(date)=? and  deleted_at is null group by month(date)', [$year]);
		$months = ["January" => 0, "February" => 0, "March" => 0, "April" => 0, "May" => 0, "June" => 0, "July" => 0, "August" => 0, "September" => 0, "October" => 0, "November" => 0, "December" => 0];
		$income2 = array();


		foreach ($incomes as $income) {
			$income2[$income->mnth] = $income->tot;
		}
		$yr = array_merge($months, $income2);
		return implode(",", $yr);
	}

	private function yearly_expense($year)
	{
		$incomes = DB::select('select monthname(date) as mnth,sum(amount) as tot from expense where year(date)=? and  deleted_at is null group by month(date)', [$year]);
		$months = ["January" => 0, "February" => 0, "March" => 0, "April" => 0, "May" => 0, "June" => 0, "July" => 0, "August" => 0, "September" => 0, "October" => 0, "November" => 0, "December" => 0];
		$income2 = array();
		foreach ($incomes as $income) {
			$income2[$income->mnth] = $income->tot;
		}
		$yr = array_merge($months, $income2);
		return implode(",", $yr);
	}
}
