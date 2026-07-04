<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty!');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $grandTotal = $subtotal;

        return view('frontend.checkout', compact('cart', 'subtotal', 'grandTotal'));
    }

    public function process(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_name'       => 'required|string|max:255',
            'customer_email'      => 'required|email|max:255',
            'customer_phone'      => 'required|string|max:20',
            'shipping_address'    => 'required|string|max:500',
            'shipping_city'       => 'required|string|max:100',
            'shipping_postal_code' => 'required|string|max:10',
            'payment_method'      => 'required|in:bank_transfer,credit_card,e_wallet',
            'notes'               => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty!');
        }

        // Cek stok sebelum checkout
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);

            if (!$product) {
                return redirect()->back()->with('error', 'Product not found: ' . $item['name']);
            }

            if ($product->stock < $item['quantity']) {
                return redirect()->back()->with(
                    'error',
                    'Insufficient stock for: ' . $product->name . ' (Available: ' . $product->stock . ')'
                );
            }
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $total = $subtotal;

        try {
            // Simpan order
            $order = Order::create([
                'order_number'        => 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid()),
                'customer_name'       => $request->customer_name,
                'customer_email'      => $request->customer_email,
                'customer_phone'      => $request->customer_phone,
                'shipping_address'    => $request->shipping_address,
                'shipping_city'       => $request->shipping_city,
                'shipping_postal_code' => $request->shipping_postal_code,
                'subtotal'            => $subtotal,
                'total'               => $total,
                'status'              => 'pending',
                'payment_status'      => 'unpaid',
                'payment_method'      => $request->payment_method,
                'items'               => json_encode($cart),
                'notes'               => $request->notes,
            ]);

            // Simpan order items dan kurangi stok
            foreach ($cart as $productId => $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $productId,
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                ]);

                $product = Product::find($productId);
                if ($product) {
                    $product->stock = max(0, $product->stock - $item['quantity']);
                    $product->save();

                    Log::info('Stock updated for product: ' . $product->name . ' (New stock: ' . $product->stock . ')');
                }
            }

            // Kirim email konfirmasi
            try {
                Mail::to($request->customer_email)->send(new OrderConfirmationMail($order));
                Log::info('Email konfirmasi terkirim ke: ' . $request->customer_email);
            } catch (\Exception $e) {
                Log::error('Gagal mengirim email: ' . $e->getMessage());
            }

            session()->forget('cart');

            return redirect()->route('checkout.success', ['order' => $order->id])
                ->with('success', 'Order placed successfully! Stock has been updated.');
        } catch (\Exception $e) {
            Log::error('Checkout error: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to place order: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function success(Order $order)
    {
        return view('frontend.checkout-success', compact('order'));
    }

    public function invoice(Order $order)
    {
        return view('frontend.invoice', compact('order'));
    }
}
