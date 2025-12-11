<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cartItems = $user->cartItems()->with('product')->get();
        $total = $cartItems->sum(fn($i) => $i->price * $i->quantity);

        return view('user.checkout', compact('cartItems', 'total'));
    }

    /** PAYPAL – Create Order */
/** PAYPAL – Create Order */
public function createOrder(PayPalService $paypal)
{
    $user = Auth::user();
    $cartItems = $user->cartItems()->get();

    $total = $cartItems->sum(fn($i) => $i->price * $i->quantity);

    $order = $paypal->createOrder($total);

    return response()->json($order);
}

/** PAYPAL – Capture Order + Save to DB */
    public function captureOrder(Request $request, PayPalService $paypal)
    {
        $paypalOrderID = $request->orderID;
        $paypal->captureOrder($paypalOrderID);

        $user = Auth::user();
        $cartItems = $user->cartItems()->get();
        $total = $cartItems->sum(fn($i) => $i->price * $i->quantity);

        $order = Order::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? 'N/A',
            'address' => 'PayPal Payment',
            'payment_method' => 'paypal',
            'receipt' => null,
            'total' => $total,
        ]);

        foreach ($cartItems as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'price' => $item->price,
                'quantity' => $item->quantity,
            ]);
        }

        $user->cartItems()->delete();

        return response()->json(['status' => 'success']);
    }

    /** NORMAL Checkout (GCash / Bank / COD) */
    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'payment_method' => 'required',
        ]);

        $user = Auth::user();
        $receipt = null;

        // GCash receipt
        if ($request->payment_method === 'gcash' && $request->hasFile('gcash_receipt')) {
            $receipt = $request->file('gcash_receipt')->store('receipts', 'public');
        }

        // Bank receipt
        if ($request->payment_method === 'bank' && $request->hasFile('bank_receipt')) {
            $receipt = $request->file('bank_receipt')->store('receipts', 'public');
        }

        $cartItems = $user->cartItems()->get();
        $total = $cartItems->sum(fn($i) => $i->price * $i->quantity);

        $order = Order::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'receipt' => $receipt,
            'total' => $total,
        ]);

        foreach ($cartItems as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'price' => $item->price,
                'quantity' => $item->quantity,
            ]);
        }

        $user->cartItems()->delete();

        return redirect()->route('home')->with('success', 'Order placed successfully!');
    }
    public function success()
    {
        return view('user.paypal-success');
    }
}
