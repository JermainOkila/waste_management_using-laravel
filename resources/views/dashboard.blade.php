<x-app-layout>
    <x-slot name="header">
        <h2 class="flex items-center gap-3 font-semibold text-xl text-gray-800 leading-tight">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-emerald-400/20 bg-emerald-500/10 text-emerald-300" aria-hidden="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v3m0 12v3M4.2 7.2l2.1 2.1m11.4 5.4 2.1 2.1M3 12h3m12 0h3M4.2 16.8l2.1-2.1m11.4-5.4 2.1-2.1" />
                    <circle cx="12" cy="12" r="4" />
                </svg>
            </span>
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 text-red-800 p-4 rounded-lg">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (!$activeRequest)
    {{-- STATE 1: No active request --}}
    <h3 class="mb-4 flex items-center gap-2 text-lg font-bold text-emerald-50">
        <svg class="h-5 w-5 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3c-4.5 5.1-7 8.2-7 11a7 7 0 0 0 14 0c0-2.8-2.5-5.9-7-11Z" />
            <path d="M9 15a3 3 0 0 0 3 3" />
        </svg>
        Request a Pickup
    </h3>
    @livewire('pickup-request-form')
    @elseif ($activeRequest->status === 'pending_payment')
    {{-- STATE 2: Awaiting payment --}}
    <h3 class="text-lg font-bold mb-2">Complete Payment</h3>
    <p class="text-gray-600 mb-4">Pay KES {{ $activeRequest->amount }} to send your request to the admin.</p>
    @livewire('payment-button', ['pickupRequest' => $activeRequest])
    <form method="POST" action="{{ route('pickup.cancel', $activeRequest) }}" class="inline">
        @csrf
        <button class="ml-2 text-red-600 underline">Cancel Request</button>
    </form>


                @elseif ($activeRequest->status === 'paid')
                    {{-- STATE 3: Waiting for admin dispatch --}}
                    <h3 class="text-lg font-bold mb-2">Request Received</h3>
                    <p class="text-gray-600">Payment confirmed. Waiting for the admin to dispatch a truck to {{ $activeRequest->pickup_address }}.</p>

                @elseif (in_array($activeRequest->status, ['dispatched', 'in_transit']))
                    {{-- STATE 4: Live tracking placeholder --}}
                    <h3 class="text-lg font-bold mb-2">Truck On The Way 🚛</h3>
                    <p class="text-gray-600">A truck has been dispatched to {{ $activeRequest->pickup_address }}.</p>
                    @if ($activeRequest->truck && $activeRequest->truck->current_lat)
                        <div class="mt-4 p-1 bg-gray-700 rounded-lg">
                        <div id="truck-map" class="h-64 rounded-md border-2 border-gray-600" wire:ignore></div>
                        </div>

                     @push('scripts')
                        <script>
                        document.addEventListener('DOMContentLoaded', function () {
                        const map = L.map('truck-map').setView(
                        [{{ $activeRequest->truck->current_lat }}, {{ $activeRequest->truck->current_lng }}],
                        14
                    );

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                L.marker([{{ $activeRequest->truck->current_lat }}, {{ $activeRequest->truck->current_lng }}])
                    .addTo(map)
                    .bindPopup('{{ $activeRequest->truck->plate_number }}')
                    .openPopup();
            });
        </script>
    @endpush
@else
    <div class="mt-4 bg-gray-700 h-64 flex items-center justify-center rounded-lg text-gray-400">
        Truck location not available yet.
    </div>
@endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>