<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    
    public function store(Request $request, Product $product)
{
    // 1. Cek Otentikasi
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Anda harus login untuk melanjutkan checkout.');
    }
    
    // 2. Validasi (Kita hanya akan memvalidasi kuantitas yang disembunyikan di form)
    $request->validate([
        'quantity' => 'required|integer|min:1',
    ]);
    
    $quantity = $request->input('quantity');
    
    // Hitung Total yang Akurat
    $totalAmount = $product->price * $quantity;

    try {
        // 3. Buat Order Utama
        $shippingAddress = 'Jl. Simulasi E-Commerce No. 123, Kota Fiktif, Indonesia.';
        
        $order = Order::create([
            'user_id' => Auth::id(), 
            'total_amount' => $totalAmount, // Menggunakan total yang dihitung
            'shipping_address' => $shippingAddress,
            'status' => 'pending', 
        ]);

        // 4. Buat Order Item
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price_per_unit' => $product->price,
            'quantity' => $quantity,
        ]);
        
        // 5. Redirect Sukses
        return redirect()->route('order.success', $order)->with('status', 'Pesanan Anda berhasil dibuat! Total: Rp' . number_format($totalAmount, 0, ',', '.'));

    } catch (\Exception $e) {
        \Log::error('Order creation failed: ' . $e->getMessage());
        return redirect()->back()->withInput()->with('error', 'Gagal membuat pesanan. Silakan coba lagi.');
    }
}


    /**
     * Menampilkan halaman konfirmasi sukses setelah order dibuat.
     *
     * @param \App\Models\Order $order
     * @return \Illuminate\View\View
     */
    public function success(Order $order)
    {
        // 1. Keamanan: Pastikan order ini memang milik user yang sedang login
        if ($order->user_id !== Auth::id()) {
            // Jika tidak, tolak akses (Error 403 Forbidden)
            abort(403, 'Akses Ditolak. Order ini bukan milik Anda.');
        }
        
        // 2. Tampilkan halaman sukses
        return view('orders.success', compact('order'));
    }
}