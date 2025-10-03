<x-guest-layout>
    <div class="text-center mb-4">
        <h2 class="text-2xl font-bold">Buka Sesi Kasir</h2>
        <p class="text-gray-600">Masukkan jumlah modal awal Anda di laci.</p>
    </div>
    <form method="POST" action="{{ route('session.store') }}">
        @csrf
        <div>
            <x-input-label for="start_amount" value="Modal Awal (Rp)" />
            <x-text-input id="start_amount" class="block mt-1 w-full" type="number" name="start_amount" required autofocus />
            <x-input-error :messages="$errors->get('start_amount')" class="mt-2" />
        </div>
        <div class="flex items-center justify-end mt-4">
            <x-primary-button>Mulai Sesi</x-primary-button>
        </div>
    </form>
</x-guest-layout>