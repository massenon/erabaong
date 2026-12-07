<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use Cart;

// Imports pour les SDK de paiement
use Kkiapay\Kkiapay;
use FedaPay\FedaPay;
use FedaPay\Transaction;

class CheckoutController extends Controller
{
    /**
     * Affiche la page de finalisation de la commande.
     */
    public function index()
    {
        if (Cart::isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $paymentSettings = Setting::pluck('value', 'key');
        return view('pages.checkout', compact('paymentSettings'));
    }

    /**
     * Traite et sauvegarde la commande, puis redirige vers le paiement.
     */
    public function store(Request $request)
    {
        if (Cart::isEmpty()) {
            return redirect()->route('home');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string',
            'country' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        // On crée la commande en base de données avec le statut 'pending'
        $order = Order::create([
            'order_number' => 'ERABA-' . strtoupper(Str::random(8)),
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'country' => $validated['country'],
            'total' => Cart::getTotal(),
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'pending',
        ]);

        foreach (Cart::getContent() as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->id,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ]);
        }

        // --- AIGUILLAGE VERS LA PASSERELLE DE PAIEMENT ---
        
        $settings = Setting::pluck('value', 'key');

        if ($validated['payment_method'] === 'kkiapay') {
            try {
                $kkiapay = new Kkiapay(
                    $settings->get('kkiapay_public_key'),
                    $settings->get('kkiapay_private_key'),
                    $settings->get('kkiapay_secret_key'), // La clé secrète est nécessaire
                    ! config('services.payments.live') // sandbox tant que PAYMENT_LIVE=false
                );
                
                $transaction = $kkiapay->requestPayment([
                    'amount' => (int) $order->total,
                    'name' => "{$order->first_name} {$order->last_name}",
                    'email' => $order->email,
                    'phone' => $order->phone,
                    'callback' => route('checkout.callback'),
                    'data' => "Commande #{$order->order_number}",
                ]);

                $order->payment_transaction_id = $transaction['transactionId'];
                $order->save();
                Cart::clear();
                return redirect($transaction['paymentUrl']);

            } catch (\Exception $e) {
                $order->delete(); // Annuler la commande si l'initiation échoue
                return redirect()->route('checkout.index')->with('error', 'Erreur KkiaPay: ' . $e->getMessage());
            }

        } elseif ($validated['payment_method'] === 'fedapay') {
            try {
                FedaPay::setApiKey($settings->get('fedapay_secret_key'));
                FedaPay::setEnvironment(config('services.payments.live') ? 'live' : 'sandbox');

                $transaction = Transaction::create([
                    'description' => "Commande #{$order->order_number}",
                    'amount' => (int) $order->total,
                    'currency' => ['iso' => 'XOF'],
                    'callback_url' => route('checkout.callback'),
                    'customer' => [
                        'firstname' => $order->first_name,
                        'lastname' => $order->last_name,
                        'email' => $order->email,
                    ]
                ]);

                $order->payment_transaction_id = $transaction->id;
                $order->save();
                Cart::clear();
                return redirect($transaction->generateToken()->url);

            } catch (\Exception $e) {
                $order->delete();
                return redirect()->route('checkout.index')->with('error', 'Erreur FedaPay: ' . $e->getMessage());
            }

        } else { // Paiement manuel
            Cart::clear();
            return redirect()->route('checkout.success', $order);
        }
    }

    /**
     * Gère le retour de la passerelle de paiement.
     */
    public function callback(Request $request)
    {
        // On récupère l'ID de la transaction depuis l'URL
        // KkiaPay utilise 'transaction_id', FedaPay utilise 'id'
        $transactionId = $request->input('transaction_id') ?? $request->input('id');

        if (!$transactionId) {
            return redirect()->route('checkout.index')->with('error', 'Référence de transaction manquante.');
        }
        
        // On retrouve notre commande dans la base de données
        $order = Order::where('payment_transaction_id', $transactionId)->firstOrFail();

        // On vérifie le paiement en fonction de la méthode choisie
        $settings = Setting::pluck('value', 'key');
        
        try {
            if ($order->payment_method === 'kkiapay') {
                $kkiapay = new Kkiapay('', $settings->get('kkiapay_private_key'), '', ! config('services.payments.live'));
                $transaction = $kkiapay->verifyTransaction($transactionId);
                $status = $transaction['status'];

            } elseif ($order->payment_method === 'fedapay') {
                FedaPay::setApiKey($settings->get('fedapay_secret_key'));
                FedaPay::setEnvironment(config('services.payments.live') ? 'live' : 'sandbox');
                $transaction = Transaction::retrieve($transactionId);
                $transaction->checkStatus();
                // FedaPay utilise des statuts comme 'approved', 'canceled'
                $status = ($transaction->status === 'approved') ? 'SUCCESS' : 'FAILED';
            }

            if ($status === 'SUCCESS') {
                $order->payment_status = 'completed';
                $order->save();
                return redirect()->route('checkout.success', $order);
            } else {
                $order->payment_status = 'failed';
                $order->save();
                return redirect()->route('checkout.index')->with('error', 'Le paiement a échoué ou a été annulé.');
            }

        } catch (\Exception $e) {
            return redirect()->route('checkout.index')->with('error', 'Erreur lors de la vérification de la transaction : ' . $e->getMessage());
        }
    }
    
    /**
     * Affiche la page de succès de la commande.
     */
    public function success(Order $order)
    {
        $manualInstructions = Setting::where('key', 'payment_manual_instructions')->value('value');
        return view('pages.order-success', compact('order', 'manualInstructions'));
    }
}