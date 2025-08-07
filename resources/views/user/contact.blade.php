
@extends('user.layouts.master')
@section('content')
<div class="container-fluid py-5 mt-5">
<div class="container py-5">
 <div class="col-lg-7">
    <h4 style="color:#81C408">Contact us</h4>
   <div class="mt-3 py-3">
     <form action="{{route('user#contact')}}" class="" method="post">
        @csrf
        <input type="text" class="w-100 form-control border-0 py-3 mb-4" value="{{Auth::user()->name}}" disabled>
        <input type="text" name="title" class="w-100 form-control border-0 py-3 mb-4 @error('title') is-invalid @enderror" placeholder="Enter Title" value="{{old('title')}}">
         @error('title')
            <small class="invalid-feedback">{{$message}}</small>
        @enderror

        <textarea  name="message" class="w-100 form-control border-0 mb-4 py-3 @error('message') is-invalid @enderror"  rows="5" cols="10" placeholder="Your Message">{{old('message')}}</textarea>
         @error('message')
            <small class="invalid-feedback">{{$message}}</small>
        @enderror


        <button class="w-100 btn form-control border-secondary py-3 bg-white text-primary " type="submit">Submit</button>
    </form>
   </div>
</div>
</div>
</div>
@endsection
