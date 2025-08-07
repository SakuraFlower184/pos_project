<?php

namespace App\Http\Controllers\User;

use App\Models\Cart;
use App\Models\Rating;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PayHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    //diect user home page
    public function home(){


        $products=Product::select('products.id','products.name','products.image','products.description','products.price','products.stock','products.category_id','categories.name as category_name')
                           ->leftJoin('categories','products.category_id','categories.id')
                           ->when(request('categoryId'),function($query){
                                $query->where('products.category_id',request('categoryId'));
                           })
                           ->when(request('searchKey'),function($query){
                                $query->where('products.name','like','%'.request('searchKey').'%');
                           })

                           // min true and max true
                           ->when(request('minPrice')!= null && request('maxPrice')!= null,function($query){
                                  $query->whereBetween('products.price',[request('minPrice'),request('maxPrice')]);
                           })
                           //min true max false
                         ->when(request('minPrice')!= null && request('maxPrice')== null,function($query){
                                $query->where('products.price','>=',request('minPrice'));
                           })
                           //min false max true
                         ->when(request('minPrice')== null && request('maxPrice')!= null,function($query){
                                 $query->where('products.price','<=',request('maxPrice'));
                           })
                         //$sortingRule=explode(',',request('sortingType'));
                         //dd($sortingRule);
                         ->when(request('sortingType'),function($query){
                            $sortingRule=explode(',',request('sortingType'));
                            $query->orderBy('products.'.$sortingRule[0],$sortingRule[1]); // 0-fieldname,1-asc-desc
                         })
                           ->get();

        $categories=Category::select('id','name')->get();

      return view('user.home',compact('products','categories'));
    }

    //direct product details page
    public function productDetails($id){
        $product=Product::select('products.id','products.name','products.stock','products.description','products.image','products.price','products.stock','products.category_id','categories.name as category_name')
                        ->leftJoin('categories','products.category_id','categories.id')
                        ->where('products.id',$id)
                        ->first();
      //  $productList=Product::select('products.id','products.name','products.image','products.description','products.price','products.stock','products.category_id','categories.name as category_name')
      //         ->leftJoin('categories','products.category_id','categories.id')
      //         ->get();

      $comments=Comment::select('comments.id as comment_id','users.id as user_id','comments.created_at','comments.message','users.profile','users.name')
                         ->where('comments.product_id',$id)
                         ->leftJoin('users','users.id','comments.user_id')
                         ->orderBy('comments.created_at','desc')->get();


    $stars=Rating::where('product_id',$id)->avg('count');
    $stars=number_format($stars);

    $userRating=Rating::where('product_id',$id)->where('user_id',Auth::user()->id)->value('count');
    $userRating=number_format($userRating);
        return view('user.details',compact('product','comments','stars','userRating'));
    }

    //user comment
    public function comment(Request $request){
         Comment::create([
            'product_id' => $request->productId,
            'user_id'=> Auth::user()->id,
            'message' =>$request->comment
         ]);
         Alert::success('Success Title', 'Comment Created Successfully');
        return back();

    }

    //comment delete
    public function commentDelete($id){
        Comment::where('id',$id)->delete();
        return back();
    }

    //rating
    public function rating(Request $request){

        Rating::updateOrCreate([
            'product_id' => $request->productId,
            'user_id'=> Auth::user()->id,
        ],
        [
            'product_id' => $request->productId,
            'user_id'=> Auth::user()->id,
            'count' =>$request->productRating
         ]);
         Alert::success('Success Title', 'Rating Created Successfully');
        return back();


    }

    //direct contact Page
    public function contactPage(){
        return view('user.contact');
    }

    public function contact(Request $request){
       $this->checkValidation($request);

       Contact::create([
         'user_id' => Auth::user()->id,
         'title' => $request->title,
         'message' => $request->message

       ]);
        Alert::success('Success Title', 'Sent Successfully');
        return back();

    }
     //check  validation
    private function checkValidation($request){
      $request->validate([
        'title' =>'required',
        'message'=>'required|min:6|max:300',

      ]);
}

