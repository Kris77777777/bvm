<?php


namespace App\Http\Controllers;
use App\Model\CustomerLocation;
use App\Model\Customer;
use App\Model\Direction;
use App\Model\CustomerLocationDirection;

class CustomerLocationController extends Controller
{
    public function location($id)
    {
        $customers =Customer::find($id);
        $directions=Direction::all('id','name');

        return view('customers.customerLocation',compact('customers','directions'));
    }

    public function addLocation(Request $request)
    {
        $customer_location=CustomerLocation::create([
            'customer_id'=>$request->customer_id,
            'latitude' =>$request->latitude,
            'longitude'=>$request->longitude,
            'village' =>$request->village,
            'commune'=>$request->commune,
            'district'=>$request->district,
            'province' =>$request->province,
            'home_number'=>$request->home_number
        ]);

        $customer_location->directions()->sync($request->direction);

        return redirect()->route('customers.index');
    }

    public function editLocation($id)
    {
        $directions = Direction::all();
        $customer_location = CustomerLocation::with('customer', 'directions')->find($id);

        return view('customers/editLocation',compact('customer_location','directions'));
    }

    public function updateLocation($id, Request $request)
    {
        try {
            DB::BeginTransaction();

            $customer_location=CustomerLocation::find($id);

            if(!$customer_location) {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $customer_location->update($request->only('latitude', 'longitude', 'village','commune','district','province','home_number'));

            $customer_location->directions()->sync($request->direction);

            DB::commit();

            return redirect('customers/'.$request->customer_id.'/edit');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }

    public function destroyLocation($id,Request $request)
    {
        try {
            DB::BeginTransaction();

            $customer_location=CustomerLocation::find($id);

            if(!$customer_location) {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $customer_location->delete();
            CustomerLocationDirection::where('customer_location_id',$id)->delete();
            DB::commit();
            return redirect('customers/'.$request->customer_id.'/edit');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }

    public function listLocationByCustomer()
    {
        return $this->ok(CustomerLocation::where('customer_id', request('customer_id'))->get());
    }
}