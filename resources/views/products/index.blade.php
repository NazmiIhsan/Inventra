@extends('adminlte::page')

@section('title', 'Products')

@section('content_header')
    <h1>Product List</h1>
@stop

@section('content')

@if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '{{ session('success') }}'
});
</script>
@endif

<div class="card">

    <div class="card-body">

    

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
        Add Product
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
           @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->description }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->quantity }}</td>
            <td>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" width="80" class="img-thumbnail">
                @endif
            </td>
            <td>
                <button class="btn btn-warning btn-sm"
                    data-toggle="modal"
                    data-target="#editModal{{ $product->id }}">
                    Edit
                </button>
                <form id="delete-form-{{ $product->id }}" 
                    action="{{ route('products.destroy', $product->id) }}" 
                    method="POST" 
                    style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $product->id }})">Delete</button>
                </form>
            </td>
        </tr>

        <!-- Edit Modal -->
        <div class="modal fade" id="editModal{{ $product->id }}" data-backdrop="false">
        <div class="modal-dialog">
            <div class="modal-content">

            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                <h5 class="modal-title">Edit Product</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                <input type="text" name="name" value="{{ $product->name }}" class="form-control mb-2">
                <input type="text" name="description" value="{{ $product->description }}" class="form-control mb-2">
                <input type="number" name="price" value="{{ $product->price }}" class="form-control mb-2">
                <input type="number" name="quantity" value="{{ $product->quantity }}" class="form-control mb-2">
                <input type="file" name="image" class="form-control" onchange="previewImage(event)">

                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" class="currentImage" width="80" class="mt-2">
                @endif
                
                <img class="previewImage" width="120" style="display:none;">
                <img class="currentImage" width="80">
                
                </div>

                <div class="modal-footer">
                <button class="btn btn-success">Update</button>
                </div>

            </form>

            </div>
        </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            function confirmDelete(id) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This product will be deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            }
</script>

@endforeach
        </tbody>
    </table>
@stop

</div>
</div>


<script>
function previewImage(event) {
    const input = event.target;
    const modal = input.closest('.modal');

    const preview = modal.querySelector('.previewImage');
    const current = modal.querySelector('.currentImage');

    const reader = new FileReader();

    reader.onload = function(){
        preview.src = reader.result;
        preview.style.display = 'block';
        current.style.display = 'none';
    }

    reader.readAsDataURL(input.files[0]);
}
</script>

