<x-app-layout>
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 p-6">

        <!-- Welcome -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                Welcome, {{$name->name ?? 'User'}}
            </h2>
            <p class="text-gray-600 dark:text-gray-400">
                Request items from available inventory
            </p>
        </div>

       

        <!-- Product Section -->
        <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">
            Available Items
        </h3>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

    @foreach($products as $product)

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4">

            <div class="flex items-center gap-4 mb-3">

                <img src="{{ asset('storage/' . $product->image) }}"
                    class="w-14 h-14 object-cover rounded bg-gray-200">

                <div>
                    <h4 class="text-lg font-semibold text-gray-800 dark:text-white">
                        {{ $product->name }}
                    </h4>

                    <p class="text-xs text-gray-500">
                        {{ $product->description }}
                    </p>

                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Stock: 
                        <span class="font-semibold 
                            {{ $product->quantity > 0 ? 'text-green-500' : 'text-red-500' }}">
                            {{ $product->quantity }}
                        </span>
                    </p>
                </div>

            </div>

            @if($product->quantity > 0)
                <form method="POST" action="{{route('request.store')}}">
                    @csrf

                    <div class="flex items-center gap-2">
                        <input type="number" name="quantity" min="1" max="{{ $product->quantity }}" value="1"
                            class="w-16 px-2 py-1 rounded bg-gray-200 dark:bg-whitephp artisan make:model Request -m-700 text-center text-sm">

                        <button type="button" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded text-sm transition" onclick="confirmRequest(this)">
                        Request
                        </button>

                        <input type="hidden" name="product_id" value="{{$product->id}}">
                    </div>
                </form>
            @else
                <button class="bg-gray-400 text-white w-full py-1 rounded text-sm" disabled>
                    Out of Stock
                </button>
            @endif

        </div>

    @endforeach
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</div>
<div class="mt-6">
    {{ $products->links() }}
</div>

    </div>
</x-app-layout>

{{-- @if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        confirmButtonColor: '#6366f1'
    });
</script>
@endif --}}

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: '{{ session('error') }}',
        confirmButtonColor: '#ef4444'
    });
</script>
@endif

<script>
function confirmRequest(btn) {
    Swal.fire({
        title: 'Submit request?',
        text: "Are you sure?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.isConfirmed) {
            btn.closest('form').submit();
        }
    });
}
</script>