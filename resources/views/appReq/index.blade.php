@extends('adminlte::page')

@section('title', 'Inventory Request')

@section('content_header')
    <h1>Inventory Request</h1>
@endsection


@section('content')

<div class="card">
    <div class="card-header bg-warning">
        <h5>Pending Request</h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>Product Request</th>
                    <th>Quantity</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pendingRequests as $request)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $request->name }}</td>
                        <td>{{ $request->pname }}</td>
                        <td>{{ $request->quantity }}</td>
                        <td>{{ $request->created_at->format('d M Y, H:i') }}</td>

                        <td>
                            <span class="badge badge-warning">PENDING</span>
                        </td>

                        <td>
                            <form action="{{ route('app.changerequest') }}" method="POST">
                                @csrf
                                <input type="hidden" name="rID" value="{{ $request->id }}">
                                <input type="hidden" name="pID" value="{{ $request->pID }}">
                                <input type="hidden" name="quantity" value="{{ $request->quantity }}">

                                <button type="submit" name="status" value="approved" class="btn btn-success btn-sm">
                                    Approve
                                </button>

                                <button type="submit" name="status" value="rejected" class="btn btn-danger btn-sm">
                                    Reject
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No Pending Request.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


<div class="card">
    <div class="card-header bg-primary">
        <h5>Changed Request</h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>Product Request</th>
                    <th>Quantity</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($changedRequests as $request)
                    @php
                        $status = Str::upper($request->status);
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $request->name }}</td>
                        <td>{{ $request->pname }}</td>
                        <td>{{ $request->quantity }}</td>
                        <td>{{ $request->created_at->format('d M Y, H:i') }}</td>

                        <td>
                            @if($request->status == 'approved')
                                <span class="badge badge-success">{{ $status }}</span>
                            @else
                                <span class="badge badge-danger">{{ $status }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No Changed Request.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection


@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: @json(session('success')),
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: @json(session('error')),
    });
</script>
@endif

@endsection
