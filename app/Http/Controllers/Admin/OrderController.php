<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Affiche la liste de toutes les commandes.
     */
    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.pages.orders.index', compact('orders'));
    }

    /**
     * Affiche les détails d'une commande spécifique.
     */
    public function show(Order $order)
    {
        // On charge les 'items' (produits) et le produit de chaque item
        $order->load('items.product');
        return view('admin.pages.orders.show', compact('order'));
    }

    /**
     * Met à jour le statut d'une commande.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['payment_status' => 'required|string']);

        $order->payment_status = $request->input('payment_status');
        $order->save();

        return redirect()->route('admin.orders.show', $order)->with('success', 'Le statut de la commande a été mis à jour.');
    }
}