<?php

namespace App\Http\Controllers;

use App\Model\ProductInventoryTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class ProductBalanceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'qty' => 'required'
        ]);

        DB::beginTransaction();

        ProductInventoryTracking::create([
            'product_id' => $request->product_id,
            'qty' => $request->qty,
            'note' => $request->note,
            'created_by' => auth()->user()->id,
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

    public function updateStatus($id)
    {
        DB::beginTransaction();

        $status = request('status');
        if($status == 'rejected' || $status == 'confirmed') {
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
}
