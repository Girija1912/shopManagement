@extends('dashboard')

@section('update_product')


<div>
    <h2>Update Product Details Page:</h2>
    <form action="" method="post">
        @csrf
        <input type="text" name="name" value="{{$product->name}}">
        <input type="number" name="price" value="{{$product->price}}">
        <input type="number" name="stock" value="{{$product->stock}}">
        <textarea name="description">{{$product->description}}</textarea>
        <input type="submit" name="submit" value="Update Product">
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