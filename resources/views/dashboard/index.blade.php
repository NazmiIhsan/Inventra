@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')

<div class="card">
       <div class="card-header bg-primary">
        <h3>Dashboard</h3>
       </div>
        <div class="card-body">
            <div class="row">

                <div class="col-4">

                    <div class="small-box bg-info">
                    <div class="inner">
                        <h3> {{$products}} </h3>
                        <p>Total Products</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-box"></i>
                    </div>
                    </div>

                </div>

                <div class="col-4">

                    <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{$totalStock}}</h3>
                        <p>Total Stocks</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    </div>

                </div>

                <div class="col-4">


                    <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{$mr ?? ''}}</h3>
                        <p>Total Requested</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    </div>

                </div>
            </div>
        </div>
    </div>



    <div class="card mt-4">
    <div class="card-header bg-primary">
        <h3 class="card-title text-white">Low Stock Products</h3>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Descripion</th>
                    <th>Stock Available</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lowstock as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>
                            <span class="badge bg-danger">LOW</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            All products are well stocked
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

    
@stop