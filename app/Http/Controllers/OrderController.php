<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request, Product $product)
    {
        if ($product->user_id === Auth::id()) {
            return back()->with('error', 'You cannot buy your own product.');
        }
        
        if ($product->status !== 'available') {
             return back()->with('error', 'Product is not available.');
        }

        Order::create([
            'buyer_id' => Auth::id(),
            'seller_id' => $product->user_id,
            'product_id' => $product->id,
            'status' => 'pending',
        ]);
        
        // Optional: Lock product
        // $product->update(['status' => 'pending']);

        return redirect()->route('dashboard')->with('success', 'Buy request sent!');
    }
    
    public function update(Request $request, Order $order)
    {
         $this->authorize('update', $order);
         
         $order->update(['status' => 'completed']);
         $order->product->update(['status' => 'sold']);
         
         return back()->with('success', 'Order marked as completed.');
    }
}
