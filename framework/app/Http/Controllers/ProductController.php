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
        $data['data'] = Product::all();
        return view("product.index", $data);
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(ProductRequest $request)
    {

        try {
            if ($request->product_image != null) {
                Product::create([
                    'name' => $request->product_name,
                    'code' => $request->product_code,
                    'description' => $request->product_description,
                    'name_kh' => $request->product_name_kh,
                    'description_kh' => $request->product_description_kh,
                    'status' => '1',
                    'image' => MediaLib::getFileNameFromInput('product_image')
                ]);
            } else {
                ​​Product::create([
                    'name' => $request->product_name,
                    'code' => $request->product_code,
                    'description' => $request->product_description,
                    'name_kh' => $request->product_name_kh,
                    'description_kh' => $request->product_description_kh,
                    'status' => '1',
                    'image' => ""
                ]);
            }
            return redirect('/product');
        } catch (Exception $exception) {
            report($exception);
        }
    }

    public function destroy($id)
    {
        try {
            Product::where('id', $id)->delete();
            return redirect('/product');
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
                'product_code' => 'required',
                'product_name_kh' => 'required'
            ]);
            if ($request->product_image != null) {
                $image = MediaLib::getFileNameFromInput('product_image');
            } else {
                $image = $request->image_hidden;
            }
            Product::where('id', $request->id)
                ->update(['name' => $request->product_name, 'code' => $request->product_code, 'description' => $request->product_description, 'status' => 1, 'image' => $image,'name_kh' =>$request->product_name_kh,'description_kh' => $request->product_description_kh]);

            return redirect('/product');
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
