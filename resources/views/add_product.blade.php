@extends('dashboard')


@section('add_product')

@if(session('product_message'))
<div>
    {{session('product_message')}}
</div>
@endif


<div>
    <h1>ADD PRODUCT DETAILS:</h1>
    <form action="{{route('postAddProduct')}}" method="post">
        @csrf
        <input type="text" name="name" placeholder="Enter Product Name Here!">
        <input type="number" name="price" placeholder="Enter product price">
        <input type="number" name="stock" placeholder="Enter stock">
        <textarea name="description">Descriptions...</textarea>
        <input type="submit" name="submit" value="Add Product">
    </form>
</div>

<style>
    /* Form Inputs */
    form input,
    form textarea {
        width: 100%;
        padding: 12px;
        margin-top: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
        outline: none;
        box-sizing: border-box;
    }

    /* Focus Effect */
    form input:focus,
    form textarea:focus {
        border-color: #007bff;
        box-shadow: 0px 0px 5px rgba(0, 123, 255, 0.4);
    }

    /* Textarea */
    form textarea {
        height: 100px;
        resize: none;
    }

    /* Submit Button */
    form input[type="submit"] {
        background-color: #007bff;
        color: white;
        border: none;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    /* Hover Effect */
    form input[type="submit"]:hover {
        background-color: #0056b3;
    }
</style>

@endsection