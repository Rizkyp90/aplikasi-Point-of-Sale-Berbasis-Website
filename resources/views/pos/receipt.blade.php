<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi #{{ $transaction->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Sembunyikan tombol saat mencetak */
        @media print {
            .no-print {
                display: none;
            }
            body {
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <div class="container mx-auto mt-10 mb-10">
        <div class="w-full max-w-xs mx-auto bg-white p-6 shadow-lg rounded-lg">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold">Toko Kasirin</h1>
                <p class="text-gray-500 text-sm">Jl. Laravel No. 123, Bogor</p>
            </div>

            <div class="text-sm mb-4 border-t border-dashed pt-4">
                <div class="flex justify-between">
                    <span>No. Transaksi:</span>
                    <span>#{{ $transaction->id }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Tanggal:</span>
                    <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Kasir:</span>
                    <span>{{ $transaction->user->name }}</span>
                </div>
            </div>

            <div class="border-t border-dashed pt-4">
                @foreach($transaction->details as $detail)
                <div class="flex justify-between text-sm mb-2">
                    <div>
                        <p class="font-semibold">{{ $detail->product->name }}</p>
                        <p class="text-gray-600">{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                    </div>
                    <span class="font-semibold">Rp {{ number_format($detail->quantity * $detail->price, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>

            <div class="border-t-2 border-dashed pt-4 mt-4 text-sm">
                <div class="flex justify-between font-bold text-base">
                    <span>TOTAL</span>
                    <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="text-center mt-8 text-sm text-gray-600">
                <p>Terima kasih telah berbelanja!</p>
            </div>
        </div>

        <div class="text-center mt-6 no-print">
            <button onclick="window.print()" class="bg-blue-500 text-white font-bold py-2 px-6 rounded hover:bg-blue-700">
                Cetak Struk
            </button>
            <a href="{{ route('pos.index') }}" class="ml-4 bg-gray-500 text-white font-bold py-2 px-6 rounded hover:bg-gray-700">
                Kembali ke POS
            </a>
        </div>
    </div>
</body>
</html>