<?php

namespace App\Http\Controllers;

use App\Model\Product;
use App\Model\ProductInventoryTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Flysystem\Exception;

class ProductBalanceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'qty' => 'required'
        ]);

        DB::beginTransaction();

        $product = Product::find($request->product_id);

        if(!$product) return back()->withInput()->with(['alert_message' => 'Can not add new Inventory Tracking']);

        ProductInventoryTracking::create([
            'product_id' => $request->product_id,
            'qty' => $request->qty,
            'note' => $request->note,
            'created_by' => auth()->user()->id,
            'physical_stock' => $product->qty,
            'actual_stock' => $product->qty + ProductInventoryTracking::where('status', 'pending')->where('product_id', $request->product_id)->sum('qty')
        ]);

        DB::commit();
        return redirect()->to('product/'. $request->product_id . '/edit#inventory-tracking-tab');
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        $product_inventory_tracking = ProductInventoryTracking::where('status', '<>', 'confirmed')->findOrFail($id);

        $product_inventory_tracking->delete();

        DB::commit();
        return redirect()->to('product/'. $product_inventory_tracking->product_id . '/edit#inventory-tracking-tab');
    }

    public function updateStatus($id, Request $request)
    {
        DB::beginTransaction();

        $status = request('status');
        if($status == 'rejected' || $status == 'confirmed') {
            if($status == 'rejected') {
                if(!checkUserPermission($request->get('user_per'), 'product-inventory-reject')) abort(403);
            } else {
                if(!checkUserPermission($request->get('user_per'), 'product-inventory-confirm')) abort(403);
            }

            $product_inventory_tracking = ProductInventoryTracking::where('status', 'pending')->findOrFail($id);

            if($status == 'confirmed') {
                $product = $product_inventory_tracking->product;

                if($product) {
                    $product->update([
                        'qty' => $product->qty + $product_inventory_tracking->qty
                    ]);
                }
            }

            $product_inventory_tracking->update(['status' => request('status')]);
        } else {
            return redirect()->back()->withErrors('Can not update inventory tracking');
        }

        DB::commit();
        return redirect()->to('product/'. $product_inventory_tracking->product_id . '/edit#inventory-tracking-tab');
    }

    public function updateReserve($id, Request $request)
    {
        try {
            DB::beginTransaction();

            $product = Product::find($id);

            if(!$product) return $this->fail('Product not found', 200);

            if($request->value < 0) return $this->fail('Reserve stock can not less than 0', 200);

            $product->update([
                'reserve_qty' => $request->value
            ]);

            session()->put('alert_message', 'Reserve stock update successfully');

            DB::commit();
            return $this->ok();
        } catch (Exception $exception) {
            DB::rollBack();
            report($exception);
            return $this->fail('Can not save reserve', 200);
        }
    }
}
