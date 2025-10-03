<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data untuk Kartu Ringkasan
        $todaySales = Transaction::whereDate('created_at', today())->sum('total_amount');
        $todayTransactions = Transaction::whereDate('created_at', today())->count();

        // 2. Data Produk Terlaris Hari Ini
        $bestSellingProducts = DB::table('transaction_details')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->select('products.name', DB::raw('SUM(transaction_details.quantity) as total_quantity'))
            ->whereDate('transactions.created_at', today())
            ->groupBy('products.name')
            ->orderBy('total_quantity', 'desc')
            ->take(5) // Ambil 5 produk teratas
            ->get();
            
        // 3. Data untuk Grafik Penjualan 7 Hari Terakhir
        $salesData = Transaction::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Siapkan data untuk format yang dimengerti Chart.js
        $chartLabels = $salesData->pluck('date')->map(function($date) {
            return Carbon::parse($date)->format('d M'); // Format tanggal (e.g., 03 Oct)
        });
        $chartData = $salesData->pluck('total');

        return view('dashboard', compact(
            'todaySales',
            'todayTransactions',
            'bestSellingProducts',
            'chartLabels',
            'chartData'
        ));
    }
}