<?php

namespace App\Http\Controllers;

use DB;
use App\Core\MediaLib;
use App\Model\Product;
use Illuminate\Http\Request;
use League\Flysystem\Exception;
use App\Model\StockAdjustmentType;
use App\Http\Requests\ProductRequest;
use App\Model\Delivery;
use App\Model\Order;

class ProductController extends Controller
{
    public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $index['data'] = Product::when(request()->has('name'), function ($q) {

            $q->where('name','LIKE', '%' . request()->get('name') . '%');

        })->orderBy($order ?? 'created_at', request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'name' => request('name'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

        return view("products.index", $index);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(ProductRequest $request)
    {
        try { 
            $product = Product::create([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price
            ]);

            if(filled($request->image)) {
				$product->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
            }

            return $this->ok($product);
        } catch (Exception $exception) {
            report($exception);
            return $this->fail($exception->getMessage());
        }
    }
 
    public function destroy($id)
    {
        try {
            $product = Product::whereStatus(false)->find($id);
            if(!$product) {
                return $this->showNotFound();
            }

            $product->delete();
            return redirect('/product')->with('success', 'This Product was Deleted Successfully!');
        } catch (Exception $exception) {
            report($exception);
            return $this->fail($exception->getMessage());
        }
    }

    public function edit($id)
    {
        $product = Product::with('inventory_trackings', 'reserve_stock_histories')
                    ->where('id', $id)->first();

        if(!$product) {
            return $this->showNotFound();
        }
        $product->image = asset($product->image);
        $product->pending_reserve_count = $product->reserve_stock_histories()->whereStatus('pending')->count();
        $stock_adjustment_types = StockAdjustmentType::all();

        return view('products.edit', compact('product', 'stock_adjustment_types'));
    }

    public function update(ProductRequest $request)
    {
        try {
            $product = Product::find($request->id);
            if(!$product) {
				return $this->showNotFound();
            }

            $product->update([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'status' => 'pending'
            ]);

            if(filled($request->image)) {
				$product->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
            }

            return $this->ok($product);
        } catch (Exception $exception) {
            report($exception);
            return $this->fail($exception->getMessage());
        }
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = Product::find($id);

            if(!$data) {
                return $this->showNotFound();
            }

            $data->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
            ]);

            session()->put('success', 'Product has been approved successfully');
            DB::commit();

            return redirect()->to('/product');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->put('error', $e->getMessage());
        }
    }

    public function list()
    {
        $product=Product::where('status', 1)->all();
        return $this->ok($product ?? []);
    }

    public function settle($id)
    {
        try {
            DB::beginTransaction();

            $delivery_ids = Delivery::whereIn('status', ['completed', 'start_delivery', 'confirmed'])->pluck('id');
            $data = Order::where('product_id', $id)->whereIn('delivery_id', $delivery_ids)->where('is_settled', 0)->get();
            $product = Product::find($id);
            if(!$data || !$product) {
                return $this->showNotFound();
            }
            if (count($data) == 0) {
                session()->put('error', 'No confirmed order to settle');
                DB::rollBack();
                return $this->ok();
            }

            foreach ($data as $key => $value) {
                $order = Order::find($value->id);
                $order->is_settled = 1;
                $order->save();
                $product->update([
                    'qty' => $product->qty - $order->amount,
                    'booked_qty' => $product->booked_qty - $order->amount
                ]);
            }

            session()->put('success', 'Stock has been settled successfully');
            DB::commit();

            return $this->ok();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->put('error', $e->getMessage());
        }
    }
}
