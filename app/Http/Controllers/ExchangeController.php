<?php

namespace App\Http\Controllers;

use App\Models\Exchange;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExchangeController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'offered_product_id' => 'required|exists:products,id',
        ]);
        
        if ($product->user_id === Auth::id()) {
             return back()->with('error', 'You cannot exchange with yourself.');
        }

        Exchange::create([
            'requester_id' => Auth::id(),
            'owner_id' => $product->user_id,
            'requested_product_id' => $product->id,
            'offered_product_id' => $request->offered_product_id,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Exchange request sent!');
    }
    
     public function update(Request $request, Exchange $exchange)
    {
        // Add authorization here
        
        $status = $request->status; // accepted, rejected
        
        $exchange->update(['status' => $status]);
        
        if ($status === 'accepted') {
             // Mark both items as exchanged/unavailable if needed logic
        }
        
        return back()->with('success', 'Exchange updated.');
    }
}
