@extends('dashboard')

@section('update_customer')

@if(session('update_message'))
<div>
    {{session('update_message')}}
</div>
@endif

<div>
    <form action="" method="post">
        @csrf
        <input type="text" name="customer_name" value="{{$customer->customer_name}}">
        <input type="text" name="phone_number" value="{{$customer->phone_number}}">
        <input type="submit" name="submit" value="Update Customer">
    </form>
</div>
@endsection