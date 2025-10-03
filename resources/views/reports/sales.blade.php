<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Penjualan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="GET" action="{{ route('reports.sales') }}" class="mb-6">
                        <div class="flex items-center space-x-4">
                            <div>
                                <label for="start_date" class="text-sm">Tanggal Awal:</label>
                                <input type="date" name="start_date" id="start_date" class="rounded-md border-gray-300" value="{{ request('start_date') }}">
                            </div>
                            <div>
                                <label for="end_date" class="text-sm">Tanggal Akhir:</label>
                                <input type="date" name="end_date" id="end_date" class="rounded-md border-gray-300" value="{{ request('end_date') }}">
                            </div>
                            <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700">Filter</button>
                        </div>
                    </form>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="bg-green-100 p-4 rounded-lg shadow">
                            <h4 class="text-sm font-semibold text-green-800">Total Pendapatan</h4>
                            <p class="text-2xl font-bold text-green-900">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-blue-100 p-4 rounded-lg shadow">
                            <h4 class="text-sm font-semibold text-blue-800">Jumlah Transaksi</h4>
                            <p class="text-2xl font-bold text-blue-900">{{ $totalTransactions }} Transaksi</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID Transaksi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kasir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($transactions as $transaction)
                                    <tr>
                                        <td class="px-6 py-4">#{{ $transaction->id }}</td>
                                        <td class="px-6 py-4">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-6 py-4">{{ $transaction->user->name }}</td>
                                        <td class="px-6 py-4">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('pos.receipt', $transaction->id) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">Lihat Struk</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center">Tidak ada data transaksi pada periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{-- Menambahkan query string filter saat berpindah halaman --}}
                        {{ $transactions->appends(request()->query())->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>