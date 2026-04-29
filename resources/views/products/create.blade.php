@extends('adminlte::page')

@section('title', 'Add Product')

@section('content_header')
    <h1>Add Products</h1>
@stop



@section('content')

    <div class="card">

        <div class="card-body">

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        </div>
        @endif

        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <input type="text" name="description" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" name="price" class="form-control" required>
        </div>

         <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>

         <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="image" class="form-control"  onchange="previewImage(event)" required>
        </div>

        <div class="mt-2">
            <img id="imagePreview" width="120" style="display:none;" class="img-thumbnail">
        </div>

        <button type="submit" class="btn btn-success mt-2">Save</button>
    </form>

        </div>

    </div>


    

    <script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('imagePreview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@stop