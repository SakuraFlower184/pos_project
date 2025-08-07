<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\PayHistory;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    //direct admin orderlist page
    public function orderList(){
        $orderList=Order::select('orders.count','products.id as product_id','products.stock','orders.id','users.name','orders.created_at','orders.order_code','orders.status')
                          ->leftJoin('users','users.id','orders.user_id')
                         ->leftJoin('products','orders.product_id','products.id')
                        ->groupBy('orders.order_code')
                          ->orderBy('orders.created_at','desc')
                         -> when(request('searchKey'),function($query){
                            $query->whereAny(['orders.created_at','orders.order_code','users.name'],'like','%'.request('searchKey').'%');
                        })
                         ->get();

                //dd($orderList->toArray());
        return view('admin.order.list',compact('orderList'));
    }

    //order details
    public function orderDetails($orderCode){
        $order=Order::select('users.name as user_name','users.phone','users.address','products.id as product_id','products.name as product_name','products.image','products.price','products.stock','orders.id as order_id','orders.user_id','orders.count as order_count','orders.order_code','orders.created_at')
                    ->leftJoin('products','orders.product_id','products.id')
                    ->leftJoin('users','users.id','orders.user_id')
                    ->where('orders.order_code',$orderCode)
                    ->get();

                   // dd($order->toArray());

        $status=true;
        //false - greater than stock
        foreach($order as $item){
            if($item->order_count <= $item->stock){
                $status=true;
            }
            else {
                $status=false;
                break;
            }
        }
       // dd($status);
        $paymentHistory=PayHistory::select('pay_histories.*','payments.type as payment_type')
                          -> leftJoin('payments','payments.id','pay_histories.payment_method')
                          ->  where('pay_histories.order_code',$orderCode)
                          ->first();
         return view('admin.order.detail',compact('order','paymentHistory','status'));
    }

    //order reject
    public function orderReject(Request $request){
        // logger($request->all());
        Order::where('order_code',$request->orderCode)->update([
            'status' => '2'
        ]);

        return response()->json([
           'status' => 'success' ,
           'message' => 'order reject successfully...'
        ],200);
    }

    // order status change
    public function orderStatuschange(Request $request){
         Order::where('order_code',$request->order_code)->update([
            'status' => $request->status,
        ]);

        return response()->json([
           'status' => 'success' ,
           'message' => 'order reject successfully...'
        ],200);
    }

    //order confirm
    public function orderConfirm(Request $request){
        //logger($request->all());

         Order::where('order_code',$request[0]['orderCode'])->update([
            'status' => 1,
        ]);
        foreach($request->all() as $item){
            Product::where('id',$item['productId'])->decrement('stock',$item['count']);
        }
         return response()->json([
           'status' => 'success' ,
           'message' => 'order accept successfully...'
        ],200);

    }

    public function saleInfoList(Request $request){
    $saleInfoList=Order::select('orders.count','products.id as product_id','products.stock','orders.id','users.name','orders.created_at','orders.order_code','orders.status')

        ->leftJoin('users','users.id','orders.user_id')
         ->leftJoin('products','orders.product_id','products.id')
        ->groupBy('orders.order_code')
          ->orderBy('orders.created_at','desc')
          ->whereIn('orders.status',[1])
         -> when(request('searchKey'),function($query){
            $query->whereAny(['orders.created_at','orders.order_code','users.name'],'like','%'.request('searchKey').'%');
        })
         ->get();

        // dd($saleInfoList->toArray());
        return view('admin.order.saleInformation',compact('saleInfoList'));
    }

   public function saleInfoDetails($orderCode){
     $detail=Order::select('users.name as user_name','users.phone','users.address','products.id as product_id','products.name as product_name','products.image','products.price','products.stock','orders.id as order_id','orders.user_id','orders.count as order_count','orders.order_code','orders.created_at')
    ->leftJoin('products','orders.product_id','products.id')
    ->leftJoin('users','users.id','orders.user_id')
    ->where('orders.order_code',$orderCode)
    ->get();

    return view('admin.order.saleInfodetail',compact('detail'));


   }
}
