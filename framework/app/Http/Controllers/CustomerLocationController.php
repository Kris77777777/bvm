<?php


namespace App\Http\Controllers;

use App\Core\MediaLib;
use App\Model\CustomerLocation;
use App\Model\Customer;
use App\Model\Direction;
use App\Model\CustomerLocationDirection;
use App\Model\Province;
use App\Model\District;
use App\Model\Commune;
use App\Model\Village;
use App\Model\Station;
use App\Model\SubCustomer;
use DB;
use Exception;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ExcelLocationImport;

class CustomerLocationController extends Controller
{
    public function create($id)
    {
        $customer = Customer::find($id);
        $provinces = Province::all();
        $districts = District::all();
        $communes = Commune::all();
        $villages = Village::all();
        $stations = Station::all();
        $directions = Direction::all();
        $sub_customers = SubCustomer::where('customer_id',$id)->get();

        return view('customerLocation.create',compact('customer','provinces','districts', 'communes', 'villages','stations','directions','sub_customers'));
    }

    public function store()
    {
        try{
            $image=MediaLib::generateImageBase64(Request()->logo);
            $customerLocation=CustomerLocation::create(['location_code'=>Request()->location_code,
                'customer_id'=>Request()->customer_id,
                'client_no'=>Request()->client_no,
                'number_of_location'=>Request()->number_of_location,
                'client_no_shortcut'=>Request()->client_no_shortcut,
                'station_id'=>Request()->station_id,
                'province_id'=>Request()->province_id,
                'direction_id'=>Request()->direction_id,
                'delivery_location_no'=>Request()->delivery_location_no,
                'sub_customer_id'=>Request()->sub_customer_id,
                'street_no'=>Request()->street_no,
                'village_id'=>Request()->village_id,
                'district_id'=>Request()->district_id,
                'commune_id'=>Request()->commune_id,
                'km'=>Request()->km,
                'contact_no'=>Request()->contact_no,
                'nature_of_truck_delivery'=>Request()->nature_of_truck_delivery,
                'address'=>Request()->address,
                'logo'=>$image,
                'longitude'=>Request()->longitude,
                'latitude'=>Request()->latitude,
                'mission_allowance' =>Request()->mission_allowance
            ]);

            return $this->ok($customerLocation);
        }catch (Exception $exception){
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
//            [
//            'customer_id'=>Request()->customer_id,
//            'direction_id'=>Request()->direction_id,
//            'latitude' =>Request()->latitude,
//            'longitude'=>Request()->longitude,
//            'village' =>Request()->village,
//            'commune'=>Request()->commune,
//            'district'=>Request()->district,
//            'province' =>Request()->province,
//            'home_number'=>Request()->home_number,
//            'location_code'=>Request()->
//        ]);

//        return redirect()->to('customers/' . request('customer_id') . '/edit' );
//        return redirect()->to('customers');
    }

    public function edit($id)
    {
        $provinces=Province::all();
        $districts = District::all();
        $communes = Commune::all();
        $villages = Village::all();
        $stations=Station::all();
        $directions=Direction::all();
        $customer_location = CustomerLocation::with('customer')->find($id);
        $sub_customers=SubCustomer::where('customer_id',$customer_location->customer->id)->get();
        
        return view('customerLocation/edit',compact('sub_customers','customer_location','stations','provinces', 'districts', 'communes', 'villages','directions'));
    }

    public function update($id)
    {
        try {
            $customer_location=CustomerLocation::find($id);

            if(!$customer_location) {
                return $this->fail('Customer Location not found', 200);
            }
            if(Request()->new_image == null){
                $image=Request()->old_image;
            }
            else{
                $image=MediaLib::generateImageBase64(Request()->new_image);
            }
            $customer_location->update([
                        'location_code'=>Request()->location_code,
                        'customer_id'=>Request()->customer_id,
                        'client_no'=>Request()->client_no,
                        'number_of_location'=>Request()->number_of_location,
                        'client_no_shortcut'=>Request()->client_no_shortcut,
                        'station_id'=>Request()->station_id,
                        'province_id'=>Request()->province_id,
                        'direction_id'=>Request()->direction_id,
                        'delivery_location_no'=>Request()->delivery_location_no,
                        'sub_customer_id'=>Request()->sub_customer_id,
                        'street_no'=>Request()->street_no,
                        'village_id'=>Request()->village_id,
                        'district_id'=>Request()->district_id,
                        'commune_id'=>Request()->commune_id,
                        'km'=>Request()->km,
                        'contact_no'=>Request()->contact_no,
                        'nature_of_truck_delivery'=>Request()->nature_of_truck_delivery,
                        'address'=>Request()->address,
                        'logo'=>$image,
                        'longitude'=>Request()->longitude,
                        'latitude'=>Request()->latitude,
                        'mission_allowance' => Request()->mission_allowance
                ]);
            return $this->ok();
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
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

            return redirect('customers/'.Request()->customer_id.'/edit#sub-customer-tab');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }

    public function listLocationByCustomer()
    {
        return $this->ok(CustomerLocation::select('customer_locations.id', 'customer_locations.direction_id', 'customer_locations.location_code', 'directions.name as direction_name')
                                        ->join('directions', 'directions.id', '=', 'customer_locations.direction_id', 'left')
                                        ->where('customer_id', request('customer_id'))
                                        ->get()
                        );
    }
    public function listProvince(){
        try{
        return $this->ok(Province::all());
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
    public function listStation(){
        try {
            return $this->ok(Station::all());
        }  catch (Exception $e) {
         report($e);

         return $this->fail($e->getMessage(), 500);
        }
    }


    public function exportLocation()
    {
        if(!config('import.cambodia_location')){
            echo "fail"; 
        }else{
            ini_set('memory_limit', '-1');

            $file = public_path('/images/Cambodia_Location_Update_Aug 2020 (1).xlsx');

            Excel::import(new ExcelLocationImport, $file);
            
            echo "Success";
        }
    }
}