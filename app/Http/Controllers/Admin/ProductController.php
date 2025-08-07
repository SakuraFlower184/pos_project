<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    //create page
    public function createPage(){
        $categories=Category::select('id','name')->get();
        return view('admin.product.create',compact('categories'));
    }

    //create product
    public function create(Request $request){
        $this->checkValidation($request,"create");
        $data=$this->getData($request);

        if($request->hasFile('image')){
            $fileName= uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path()."/productImage/",$fileName); //store in public path
            $data['image'] = $fileName; // store in database table
        }
        Product::create($data);
        Alert::success('Success Title', 'Product Created Successfully');
        return back();

    }

    //get product data
    public function getData($request){
        return [
            'name' => $request->name,
            'category_id' =>$request->categoryId,
            'stock' => $request->stock,
            'price' => $request->price,
            'description'=>$request->description
        ];
    }

    //get product list
    public function list($action="default"){
         $products=Product::select('products.id','products.name','products.image','products.price','products.stock','products.category_id','categories.name as category_name')
                    ->leftJoin('categories','products.category_id','categories.id')
                    ->when($action == 'lowAmt',function($query){
                        $query->where('products.stock','<=',3);
                    })
                    ->when(request('searchKey'),function($query){
                        $query->whereAny(['products.name','products.price','categories.name'],'like','%'.request('searchKey').'%');
                    })
                    ->orderBy('products.created_at','desc')
                    ->get();
         return view('admin.product.list',compact('products'));
    }

    //delete product
    public function delete($id){
         $oldImage=Product::where('id',$id)->value('image');//get old image name
        // dd($oldImage);
        if(file_exists(public_path('productImage/'.$oldImage))){
             unlink(public_path('productImage/'.$oldImage)); //delete old image from public file
        }

        Product::where('id',$id)->delete();
        return back();
    }

    //edit product
    public function edit($id){
        $categories=Category::get();
       $product=Product::where('id',$id)->first();
        return view('admin.product.edit',compact('product','categories'));

    }

    //update product
    public function update(Request $request){
          $this->checkValidation($request,'update');
          $data=$this->getData($request);

          if($request->hasFile('image')){
            $oldImageName=$request->productImage;
            if(file_exists(public_path('productImage/'.$oldImageName))){
                unlink(public_path('productImage/'.$oldImageName));
            }

            $fileName= uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path()."/productImage/",$fileName); //store in public path
            $data['image'] = $fileName; // store in database table

          }else{
            $data['image'] = $request->productImage;
          }
          Product::where('id',$request->productId)->update($data);

        Alert::success('Success Title', 'Product Updated Successfully');
        return to_route('product#list');

    }

    //view detail product
    public function detail($id){


          $products=Product::leftJoin('categories','products.category_id','categories.id')
                            ->select('products.id','products.name','products.image','products.price','products.stock','products.category_id','categories.name as category_name','products.created_at','products.description','products.updated_at')
                            ->where('products.id',$id)
                            ->first();

         return view('admin.product.detail',compact('products'));
    }

    // check validation
    private function checkValidation($request,$action){
       $rules=[

        'name' => 'required|min:2|max:50|unique:products,name,'.$request->productId,
        'categoryId' => 'required',
        'price' => 'required|numeric|min:2',
        'stock' => 'required|numeric|min:1|max:999',
        'description' => 'required|max:2000',

       ];
       $rules['image'] = $action== 'create' ? 'required|file|mimes:png,jpg,jpeg,svg,gif,webp' : 'file|mimes:png,jpg,jpeg,svg,gif,webp';
       $message=[];
       $request->validate($rules,$message);
    }
}
