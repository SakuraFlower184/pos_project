
@extends('admin.layouts.master')
@section('content')
 <div class="container">
    <div class=" d-flex justify-content-between my-2">
        <div class=""></div>
        <div class="">
            <form action="" method="get">

                <div class="input-group">
                    <input type="text" name="searchKey" value="{{request('searchKey')}}" class=" form-control"
                        placeholder="Enter Search Key...">
                    <button type="submit" class=" btn bg-dark text-white"> <i
                            class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
              <table class="table table-hover shadow-sm ">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Date</th>
                        <th>Order code</th>
                         <th>Customer Name</th>


                    </tr>
                </thead>
                <tbody>

                    @foreach ($saleInfoList as $item)
                     <tr>
                        <td>{{$item->created_at->format('j-F-Y')}}</td>
                        <td><a href="{{route('admin#saleInfoDetails',$item->order_code)}}" class="orderCode">{{$item->order_code}}</a></td>
                        <td>{{$item->name}}</td>




                    </tr>
                    @endforeach

                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
