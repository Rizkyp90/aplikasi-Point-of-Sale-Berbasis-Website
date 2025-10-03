<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use App\Models\CashierSession;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('pos.index', compact('products'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'cart' => 'required|array|min:1',
        'cart.*.id' => 'required|exists:products,id',
        'cart.*.quantity' => 'required|integer|min:1',
        'payment_method' => 'required|string',
        'discount' => 'required|numeric|min:0',
        'cash_received' => 'nullable|numeric|min:0',
    ]);

    // Dapatkan sesi aktif
    $activeSession = CashierSession::where('user_id', auth()->id())->where('status', 'open')->first();
        if (!$activeSession) {
            return response()->json(['message' => 'Error: Tidak ada sesi kasir yang aktif untuk Anda.'], 403);
        }

    try {
        $transaction = DB::transaction(function () use ($validated, $activeSession) {
            $totalAmount = 0;
            $transactionDetails = [];

            foreach ($validated['cart'] as $item) {
                $product = Product::find($item['id']);
                if ($product->stock < $item['quantity']) {
                    throw new \Exception('Stok untuk produk ' . $product->name . ' tidak mencukupi.');
                }
                $totalAmount += $product->price * $item['quantity'];
                $transactionDetails[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ];
                $product->decrement('stock', $item['quantity']);
            }

            // Terapkan diskon
            $finalAmount = $totalAmount - $validated['discount'];

            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'cashier_session_id' => $activeSession->id,
                'total_amount' => $finalAmount,
                'discount' => $validated['discount'],
                'payment_method' => $validated['payment_method'],
                'cash_received' => $validated['cash_received'],
            ]);

            $transaction->details()->createMany($transactionDetails);

            return $transaction; // Kembalikan objek transaksi
        });
        // Load relasi yang kita butuhkan untuk struk
        $transaction->load(['details.product', 'user']);
        
        // Kembalikan seluruh objek transaksi sebagai JSON
        return response()->json($transaction);

    } catch (\Exception $e) {
        return response()->json(['message' => $e->getMessage()], 422);
    }
}

    public function getProducts()
        {
            $products = Product::orderBy('name')->get();
            return response()->json($products);
        }

    public function showReceipt(Transaction $transaction)
    {
        // Eager load relasi yang dibutuhkan
        $transaction->load(['details.product', 'user']);

        return view('pos.receipt', compact('transaction'));
    }
}