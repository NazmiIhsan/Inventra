@extends('adminlte::page')

@section('title', 'Staff List')

@section('content_header')
    <h1>Staff Management</h1>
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

<a href="{{ route('staff.create') }}" class="btn btn-primary mb-3">
        Add Product
    </a>

<div class="card">
    <div class="card-body">


        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>

                    <td>
                        @if($user->role == 'admin')
                            <span class="badge badge-danger">Admin</span>
                        @else
                            <span class="badge badge-info">Staff</span>
                        @endif
                    </td>

                    <td>
                        <button class="btn btn-warning btn-sm"
                            data-toggle="modal"
                            data-target="#editModal{{ $user->id }}">
                            Edit
                        </button>

                        <form id="delete-form-{{ $user->id }}"" action="{{ route('staff.destroy', $user->id) }}" 
                              method="POST" 
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $user->id }})">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>


        

    </div>
</div>


<div class="modal fade" id="editModal{{ $user->id }}">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('staff.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Edit Staff</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" 
                               value="{{ $user->name }}" 
                               class="form-control">
                    </div>

                    <div class="form-group mt-2">
                        <label>Email</label>
                        <input type="email" name="email" 
                               value="{{ $user->email }}" 
                               class="form-control">
                    </div>

                    <div class="form-group mt-2">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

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
                    text: "This staff will be deleted!",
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

@stop