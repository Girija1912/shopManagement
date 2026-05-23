@extends('dashboard')
@section('add_customer')

@if(session('add_customer'))
<div class="gb-4 bg-green-100 border-green-400 text-green-700 px-4 py-3 rounded relative">
    {{session('add_customer')}}
</div>
@endif
<div class="container-fluid">
    <form action="{{route('postaddCustomer')}}" method="post">
        @csrf
        <input type="text" name="customer_name" placeholder="Enter Customer Name">
        <input type="text" name="phone_number" placeholder="Enter cutomer phone number">
        <input type="submit" name="submit" value="Add Customer">
    </form>
</div>

@endsection