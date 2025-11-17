<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Session;

class CartHelper
{
    /**
     * Get all cart items with calculated totals.
     *
     * @return array
     */
    public static function getCartDetails()
    {
        $cart = session('cart', []); // Default to an empty array if no cart exists

        // Calculate totals
        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $totalItems = collect($cart)->sum('quantity');

        return [
            'cartItems' => $cart,
            'subtotal' => $subtotal,
            'totalItems' => $totalItems,
        ];
    }
}
