<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ToolController extends Controller
{
    /**
     * Display a listing of available tools.
     */
    public function index(Request $request)
    {
        $query = Tool::available();

        // Filter by category if provided
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Sort tools
        $sort = $request->get('sort', 'name');
        $direction = $request->get('direction', 'asc');
        $query->orderBy($sort, $direction);

        $tools = $query->paginate(12);
        $categories = Tool::distinct('category')->pluck('category');

        // Get all images in public/images/tools
        $imageFiles = collect(File::files(public_path('images/tools')))
            ->filter(function ($file) {
                return in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            })
            ->map(function ($file) {
                return 'images/tools/' . $file->getFilename();
            });

        return view('tools.index', compact('tools', 'categories', 'sort', 'direction', 'imageFiles'));
    }

    /**
     * Display the specified tool.
     */
    public function show(Tool $tool)
    {
        $relatedTools = Tool::available()
            ->where('category', $tool->category)
            ->where('id', '!=', $tool->id)
            ->limit(4)
            ->get();

        return view('tools.show', compact('tool', 'relatedTools'));
    }

    /**
     * Add a tool to the user's cart.
     */
    public function addToCart(Request $request, Tool $tool)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $tool->stock
        ]);

        // Check if tool is available
        if (!$tool->in_stock) {
            return back()->with('error', 'Sorry, this tool is currently unavailable.');
        }

        try {
            // Check for existing cart item
            $cart = Cart::firstOrNew([
                'user_id' => Auth::id(),
                'tool_id' => $tool->id,
                'status' => 'pending'
            ]);

            // Update quantity if exists, otherwise set new quantity
            if ($cart->exists) {
                $newQuantity = $cart->quantity + $request->quantity;
                if ($newQuantity > $tool->stock) {
                    return back()->with('error', 'The requested quantity exceeds available stock.');
                }
                $cart->quantity = $newQuantity;
            } else {
                $cart->quantity = $request->quantity;
            }

            $cart->save();

            return redirect()
                ->route('cart.index')
                ->with('success', 'Tool added to cart successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while adding to cart. Please try again.');
        }
    }

    /**
     * Show all tools of a specific category as a dedicated page.
     */
    public function categoryPage(Request $request, $category)
    {
        $tools = Tool::available()->where('category', $category)->paginate(12);
        $categories = Tool::distinct('category')->pluck('category');
        $sort = $request->get('sort', 'name');
        $direction = $request->get('direction', 'asc');
        return view('tools.category', compact('tools', 'categories', 'category', 'sort', 'direction'));
    }
}
