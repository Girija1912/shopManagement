@extends('dashboard')

@section('view_customer')

@if(session('deleteCustomer'))
<div>
    {{session('deleteCustomer')}}
</div>
@endif

<div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Id</th>
                <th>Customer Name</th>
                <th>Phone Number</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
            <tr>
                <td>{{$customer->id}}</td>
                <td>{{$customer->customer_name}}</td>
                <td>{{$customer->phone_number}}</td>
                <td><a href="{{route('updateCustomer',$customer->id)}}" style="color:white;text-decoration:none;padding:5px;border:1px;border-radius:10px; background-color:blue">Update</a>
                    <a href="{{route('deleteCustomer',$customer->id)}}" style="color:white;text-decoration:none;padding:5px;border:1px;border-radius:10px; background-color:Red" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection