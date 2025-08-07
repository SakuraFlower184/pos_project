

@extends('admin.layouts.master')
@section('content')
 <div class="container">
    <a href="{{route('product#list')}}" class="btn bg-dark text-white rounded shadow-sm col-2 offset-2 my-3"><i class="fa-solid fa-backward me-2"></i>Back</a>
    <div class="row">
        <div class="col-8 offset-2 card p-3 shadow-sm rounded">

            <form action="{{route('product#detail',$products->id)}}" method="post" enctype="multipart/form-data">

              @csrf

                <div class="card-body">
                    <div class="mb-3">

                            <img class="img-profile mb-1 w-25"  id="output" src="{{asset('productImage/'.$products->image)}}">

                    </div>


                    <div class="my-2">
                       <div class="row">
                           <div class="col-4">
                             <span>Product Name:</span>
                            </div>
                            <div class="col-6">
                            <span>{{$products->name}}</span>
                            </div>
                       </div>
                    </div>
                    <div class="my-2">
                       <div class="row">
                           <div class="col-4">
                             <span>Category Name:</span>
                            </div>
                            <div class="col-6">
                            <span>{{$products->category_name}}</span>
                            </div>
                       </div>
                    </div>

                    <div class="my-2">
                       <div class="row">
                           <div class="col-4">
                             <span>Price:</span>
                            </div>
                            <div class="col-6">
                            <span>{{$products->price}}</span>
                            </div>
                       </div>
                    </div>

                    <div class="my-2">
                       <div class="row">
                           <div class="col-4">
                             <span>Stock:</span>
                            </div>
                            <div class="col-6">
                            <span>{{$products->stock}}</span>
                            </div>
                       </div>
                    </div>

                    <div class="my-2">
                       <div class="row">
                           <div class="col-4">
                             <span>Description:</span>
                            </div>
                            <div class="col-6">
                            <span>{{$products->description}}</span>
                            </div>
                       </div>
                    </div>

                    <div class="my-2">
                       <div class="row">
                           <div class="col-4">
                             <span>Created_at:</span>
                            </div>
                            <div class="col-6">
                            <span>{{$products->created_at}}</span>
                            </div>
                       </div>
                    </div>

                    <div class="my-2">
                       <div class="row">
                           <div class="col-4">
                             <span>Updated_at:</span>
                            </div>
                            <div class="col-6">
                            <span>{{$products->updated_at}}</span>
                            </div>
                       </div>
                    </div>



                </div>

            </form>


        </div>

    </div>
</div>
@endsection
