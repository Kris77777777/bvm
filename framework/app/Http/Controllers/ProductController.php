<?php

namespace App\Http\Controllers;
use App\Model\Product;
use Illuminate\Http\Request;
use League\Flysystem\Exception;

class ProductController extends Controller
{
    public function index(){
        $data['data'] = Product::all();
        return view("product.index", $data);
    }
    public function create(){
        return view('product.create');
    }
    public function store(Request $request) {
        $request->validate([
            'product_name'=>'required',
            'product_code'=>'required',
            'product_description'=>'',
            'product_image'=>'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);
        $product = new Product;
        $product->name = $request->get('product_name');
        $product->code=$request->get('product_code');
        $product->description=$request->get('product_description');
        $product->status='1';
        $image=$request->file('product_image');
//        dd($product->image);
        $new_imagename=rand().'.'.$image->getClientOriginalExtension();
        $product->image = '/public/images/' . $new_imagename;
        $image->move(public_path('/images'),$new_imagename);
        $product->save();
        return redirect('/product');
    }
    public function destroy($id){
        try{
            $deletedRows = Product::where('id', $id)->delete();
        }catch (Exception $exception){
            echo $exception;
        }

        return redirect('/product');
    }
}
