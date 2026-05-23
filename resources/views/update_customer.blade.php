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

<style>
    form {
        width: 350px;
        margin: 60px auto;
        background: #ffffff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Input Fields */
    form input[type="text"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
        outline: none;
        box-sizing: border-box;
        transition: 0.3s;
    }

    /* Input Focus */
    form input[type="text"]:focus {
        border-color: #007bff;
        box-shadow: 0px 0px 5px rgba(0, 123, 255, 0.4);
    }

    /* Submit Button */
    form input[type="submit"] {
        width: 100%;
        padding: 12px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    /* Hover Effect */
    form input[type="submit"]:hover {
        background-color: #0056b3;
    }
</style>
@endsection