

@extends('admin.layouts.master')
@section('content')
 <!-- Begin Page Content -->
<div class="container-fluid">



    <div class="">
        <div class="row">
            <div class="col-4 offset-4">
                <div class="card">
                    <div class="card-title">
                        <a href="{{route('payment#list')}}" class="btn btn-sm bg-dark mt-2 mx-2 rounded shadow text-white">Back</a>
                    </div>
                    <div class="card-body shadow">
                        <form action="{{route('payment#update',$payment->id)}}" method="post" class="p-3 rounded">
                            @csrf
                            <label class="form-label">Account Number</label>
                                <input type="text" name="accountNumber" value="{{old('accountNumber',$payment->account_number)}}"
                                    class="form-control @error('accountNumber') is-invalid

                            @enderror"
                                    placeholder="Enter account number...">
                            @error('accountNumber')
                                <small class="invalid-feedback">{{$message}}</small>
                            @enderror


                            <label class="form-label my-2">Account Name</label>
                                <input type="text" name="accountName" value="{{old('accountName',$payment->account_name)}}"
                                    class="form-control @error('accountName') is-invalid

                            @enderror"
                                    placeholder="Enter account name...">
                            @error('accountName')
                                <small class="invalid-feedback">{{$message}}</small>
                            @enderror

                             <label class="form-label my-2">Account Type</label>
                                <input type="text" name="accountType" value="{{old('accountType',$payment->type)}}"
                                    class="form-control @error('accountType') is-invalid

                            @enderror"
                                    placeholder="Enter account type...">
                            @error('accountType')
                                <small class="invalid-feedback">{{$message}}</small>
                            @enderror

                            <input type="submit" value="Update" class="btn btn-outline-primary mt-3">
                        </form>
                    </div>
                </div>
            </div>


        </div>
    </div>

</div>
@endsection
