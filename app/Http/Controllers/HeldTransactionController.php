<?php
namespace App\Http\Controllers;

use App\Models\HeldTransaction;
use Illuminate\Http\Request;

class HeldTransactionController extends Controller {
    public function index() {
        $heldTransactions = HeldTransaction::where('user_id', auth()->id())->latest()->get();
        return response()->json($heldTransactions);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'cart' => 'required|array|min:1',
            'discount' => 'required|numeric|min:0',
            'reference_note' => 'nullable|string|max:255',
        ]);

        $heldTransaction = HeldTransaction::create([
            'user_id' => auth()->id(),
            'cart_data' => json_encode($validated['cart']),
            'discount' => $validated['discount'],
            'reference_note' => $validated['reference_note'],
        ]);

        return response()->json(['message' => 'Transaksi berhasil ditahan.', 'heldTransaction' => $heldTransaction]);
    }

    public function destroy(HeldTransaction $heldTransaction) {
        if ($heldTransaction->user_id !== auth()->id()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }
        $heldTransaction->delete();
        return response()->json(['message' => 'Transaksi yang ditahan berhasil dihapus.']);
    }
}