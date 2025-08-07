
@extends('admin.layouts.master')
@section('content')

 <div class="container">
     <a href="{{route('admin#saleInfoList')}}" class=" text-black m-3"> <i class="fa-solid fa-arrow-left-long"></i> Back</a>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover shadow-sm ">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="col-2">Image</th>
                        <th>Name</th>
                        <th>Order Count</th>
                        <th>Product Price (each)</th>
                        <th>Total Price</th>
                    </tr>
                </thead>
                <tbody>


                    @foreach ($detail as $item)

                    <tr>

                        <td>
                            <img src="{{asset('productImage/'.$item->image)}}" class=" w-50 img-thumbnail">
                        </td>
                        <td>{{$item->product_name}}</td>
                        <td>{{$item->order_count}}</td>

                        <td>{{$item->price}}mmk</td>
                        <td>{{$item->price*$item->order_count}} mmk</td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>
    </div>
 </div>

@endsection
