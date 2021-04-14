<?php

namespace App\Http\Controllers;

use App\Core\MediaLib;
use App\Model\Product;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use League\Flysystem\Exception;

class ProductController extends Controller
{
    public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $index['data'] = Product::when(request()->has('name'), function ($q) {

            $q->where('name','LIKE', '%' . request()->get('name') . '%');

        })->orderBy($order ?? created_at, request('sort') ?? 'desc')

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
                'price' => $request->price,
                'status' => true,
            ]);

            if(filled($request->image)) {
				$product->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
            }

            return $this->ok($product);
        } catch (Exception $exception) {
            report($exception);
            return $this->fail($e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            Product::where('id', $id)->delete();
            return redirect('/product')->with('success', 'This Product has Deleted Successfully!');;
        } catch (Exception $exception) {
            report($exception);
            return $this->fail($e->getMessage());
        }
    }

    public function edit($id)
    {
        $product = Product::with('inventory_trackings')->where('id', $id)->first();
        $product->image = asset($product->image);
        $product->booked_qty = 0; //It's static

        return view('products.edit', compact('product'));
    }

    public function update(ProductRequest $request)
    {
        try {
            $product = Product::find($request->id);
            if(!$product) {
				return $this->fail(
					__('validation.validate.not_found', [
						'attribute' => 'product'
					])
				);
            }

            $product->update([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
            ]);

            if(filled($request->image)) {
				$product->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
            }

            return $this->ok($product);
        } catch (Exception $exception) {
            report($exception);
            return $this->fail($e->getMessage());
        }
    }

    public function list()
    {
        $product=Product::where('status', 1)->all();
        return $this->ok($product ?? []);
    }
}
