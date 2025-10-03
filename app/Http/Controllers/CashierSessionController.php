<?php
namespace App\Http\Controllers;

use App\Models\CashierSession;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CashierSessionController extends Controller
{
    // Menampilkan form buka kasir
    public function create() {
        return view('sessions.create');
    }

    // Menyimpan data buka kasir
    public function store(Request $request) {
        $validated = $request->validate([
            'start_amount' => 'required|numeric|min:0',
        ]);

        // Cek jika sudah ada sesi yang terbuka
        $existing = CashierSession::where('user_id', auth()->id())->where('status', 'open')->first();
        if ($existing) {
            return redirect()->route('pos.index')->with('error', 'Anda sudah memiliki sesi yang terbuka.');
        }

        CashierSession::create([
            'user_id' => auth()->id(),
            'start_amount' => $validated['start_amount'],
        ]);

        return redirect()->route('pos.index');
    }

    // Menampilkan form tutup kasir dengan rekapitulasi
    public function showCloseForm() {
        $session = CashierSession::where('user_id', auth()->id())->where('status', 'open')->firstOrFail();

        $transactions = $session->transactions();
        $totalCashSales = (clone $transactions)->where('payment_method', 'tunai')->sum('total_amount');
        $totalOtherSales = (clone $transactions)->where('payment_method', '!=', 'tunai')->sum('total_amount');

        $calculatedEndAmount = $session->start_amount + $totalCashSales;

        return view('sessions.close', compact('session', 'totalCashSales', 'totalOtherSales', 'calculatedEndAmount'));
    }

    // Memproses tutup kasir
    public function close(Request $request) {
        $session = CashierSession::where('user_id', auth()->id())->where('status', 'open')->firstOrFail();

        $validated = $request->validate([
            'end_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $transactions = $session->transactions();
        $totalCashSales = (clone $transactions)->where('payment_method', 'tunai')->sum('total_amount');
        $calculatedEndAmount = $session->start_amount + $totalCashSales;

        $session->update([
            'end_amount' => $validated['end_amount'],
            'calculated_end_amount' => $calculatedEndAmount,
            'notes' => $validated['notes'],
            'status' => 'closed',
            'closed_at' => Carbon::now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Sesi kasir berhasil ditutup.');
    }

    public function history()
    {
        // Temukan sesi yang sedang aktif untuk user ini
        $activeSession = CashierSession::where('user_id', auth()->id())
                                    ->where('status', 'open')
                                    ->firstOrFail();

        // Ambil semua transaksi yang terhubung dengan sesi ini
        // PERBAIKAN: Panggil 'transactions' sebagai properti (tanpa '()')
        $transactions = $activeSession->transactions() 
                                    ->with('details.product')
                                    ->latest()
                                    ->paginate(20);

        return view('sessions.history', compact('activeSession', 'transactions'));
    }
}