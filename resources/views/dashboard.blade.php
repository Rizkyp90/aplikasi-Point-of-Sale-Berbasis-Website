<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Hanya tampilkan untuk Admin -->
            @if(auth()->user()->role == 'admin')
                <!-- Grid untuk Kartu Ringkasan -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                    <!-- Kartu Penjualan Hari Ini -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-gray-500 text-sm font-semibold">PENJUALAN HARI INI</h3>
                            <p class="text-3xl font-bold mt-1">Rp {{ number_format($todaySales, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <!-- Kartu Transaksi Hari Ini -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-gray-500 text-sm font-semibold">TRANSAKSI HARI INI</h3>
                            <p class="text-3xl font-bold mt-1">{{ $todayTransactions }}</p>
                        </div>
                    </div>
                    <!-- Kartu Produk Terlaris -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-gray-500 text-sm font-semibold">PRODUK TERLARIS HARI INI</h3>
                            @forelse($bestSellingProducts as $product)
                                <div class="flex justify-between text-sm mt-1">
                                    <span>{{ $loop->iteration }}. {{ $product->name }}</span>
                                    <span class="font-bold">{{ $product->total_quantity }} terjual</span>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 mt-2">Belum ada penjualan hari ini.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Grafik Penjualan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">Grafik Penjualan (7 Hari Terakhir)</h3>
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            @else
                <!-- Tampilan untuk role selain admin (misal: kasir) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        {{ __("You're logged in!") }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Script untuk Chart.js -->
    @if(auth()->user()->role == 'admin')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctx = document.getElementById('salesChart').getContext('2d');
                const salesChart = new Chart(ctx, {
                    type: 'line', // Tipe grafik: line, bar, pie, dll.
                    data: {
                        labels: @json($chartLabels),
                        datasets: [{
                            label: 'Total Penjualan',
                            data: @json($chartData),
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 2,
                            tension: 0.2 // Membuat garis sedikit melengkung
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    // Format label di sumbu Y menjadi format Rupiah
                                    callback: function(value, index, values) {
                                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                    }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        if (context.parsed.y !== null) {
                                            label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                        }
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
</x-app-layout>