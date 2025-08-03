@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <h1 class="text-3xl font-bold mb-6">Welcome, {{ auth()->user()->name }}!</h1>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <!-- Recent Orders -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900">Recent Orders</h3>
                            <div class="mt-4">
                                @php
                                $orders = Auth::user()->cart()
                                    ->where('status', 'ordered')
                                    ->with('tool')
                                    ->latest('ordered_at')
                                    ->take(5)
                                    ->get();
                                @endphp

                                @if($orders->isEmpty())
                                    <p class="text-gray-500">No orders yet.</p>
                                @else
                                    <div class="space-y-4">
                                        @foreach($orders as $order)
                                            <div class="flex items-center justify-between border-b pb-4">
                                                <div>
                                                    <h4 class="font-medium text-gray-800">{{ $order->tool->name }}</h4>
                                                    <p class="text-sm text-gray-500">Ordered: {{ $order->ordered_at ? $order->ordered_at->format('M d, Y') : 'N/A' }}</p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="font-medium text-gray-800">₹{{ number_format($order->tool->price * $order->quantity, 2) }}</p>
                                                    <p class="text-sm text-gray-500">Qty: {{ $order->quantity }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Account Info -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900">Account Information</h3>
                            <div class="mt-4 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Name</label>
                                    <p class="mt-1 text-gray-800">{{ Auth::user()->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Email</label>
                                    <p class="mt-1 text-gray-800">{{ Auth::user()->email }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Mobile</label>
                                    <p class="mt-1 text-gray-800">{{ Auth::user()->mobile }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <a href="{{ route('tools.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900">Browse Tools</h3>
                            <p class="mt-2 text-sm text-gray-500">View our collection of farming tools and equipment.</p>
                        </div>
                    </a>
                    <a href="{{ route('cart.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900">View Cart</h3>
                            <p class="mt-2 text-sm text-gray-500">Check your cart and proceed to checkout.</p>
                        </div>
                    </a>
                </div>
            </div>
        </main>
        <div class="card rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold mb-4">Smart Farming Tips</h2>
            <ul class="list-disc list-inside text-gray-300">
                <li>Monitor soil moisture regularly</li>
                <li>Practice crop rotation</li>
                <li>Use organic fertilizers when possible</li>
                <li>Implement integrated pest management</li>
            </ul>
        </div>
    </div>
</div>
@endsection