//cart page
public function cart(){
    $cart=Cart::select('carts.id as cart_id','carts.qty','products.name','products.id as product_id','products.image','products.price')
               ->leftJoin('products','products.id','carts.product_id')
               ->where('carts.user_id',Auth::user()->id)
               ->get();

    $pricetotal=0;
    foreach($cart as $item){
        $pricetotal+= $item->price*$item->qty;
    }
    return view('user.cart',compact('cart','pricetotal'));
}

public function addToCart(Request $request){
   // dd($request->all());
Cart::create([
    'user_id' => $request->userId,
    'product_id' => $request->productId,
    'qty' =>  $request->qty,
]);
     Alert::success('Add to cart Success', 'Add to cart Successfully');
    return back();
}

//cart delete
public function cartDelete(Request $request){
//logger($request->all()); //return array in log file

$cartId=$request['cartId'];

Cart::where('id',$cartId)->delete();
return response()->json([
    'status' => 'success',
    'message' => 'cart delete success'
]);// must be json format because of API
}

//temp storage
public function tempStorage(Request $request){
   // logger($request->all());
   $orderTemp=[];

   foreach($request->all() as $item){
        array_push($orderTemp,[
          'user_id' => $item['user_id'],
          'product_id' =>  $item['product_id'],
          'count' =>  $item['count'],
          'status' =>  $item['status'],
          'order_code' =>  $item['order_code'],
          'finalAmt' => $item['finalAmt'],
        ]);
   }
  Session::put('tempCart',$orderTemp);
    return response()->json([
        'status' => 'success',
        'message' => 'temp storage store successfully'
    ],200);

}

//direct payment page
public function paymentPage(){
   $paymentAcc=Payment::select('id','account_name','account_number','type')->orderBy('type','asc')->get();
   $orderTemp=Session::get('tempCart');
   //dd($orderTemp);
    return view('user.payment',compact('paymentAcc','orderTemp'));
}

//order product
public function order(Request $request){
     $request->validate([
        'name' => 'required|min:2',
        'phone' => 'required|numeric|min:10',
        'address' => 'required',
        'paymentType' =>  'required',
        'payslipImage' =>  'required|file|mimes:jpg,png,jpeg,svg,gif,webp',
     ]);
     $orderTemp=Session::get('tempCart');


     $paymentHistoryData=[
         'user_name' => $request->name,
         'phone' => $request->phone,
         'address' => $request->address,
         'payment_method' => $request->paymentType,
         'order_code' =>  $request->orderCode,
         'total_amt' =>   $request-> totalAmount,
     ];
     //dd($paymentHistoryData);

     if($request->hasFile('payslipImage')){
        $fileName= uniqid().$request->file('payslipImage')->getClientOriginalName();
        $request->file('payslipImage')->move(public_path()."/payslipImage/",$fileName); //store in public path
        $paymentHistoryData['payslip_image'] = $fileName; // store in database table
    }

     PayHistory::create($paymentHistoryData);

    foreach($orderTemp as $item){
        Order::create([
            'product_id' =>	$item['product_id'],
            'user_id'	=>  $item['user_id'],
            'count'	    =>  $item['count'],
            'status'	=>  $item['status'],
            'order_code' => $item['order_code'],
        ]);
        Cart::where('user_id',$item['user_id'])->where('product_id',$item['product_id'])->delete();
    }

     Alert::success('Thank for ordering', 'Order created Successfully');
    return to_route('user#orderList');

}

//direct order list page
public function orderList(){
    $orderList=Order::where('user_id',Auth::user()->id)
                    ->groupBy('order_code')
                    ->orderBy('created_at','desc')
                    ->get();
       // dd($orderList->toArray());
    return view('user.orderList',compact('orderList'));
}

}





