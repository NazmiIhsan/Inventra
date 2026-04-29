@extends('adminlte::page')

@section('title', 'Add Stock')

@section('content_header')
    <h1>Add Stock</h1>
@stop

@section('content')

<div class="card">
    

    <div class="card-body">

        <form action="{{ route('stock.store') }}" method="POST">
            @csrf

            <!-- Product Select -->
            <div class="form-group">
                <label>Product</label>
                <select name="product_id" class="form-control">
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} (Stock: {{ $product->quantity }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Quantity -->
            <div class="form-group">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" placeholder="Enter quantity">
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-success mt-2">
                Add Stock
            </button>

        </form>

    </div>
</div>

@stop