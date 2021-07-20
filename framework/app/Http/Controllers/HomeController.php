<?php
namespace App\Http\Controllers;
use App\Model\Bookings;
use App\Model\Expense;
// use App\Model\PartsModel;
use App\Model\IncomeModel;
use App\Model\ReviewModel;
use App\Model\User;
use App\Model\Product;
use App\Model\VehicleModel;
use App\Model\Vendor;
use Auth;
use DB;

class HomeController extends Controller
{
	public function index()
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
