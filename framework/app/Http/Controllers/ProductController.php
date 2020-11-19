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
        $only_columns = ['name','code'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $index['data'] =Product::when(request()->has('search'), function ($q) {

            $q->where('name','LIKE', '%' . request()->get('search') . '%');

        })->orderBy($order ?? created_at, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
//        $data['data'] = Product::orderBy('created_at', 'desc')->paginate(request('limit') ?? 15 );
        return view("product.index", $index);
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(ProductRequest $request)
    {
        try { 
            if ($request->image != null) {
                Product::create([
                    'name' => $request->name,
                    'code' => $request->code,
                    'description' => $request->description,
                    'name_kh' => $request->name_kh,
                    'price' => $request->price,
                    'status' => '1',
                    'image' => MediaLib::getFileNameFromInput('image')
                ]);
            } else {
                Product::create([
                    'name' => $request->name,
                    'code' => $request->code,
                    'description' => $request->description,
                    'name_kh' => $request->name_kh,
                    'price' => $request->price,
                    'status' => '1',
                    'image' => ""
                ]);
            }
            return redirect('/product')->with('success', 'This Product has Created Successfully!');
        } catch (Exception $exception) {
            report($exception);
        }
    }

    public function destroy($id)
    {
        try {
            Product::where('id', $id)->delete();
            return redirect('/product')->with('success', 'This Product has Deleted Successfully!');;
        } catch (Exception $exception) {
            report($exception);
        }
    }

    public function edit($id)
    {
        $product = Product::with('inventory_trackings.created_user')->where('id', $id)->first();

        return view('product.edit', ['product' => $product]);
    }

    public function update(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'product_name' => 'required',
                'code' => 'required|unique:products,code,'.$request->id.',id',
                'product_name_kh' => 'required',
                'price' => 'required'
            ]);
            if ($request->product_image != null) {
                $image = MediaLib::getFileNameFromInput('product_image');
            } else {
                $image = $request->image_hidden;
            }

            $product = Product::find( $request->id);
            $product->update([
                'name' => $request->product_name, 
                'code' => $request->code, 
                'description' => $request->product_description, 
                'status' => 1, 
                'image' => $image,
                'name_kh' =>$request->product_name_kh,
                'price' => $request->price]);

            return redirect('/product')->with('success', 'This Product has Updated Successfully!');
        } catch (Exception $exception) {
            report($exception);
        }
    }

    public function list()
    {
        $product=Product::where('status', 1)->all();
        return $this->ok($product ?? []);
    }
}
