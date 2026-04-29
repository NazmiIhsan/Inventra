@extends('adminlte::page')

@section('title', 'Add Staff')

@section('content_header')
    <h1>Add Staff</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('staff.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group mt-2">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group mt-2">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-group mt-2">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="">Select Role</option>
                    <option value="staff">Staff</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button class="btn btn-primary mt-3">Create User</button>
        </form>

    </div>
</div>

@stop