<?php


namespace App\Http\Controllers;

use App\Model\CustomerLocation;
use App\Model\Customer;
use App\Model\Direction;
use App\Model\CustomerLocationDirection;
use DB;
use Illuminate\Http\Request;

class CustomerLocationController extends Controller
{
    public function create($id)
    {
//        $customers =Customer::find($id);
//        $directions=Direction::all('id','name');
          return view('customerLocation.customerLocation');
//        return view('customerLocation.customerLocation',compact('customers','directions'));
    }

    public function store()
    {
        CustomerLocation::create([
            'customer_id'=>Request()->customer_id,
            'direction_id'=>Request()->direction_id,
            'latitude' =>Request()->latitude,
            'longitude'=>Request()->longitude,
            'village' =>Request()->village,
            'commune'=>Request()->commune,
            'district'=>Request()->district,
            'province' =>Request()->province,
            'home_number'=>Request()->home_number
        ]);

        return redirect()->to('customers/' . request('customer_id') . '/edit' );
    }

    public function edit($id)
    {
        $directions = Direction::all();

        $customer_location = CustomerLocation::with('customer', 'direction')->find($id);

        return view('customerLocation/editLocation',compact('customer_location','directions'));
    }

    public function update($id)
    {
        try {
            DB::BeginTransaction();

            $customer_location=CustomerLocation::find($id);

            if(!$customer_location) {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $customer_location->update(Request()->only('direction_id','latitude', 'longitude', 'village','commune','district','province','home_number'));

            DB::commit();

            return redirect()->to('customers/' . $customer_location->customer_id . '/edit' );
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $customer_location=CustomerLocation::find($id);

            if(!$customer_location)
            {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $customer_location->delete();

            CustomerLocationDirection::where('customer_location_id',$id)->delete();

            return redirect('customers/'.Request()->customer_id.'/edit');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }

    public function listLocationByCustomer()
    {
        return $this->ok(CustomerLocation::select('customer_locations.id', 'customer_locations.direction_id', 'customer_locations.village', 'directions.name as direction_name')
                                        ->join('directions', 'directions.id', '=', 'customer_locations.direction_id', 'left')
                                        ->where('customer_id', request('customer_id'))
                                        ->get()
                        );
    }
}