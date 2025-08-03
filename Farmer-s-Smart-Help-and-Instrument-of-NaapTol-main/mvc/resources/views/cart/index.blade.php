@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Shopping Cart</h1>
            <a href="{{ route('tools.index') }}" class="text-indigo-600 hover:text-indigo-900">Continue Shopping</a>
        </div>

        @if($cartItems->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Your cart is empty</h3>
                <p class="mt-1 text-sm text-gray-500">Start adding some tools to your cart!</p>
                <div class="mt-6">
                    <a href="{{ route('tools.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                        Browse Tools
                    </a>
                </div>
            </div>
        @else
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($cartItems as $item)
                        <li class="p-4 sm:p-6">
                            <div class="flex items-center sm:items-start">
                                <div class="flex-shrink-0 w-20 h-20 bg-gray-200 rounded-lg overflow-hidden">
                                    <img src="{{ $item->tool->image_url }}" alt="{{ $item->tool->name }}" class="w-full h-full object-center object-cover">
                                </div>

                                <div class="flex-1 ml-6">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-sm font-medium text-gray-900">
                                            <a href="{{ route('tools.show', $item->tool) }}">{{ $item->tool->name }}</a>
                                        </h3>
                                        <p class="ml-4 text-sm font-medium text-gray-900">₹{{ number_format($item->tool->price * $item->quantity, 2) }}</p>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">{{ Str::limit($item->tool->description, 100) }}</p>
                                    
                                    <div class="mt-4 flex items-center justify-between">
                                        <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center space-x-2">
                                            @csrf
                                            @method('PATCH')
                                            <label for="quantity-{{ $item->id }}" class="text-sm text-gray-600">Qty</label>
                                            <input type="number" id="quantity-{{ $item->id }}" name="quantity" value="{{ $item->quantity }}" min="1" 
                                                class="w-16 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            <button type="submit" class="text-indigo-600 hover:text-indigo-900">
                                                Update
                                            </button>
                                        </form>

                                        <form action="{{ route('cart.destroy', $item) }}" method="POST" class="flex">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="border-t border-gray-200 px-4 py-6 sm:px-6">
                    <div class="flex justify-between text-base font-medium text-gray-900">
                        <p>Subtotal</p>
                        <p>₹{{ number_format($total, 2) }}</p>
                    </div>
                    <p class="mt-0.5 text-sm text-gray-500">Shipping will be calculated at checkout.</p>
                    <div class="mt-6">
                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex justify-center items-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                                Checkout
                            </button>
                        </form>
                    </div>
                    <div class="mt-6 flex justify-center text-center text-sm text-gray-500">
                        <p>
                            or
                            <a href="{{ route('tools.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                Continue Shopping
                                <span aria-hidden="true"> &rarr;</span>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
