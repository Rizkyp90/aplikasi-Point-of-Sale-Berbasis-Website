<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tutup Sesi Kasir</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold border-b pb-2 mb-4">Rekapitulasi Sesi</h3>
                    <div class="space-y-2 text-gray-700">
                        <div class="flex justify-between"><span>Modal Awal:</span> <span class="font-semibold">Rp {{ number_format($session->start_amount, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Total Penjualan Tunai:</span> <span class="font-semibold">Rp {{ number_format($totalCashSales, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Total Penjualan Non-Tunai:</span> <span class="font-semibold">Rp {{ number_format($totalOtherSales, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between font-bold text-black border-t pt-2 mt-2"><span>Total Uang di Laci (Sistem):</span> <span>Rp {{ number_format($calculatedEndAmount, 0, ',', '.') }}</span></div>
                    </div>

                    <form method="POST" action="{{ route('session.close') }}" class="mt-6 border-t pt-6">
                        @csrf
                        <div>
                            <x-input-label for="end_amount" value="Uang Fisik di Laci (Hasil Hitung Manual)" />
                            <x-text-input id="end_amount" class="block mt-1 w-full" type="number" name="end_amount" required />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="notes" value="Catatan (jika ada selisih)" />
                            <textarea id="notes" name="notes" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        </div>
                        <div class="flex items-center justify-end mt-4">
                            <x-danger-button>Tutup Sesi & Logout</x-danger-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>