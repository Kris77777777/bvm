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
        try{
            $sub_customer=SubCustomer::find($request->id);
            if( $sub_customer !=null){
                SubCustomer::find($request->id)->update([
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
