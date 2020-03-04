<?php


namespace App\Http\Controllers;
use App\Model\CustomerLocation;
use App\Model\Customer;
use App\Model\Direction;
use App\Model\CustomerLocationDirection;
use DB;

class CustomerLocationController extends Controller
{
    public function location($id)
    {
        $customers =Customer::find($id);
        $directions=Direction::all('id','name');

        return view('customerLocation.customerLocation',compact('customers','directions'));
    }

    public function addLocation()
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
        return redirect()->route('customers.index');
    }

    public function editLocation($id)
    {
        $directions = Direction::all();

        $customer_location = CustomerLocation::with('customer', 'direction')->find($id);

        return view('customerLocation/editLocation',compact('customer_location','directions'));
    }

    public function updateLocation($id)
    {
        try {
            DB::BeginTransaction();

            $customer_location=CustomerLocation::find($id);

            if(!$customer_location) {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $customer_location->update(Request()->only('direction_id','latitude', 'longitude', 'village','commune','district','province','home_number'));

            DB::commit();

            return redirect('customers/'.Request()->customer_id.'/edit');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }

    public function destroyLocation($id)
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
        return $this->ok(CustomerLocation::where('customer_id', request('customer_id'))->get());
    }
}