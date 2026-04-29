<x-app-layout>
<div class="min-h-screen bg-gray-100 dark:bg-gray-900 p-6">

    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">
        My Requests
    </h2>

    <div class="space-y-4">

        @forelse($req as $request)
            <div class="bg-white dark:bg-white p-4 rounded-xl shadow flex justify-between items-center">

                <!-- LEFT -->
                <div>
                    <p class="text-lg font-semibold dark:text-black">
                        Request ID: {{ $request->id }}
                    </p>

                    <h3 class="text-lg font-semibold text-black">
                        {{ $request->name ?? 'Test' }}
                    </h3>


                    <p class="text-sm text-gray-400">
                        Quantity: {{ $request->quantity }}
                    </p>

                    <p class="text-xs text-gray-500">
                        {{ $request->created_at->format('d M Y, H:i') }}
                    </p>
                </div>

                <div>
                   @php
                        $statusColors = [
                            'pending' => 'bg-yellow-400 text-black',
                            'approved' => 'bg-green-500 text-black',
                            'rejected' => 'bg-red-500 text-black',
                        ];

                        $color = $statusColors[$request->status] ?? 'bg-gray-400 text-black';
                    @endphp

                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold {{ $color }}">
                        {{ strtoupper($request->status) }}
                    </span>
                </div>

            </div>
            <br>
        @empty
            <p class="text-gray-400">No requests yet.</p>
        @endforelse

    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{-- {{ $requests->links() }} --}}
    </div>

</div>
</x-app-layout>