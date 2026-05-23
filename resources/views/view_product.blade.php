@extends('dashboard')

@section('view_product')


<div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Id</th>
                <th>Product Name</th>
                <th>Product Price</th>
                <th>Product Stock</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{$product->id}}</td>
                <td>{{$product->name}}</td>
                <td>{{$product->price}}</td>
                <td>{{$product->stock}}</td>
                <td>{{$product->description}}</td>
                <td><a href="" style="color:white;text-decoration:none;padding:5px;border:1px;border-radius:10px; background-color:blue">Update</a>
                    <a href="" style="color:white;text-decoration:none;padding:5px;border:1px;border-radius:10px; background-color:Red" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection