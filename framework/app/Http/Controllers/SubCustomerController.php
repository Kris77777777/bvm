<?php

namespace App\Http\Controllers;

use App\Model\Customer;
use App\Model\SubCustomer;
use Illuminate\Http\Request;
use League\Flysystem\Exception;

class SubCustomerController extends Controller
{
    public function create()
    {
        return view('sub-customer.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'customer_id' => 'required',
            'name' => 'required',
            'email' => 'required|email|unique:sub_customers',
            'password' => 'required_with:password_confirmation|same:password_confirmation',
            'password_confirmation'=>'required',
            'customer_no' =>'required|unique:sub_customers',
            'phone' => 'required',
            'address'=> 'required',
            'gender'=> 'required'
        ]);
        try {
           SubCustomer::create([
                "customer_id" =>$request->customer_id,
                "name" => $request->name,
                "email" => $request->email,
                "password" => bcrypt($request->password),
                "customer_no" => $request->customer_no,
                "phone" => $request->phone,
                "address" => $request->address,
                "gender" => $request->gender
            ]);

            return redirect('customers/'.$request->customer_id.'/edit#sub-customer-tab');

        } catch (Exception $exception) {
            report($exception);
        }
    }

    public function edit($id){
        $data=SubCustomer::find($id);
        return view('sub-customer.edit',compact('data'));
    }

    public function update(Request $request){

        $request->validate([
            'customer_id' => 'required',
            'name' => 'required',
             'email' => 'required|email|unique:sub_customers,email,' .$request->id.',id',
            'customer_no' =>'required|unique:sub_customers,customer_no,'.$request->id.',id',
            'phone' => 'required',
            'address'=> 'required',
            'gender'=> 'required'
        ]);

        try{
            $sub_customer=SubCustomer::find($request->id);
            if( $sub_customer !=null){
                if($request->password !=null) {
                    SubCustomer::find($request->id)->update([
                        "customer_id" => $request->customer_id,
                        "name" => $request->name,
                        "email" => $request->email,
                        "password" => bcrypt($request->password),
                        "customer_no" => $request->customer_no,
                        "phone" => $request->phone,
                        "address" => $request->address,
                        "gender" => $request->gender
                    ]);
                }
                else{
                    SubCustomer::find($request->id)->update([
                        "customer_id" => $request->customer_id,
                        "name" => $request->name,
                        "email" => $request->email,
                        "customer_no" => $request->customer_no,
                        "phone" => $request->phone,
                        "address" => $request->address,
                        "gender" => $request->gender
                    ]);
                }
                return redirect('customers/'.$request->customer_id.'/edit#sub-customer-tab');
            }
        }catch (Exception $exception)
        {
            report($exception);
        }
    }

    public function destroy($id)
    {
        try {
            SubCustomer::where('id', $id)->delete();
            return redirect('/product');
        } catch (Exception $exception) {
            report($exception);
        }
    }

}
