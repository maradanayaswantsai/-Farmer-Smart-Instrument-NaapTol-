<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = auth()->user()->cart()->with('tool')->where('status', 'pending')->get();
        $total = $cartItems->sum(function($item) {
            return $item->tool->price * $item->quantity;
        });
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Tool $tool)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $existingCart = Cart::where([
            'user_id' => auth()->id(),
            'tool_id' => $tool->id,
            'status' => 'pending'
        ])->first();

        if ($existingCart) {
            $existingCart->update([
                'quantity' => $existingCart->quantity + $request->quantity
            ]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'tool_id' => $tool->id,
                'quantity' => $request->quantity,
                'status' => 'pending'
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Tool added to cart successfully!');
    }

    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized action.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }

    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized action.');
        }

        try {
            $cart->delete();
            return back()->with('success', 'Item removed from cart!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to remove item. Please try again.');
        }
    }

    public function checkout()
    {
        DB::beginTransaction();

        try {
            $cartItems = Cart::with('tool')
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->get();

            if ($cartItems->isEmpty()) {
                return back()->with('error', 'Your cart is empty.');
            }

            // Check stock availability
            foreach ($cartItems as $item) {
                if ($item->quantity > $item->tool->stock) {
                    return back()->with('error', "Not enough stock for {$item->tool->name}.");
                }
            }

            // Update stock and mark items as ordered
            foreach ($cartItems as $item) {
                $item->tool->decrement('stock', $item->quantity);
                $item->update([
                    'status' => 'ordered',
                    'ordered_at' => now()
                ]);
            }

            DB::commit();
            return redirect()->route('dashboard')
                ->with('success', 'Order placed successfully! You can view your orders in the dashboard.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process checkout. Please try again.');
        }
    }
}
