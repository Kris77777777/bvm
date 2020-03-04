<?php


namespace App\Http\Controllers;
use App\Model\Direction;

class CustomerDirectionController extends Controller
{
    public function direction()
    {
        $directions=Direction::all();
        return view('customerDirection.customerDirectionListing',compact('directions'));
    }

    public function createDirection()
    {
        return view('customerDirection.direction');
    }

    public function addDirection(Request $request){
        try{
            Direction::create(['name'=>$request->name,'description'=>$request->description]);
            return redirect('direction');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function editDirection($id)
    {
        $direction=Direction::where('id',$id)->first();
        return view('customerDirection.editDirection',compact('direction'));
    }

    public function updateDirection(Request $request)
    {
        try {
            DB::BeginTransaction();

            $customer_direction=Direction::find($request->id);

            if(!$customer_direction)
            {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $customer_direction->update($request->only( 'name', 'description'));

            DB::commit();

            return redirect('direction');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }

    public function destroyDirection(Request $request)
    {
        Direction::where('id',$request->id)->delete();

        return redirect('direction');
    }
}