<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseRequest;
use App\Models\Item;
use App\Models\Address;
use App\Models\Purchase;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class PurchaseController extends Controller
{
    public function create($item_id)
    {
        $item = Item::findOrFail($item_id);
        if ($item->purchase) {
            return redirect('/item/' . $item_id);
        }

        $user = Auth::user();

        $address = session('purchase_address_' . $item_id, [
            'postal_code' => $user->postal_code,
            'address' => $user->address,
            'building' => $user->building,
        ]);

        return view('purchase', compact('item', 'user', 'address'));
    }

    public function store(PurchaseRequest $request, $item_id)
    {
        $user = Auth::user();
        $item = Item::findOrFail($item_id);

        $existingPurchase = Purchase::where('item_id', $item_id)->first();

        if ($existingPurchase) {
            return redirect('/');
        }

        $addressData = session('purchase_address_' . $item_id, [
            'postal_code' => $user->postal_code,
            'address' => $user->address,
            'building' => $user->building,
        ]);

        if (empty($addressData['postal_code']) || empty($addressData['address'])) {
            return redirect('/purchase/address/' . $item_id);
        }

        session([
            'pending_purchase' => [
                'item_id' => $item_id,
                'payment_method' => $request->payment_method,
                'address' => $addressData,
            ]
        ]);

        Stripe::setApiKey(config('services.stripe.secret'));

        $paymentMethodTypes = $request->payment_method === 'card'
            ? ['card']
            : ['konbini'];

        $checkoutSession = StripeSession::create([
            'payment_method_types' => $paymentMethodTypes,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'jpy',
                    'product_data' => [
                        'name' => $item->name,
                    ],
                    'unit_amount' => $item->price,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => url('/purchase/' . $item_id . '/success'),
            'cancel_url' => url('/purchase/' . $item_id),
        ]);

        return redirect($checkoutSession->url);
    }

    public function success($item_id)
    {
        $pendingPurchase = session('pending_purchase');

        if (!$pendingPurchase || $pendingPurchase['item_id'] != $item_id) {
            return redirect('/');
        }

        $user = Auth::user();

        $existingPurchase = Purchase::where('item_id', $item_id)->first();

        if ($existingPurchase) {
            return redirect('/');
        }

        $addressData = $pendingPurchase['address'];

        $address = Address::create([
            'postal_code' => $addressData['postal_code'],
            'address' => $addressData['address'],
            'building' => $addressData['building'],
        ]);

        Purchase::create([
            'user_id' => $user->id,
            'item_id' => $item_id,
            'address_id' => $address->id,
            'payment_method' => $pendingPurchase['payment_method'],
        ]);

        session()->forget('pending_purchase');
        session()->forget('purchase_address_' . $item_id);

        return redirect('/');
    }
}
