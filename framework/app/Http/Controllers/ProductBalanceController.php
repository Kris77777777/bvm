<?php

namespace App\Http\Controllers;

use App\Model\Product;
use Illuminate\Http\Request;
use League\Flysystem\Exception;
use App\Model\ReserveStockHistory;
use Illuminate\Support\Facades\DB;
use App\Model\ProductInventoryTracking;
use App\Http\Requests\Product\StoreInventoryTrackRequest;

class ProductBalanceController extends Controller
{
    public function store(StoreInventoryTrackRequest $request)
    {
        DB::beginTransaction();

        $product = Product::find($request->product_id);
        if(!$product) {
            return $this->fail(
                __('validation.validate.not_found', [
                    'attribute' => 'product'
                ])
            );
        }

        $stock_qty = $product->inventory_trackings()->where('status', 'pending')->sum('qty') ?? 0;

        $inventory_track = ProductInventoryTracking::create([
            'product_id' => $request->product_id,
            'stock_adjustment_type_id' => $request->stock_adjustment_type_id,
            'qty' => $request->qty,
            'note' => $request->note,
            'created_by' => auth()->user()->id,
            'physical_stock' => $product->qty,
            'actual_stock' => $product->qty + $stock_qty
        ]);

        DB::commit();

        return $this->ok($inventory_track);
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        $product_inventory_tracking = ProductInventoryTracking::where('status', '<>', 'confirmed')->findOrFail($id);

        $product_inventory_tracking->delete();

        DB::commit();
        return redirect()->to('product/'. $product_inventory_tracking->product_id . '/edit#stock_tracking');
    }

    public function updateStatus($id, Request $request)
    {
        try{
            DB::beginTransaction();

            $status = request('status');
            $product_inventory_tracking = ProductInventoryTracking::where('status', config('product.status.pending'))->findOrFail($id);
            if(!$product_inventory_tracking) {
    
                return redirect()->back()->withErrors('Can not update inventory tracking');
            }

            if($status == config('product.status.rejected')) {
                if(!checkUserPermission($request->get('user_per'), 'product-inventory-reject')) abort(403);
            } else {
                if(!checkUserPermission($request->get('user_per'), 'product-inventory-confirm')) abort(403);
            }

            if($status == config('product.status.confirmed')) {
                $product = $product_inventory_tracking->product;
                $qty = $product->qty + $product_inventory_tracking->qty;
                if($product) {
                    $product->update([
                        'qty' => $qty
                    ]);
                }
            }

            $product_inventory_tracking->update(['status' => request('status')]);
            DB::commit();

            return redirect()->to('product/'. $product_inventory_tracking->product_id . '/edit#stock_tracking');
        }catch(Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    
    }

    public function updateReserve($id, Request $request)
    {
        try {
            DB::beginTransaction();

            $product = Product::find($id);

            if(!$product) {
                return $this->fail(
					__('validation.validate.not_found', [
						'attribute' => 'product'
					])
				);
            };

            if($request->reserved_qty < 0) return $this->fail('Reserve stock can not less than 0', 200);

            ReserveStockHistory::create([
                'product_id' => $product->id,
                'qty' => $request->reserved_qty,
            ]);

            session()->put('success', 'Reserve stock update successfully');

            DB::commit();
            return $this->ok($product);
        } catch (Exception $exception) {
            DB::rollBack();
            report($exception);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function approveReserve($id, Request $request)
    {
        try {
            DB::beginTransaction();

            $reserve_stock_history = ReserveStockHistory::find($id);

            if(!$reserve_stock_history) {
                return $this->showNotFound();
            };

            $reserve_stock_history->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
            ]);

            $reserve_stock_history->product()->update([
                'reserved_qty' => $reserve_stock_history->qty ?? 0
            ]);

            session()->put('success', 'Reserve stock was approved.');

            DB::commit();
            return redirect()->to('product/'. $reserve_stock_history->product_id . '/edit#reserve_stock_history');
        } catch (Exception $exception) {
            DB::rollBack();
            report($exception);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function deleteReserve($id, Request $request)
    {
        try {
            DB::beginTransaction();

            $reserve_stock_history = ReserveStockHistory::whereStatus('pending')->find($id);

            if(!$reserve_stock_history) {
                return $this->showNotFound();
            };
            $product_id = $reserve_stock_history->product_id;

            $reserve_stock_history->delete();

            session()->put('success', 'Reserve stock was deleted.');

            DB::commit();
            return redirect()->to('product/'. $product_id . '/edit#stock_tracking');
        } catch (Exception $exception) {
            DB::rollBack();
            report($exception);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
