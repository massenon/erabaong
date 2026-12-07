<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Cart;

class CartController extends Controller
{
    // Affiche la page du panier
    public function index()
    {
        $cartItems = Cart::getContent();
        return view('pages.cart', compact('cartItems'));
    }

    // Ajoute un produit au panier
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        Cart::add([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $request->quantity,
            'attributes' => [
                'image' => $product->image,
                'slug' => $product->slug,
            ]
        ]);

        return redirect()->back()->with('success', 'Produit ajouté au panier avec succès !');
    }

    // Met à jour la quantité d'un produit
    public function update(Request $request)
    {
        $request->validate(['id' => 'required', 'quantity' => 'required|integer|min:1']);
        Cart::update($request->id, ['quantity' => ['relative' => false, 'value' => $request->quantity]]);
        return redirect()->route('cart.index')->with('success', 'Panier mis à jour.');
    }

    // Supprime un produit du panier
    public function remove(Request $request)
    {
        $request->validate(['id' => 'required']);
        Cart::remove($request->id);
        return redirect()->route('cart.index')->with('success', 'Produit retiré du panier.');
    }
}