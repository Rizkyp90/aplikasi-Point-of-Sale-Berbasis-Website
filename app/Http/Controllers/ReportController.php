<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- Pastikan ini ada

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        // Mulai query ke model Transaction
        $transactionsQuery = Transaction::with(['user', 'details'])
                                        ->latest();

        // Cek jika ada input tanggal awal dan akhir
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            
            // Terapkan filter whereBetween
            $transactionsQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        // Hitung total sebelum paginasi
        $totalSales = (clone $transactionsQuery)->sum('total_amount');
        $totalTransactions = (clone $transactionsQuery)->count();

        // Lakukan paginasi setelah perhitungan
        $transactions = $transactionsQuery->paginate(15);

        // Kirim semua data (termasuk total) ke view
        return view('reports.sales', compact('transactions', 'totalSales', 'totalTransactions'));
    }
}