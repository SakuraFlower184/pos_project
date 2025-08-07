
@extends('admin.layouts.master')
@section('content')
 <!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-3">
        <h1 class="h3 mb-0 text-gray-800">Payment List</h1>
        <a href="{{route('payment#list')}}" class=" btn btn-outline-primary rounded shadow-sm ml-auto">All Payment Lists</a>
        <div class="ml-2">

            <form action="{{route('payment#list')}}" method="get">

                <div class="input-group my-2">
                    <input type="text" name="searchKey" value="{{request('searchKey')}}" class=" form-control"
                        placeholder="Enter Search Key...">
                    <button type="submit" class=" btn bg-dark text-white"> <i
                            class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="">
        <div class="row">
            <div class="col-4">
                <div class="card">
                    <div class="card-body shadow">
                        <form action="{{route('payment#create')}}" method="post" class="p-3 rounded">
                            @csrf
                                 <label class="form-label">Account Number</label>
                                    <input type="text" name="accountNumber" value="{{ old('accountNumber') }}"
                                        class="form-control @error('accountNumber') is-invalid

                                @enderror"
                                        placeholder="Enter account number...">
                                @error('accountNumber')
                                    <small class="invalid-feedback">{{$message}}</small>
                                @enderror

                            <label class="form-label my-2">Account Name</label>
                                <input type="text" name="accountName" value="{{ old('accountName') }}"
                                    class="form-control @error('accountName') is-invalid

                            @enderror"
                                    placeholder="Enter account name...">
                            @error('accountName')
                                <small class="invalid-feedback">{{$message}}</small>
                            @enderror

                             <label class="form-label my-2">Account Type</label>
                                <input type="text" name="accountType" value="{{ old('accountType') }}"
                                    class="form-control @error('accountType') is-invalid

                            @enderror"
                                    placeholder="Enter account type...">
                            @error('accountType')
                                <small class="invalid-feedback">{{$message}}</small>
                            @enderror


                            <input type="submit" value="Create" class="btn btn-outline-primary mt-3">
                        </form>
                    </div>
                </div>

            </div>




           <div class="col ">

                <table class="table table-hover shadow-sm ">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>ID</th>
                            <th>AccNumber</th>
                            <th>AccName</th>
                            <th>AccType</th>
                            <th>Created Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                 @if (count($payments)!= 0)
                   @foreach ($payments as $items)
                 <tr>
                    <td>{{$items->id}}</td>
                    <td>{{$items->account_number}}</td>
                    <td>{{$items->account_name}}</td>
                    <td>{{$items->type}}</td>
                    <td>{{$items->created_at->format('j-F-Y')}}</td>
                    <td>
                        <a href="{{route('payment#edit',$items->id)}}" class="btn btn-sm btn-outline-secondary"> <i
                                class="fa-solid fa-pen-to-square"></i> </a>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteProcess({{$items->id}})"> <i
                                class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>

                   @endforeach
                         @else
                         <tr>
                            <td colspan="5">
                                <h5 class="text-muted text-center">There is no payment list</h5>
                            </td>
                        </tr>
                           @endif






                    </tbody>
                </table>

                <span class=" d-flex justify-content-end">{{$payments->links()}}</span>
            </div>
        </div>
    </div>

</div>
@endsection

@section('js-script')
<script>
   function deleteProcess($id){
     Swal.fire({
      title: "Are you sure?",
      text: "You won't be able to revert this!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes, delete it!"
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: "Deleted!",
          text: "Your file has been deleted.",
          icon: "success"
        });
        setInterval(() => {
            location.href='/admin/payment/delete/'+ $id
        }, 1000);
      }
    });
   }
</script>
@endsection





