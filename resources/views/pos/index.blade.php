<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Point of Sale') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div x-data="posApp()" x-init="init">
                <div class="grid grid-cols-12 gap-4">

                    <div class="col-span-7 space-y-4">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900">
                                <input type="text" x-model="search" placeholder="Cari produk..." class="w-full rounded-md border-gray-300 shadow-sm mb-4">
                                <div class="grid grid-cols-4 gap-4 content-start" style="height: 45vh; overflow-y: auto;">
                                    <template x-for="product in filteredProducts" :key="product.id">
                                        <div @click="addToCart(product)" class="border rounded-lg p-4 flex flex-col items-center justify-between cursor-pointer hover:bg-gray-100">
                                            <div class="text-sm font-semibold text-center" x-text="product.name"></div>
                                            <div class="text-xs text-gray-600 mt-2">Rp <span x-text="formatCurrency(product.price)"></span></div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900">
                                <h3 class="text-lg font-semibold mb-4">Transaksi Ditahan</h3>
                                <div class="space-y-2" style="max-height: 20vh; overflow-y: auto;">
                                    <template x-for="heldTx in heldTransactions" :key="heldTx.id">
                                        <div class="flex justify-between items-center border p-2 rounded-md hover:bg-gray-50">
                                            <div>
                                                <p class="font-semibold" x-text="heldTx.reference_note || 'Transaksi #' + heldTx.id"></p>
                                                <p class="text-sm text-gray-500" x-text="new Date(heldTx.created_at).toLocaleTimeString('id-ID') + ' - ' + JSON.parse(heldTx.cart_data).length + ' item'"></p>
                                            </div>
                                            <div class="flex space-x-2">
                                                <button @click="resumeTransaction(heldTx)" class="bg-green-500 text-white px-3 py-1 text-sm rounded hover:bg-green-600">Lanjutkan</button>
                                                <button @click="deleteHeldTransaction(heldTx.id)" class="bg-red-500 text-white px-3 py-1 text-sm rounded hover:bg-red-600">Hapus</button>
                                            </div>
                                        </div>
                                    </template>
                                    <div x-show="heldTransactions.length === 0" class="text-center text-gray-500 py-4">
                                        Tidak ada transaksi yang ditahan.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-5">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg h-full">
                            <div class="p-6 text-gray-900 flex flex-col" style="height: 80vh;">
                                <h3 class="text-lg font-semibold mb-4">Keranjang</h3>
                                <div class="space-y-2 flex-grow" style="overflow-y: auto;">
                                    <template x-for="(item, index) in cart" :key="index">
                                        <div class="flex justify-between items-center border-b pb-2">
                                            <div>
                                                <p class="font-semibold" x-text="item.name"></p>
                                                <p class="text-sm text-gray-500">Rp <span x-text="formatCurrency(item.price)"></span></p>
                                            </div>
                                            <div class="flex items-center">
                                                <button @click="decreaseQuantity(index)" class="px-2 bg-gray-200 rounded-l">-</button>
                                                <input type="text" x-model.number="item.quantity" class="w-12 text-center border-t border-b">
                                                <button @click="increaseQuantity(index)" class="px-2 bg-gray-200 rounded-r">+</button>
                                                <button @click="removeFromCart(index)" class="ml-4 text-red-500 hover:text-red-700">X</button>
                                            </div>
                                        </div>
                                    </template>
                                    <div x-show="cart.length === 0" class="h-full flex items-center justify-center text-center text-gray-500">
                                        Keranjang kosong
                                    </div>
                                </div>

                                <div class="mt-auto pt-4 border-t space-y-2">
                                    <div class="flex justify-between">
                                        <span>Subtotal</span>
                                        <span x-text="'Rp ' + formatCurrency(subtotal)"></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span>Diskon</span>
                                        <input type="number" x-model.number="discount" class="w-24 text-right rounded-md border-gray-300 shadow-sm text-sm" placeholder="Rp">
                                    </div>
                                    <div class="flex justify-between font-bold text-lg">
                                        <span>Total</span>
                                        <span x-text="'Rp ' + formatCurrency(total)"></span>
                                    </div>
                                    <div class="mt-6 grid grid-cols-2 gap-2">
                                        <button @click="holdTransaction" :disabled="cart.length === 0" class="w-full bg-yellow-500 text-white font-bold py-2 px-4 rounded disabled:bg-gray-300">
                                            Tahan
                                        </button>
                                        <button @click="openPaymentModal" :disabled="cart.length === 0" class="w-full bg-blue-500 text-white font-bold py-2 px-4 rounded disabled:bg-gray-300">
                                            Bayar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div x-show="showPaymentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center" @click.self="showPaymentModal = false" style="display: none;">
                    <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm">
                        <h3 class="text-xl font-bold mb-4">Pembayaran</h3>
                        <div class="mb-4">
                            <p class="text-3xl font-mono text-center">Rp <span x-text="formatCurrency(total)"></span></p>
                        </div>
                        <div class="mb-4 space-y-2">
                            <label class="font-semibold">Metode Pembayaran:</label>
                            <div class="flex space-x-2">
                                <button @click="paymentMethod = 'tunai'" :class="{'bg-blue-600 text-white': paymentMethod === 'tunai', 'bg-gray-200': paymentMethod !== 'tunai'}" class="flex-1 py-2 rounded">Tunai</button>
                                <button @click="paymentMethod = 'kartu'" :class="{'bg-blue-600 text-white': paymentMethod === 'kartu', 'bg-gray-200': paymentMethod !== 'kartu'}" class="flex-1 py-2 rounded">Kartu</button>
                                <button @click="paymentMethod = 'qris'" :class="{'bg-blue-600 text-white': paymentMethod === 'qris', 'bg-gray-200': paymentMethod !== 'qris'}" class="flex-1 py-2 rounded">QRIS</button>
                            </div>
                        </div>
                        <div x-show="paymentMethod === 'tunai'" class="space-y-4">
                            <div>
                                <label for="cash_received" class="block font-medium text-sm text-gray-700">Uang Diterima</label>
                                <input type="number" id="cash_received" x-model.number="cashReceived" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Rp">
                            </div>
                            <div>
                                <p class="text-lg">Kembalian: <span class="font-bold">Rp <span x-text="formatCurrency(change)"></span></span></p>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end space-x-4">
                            <button @click="showPaymentModal = false" class="bg-gray-500 text-white font-bold py-2 px-4 rounded">Batal</button>
                            <button @click="checkout" :disabled="isLoading" class="bg-green-500 text-white font-bold py-2 px-4 rounded disabled:bg-gray-400">
                                <span x-show="!isLoading">Konfirmasi Pembayaran</span>
                                <span x-show="isLoading">Memproses...</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div x-show="showReceiptModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center" style="display: none;">
                    <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm">
                        <div id="receipt-content">
                            <div class="text-center mb-6">
                                <h1 class="text-2xl font-bold">Toko Kasirin</h1>
                                <p class="text-gray-500 text-sm">Jl. Laravel No. 123, Bogor</p>
                            </div>
                            <div class="text-sm mb-4 border-t border-dashed pt-4" x-show="receiptData">
                                <div class="flex justify-between"><span>No. Transaksi:</span><span x-text="'#' + receiptData.id"></span></div>
                                <div class="flex justify-between"><span>Tanggal:</span><span x-text="new Date(receiptData.created_at).toLocaleString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' })"></span></div>
                                <div class="flex justify-between"><span>Kasir:</span><span x-text="receiptData.user.name"></span></div>
                            </div>
                            <div class="border-t border-dashed pt-4" x-show="receiptData">
                                <template x-for="detail in receiptData.details" :key="detail.id">
                                    <div class="flex justify-between text-sm mb-2">
                                        <div>
                                            <p class="font-semibold" x-text="detail.product.name"></p>
                                            <p class="text-gray-600" x-text="detail.quantity + ' x Rp ' + formatCurrency(detail.price)"></p>
                                        </div>
                                        <span class="font-semibold" x-text="'Rp ' + formatCurrency(detail.quantity * detail.price)"></span>
                                    </div>
                                </template>
                            </div>
                            <div class="border-t-2 border-dashed pt-4 mt-4 text-sm" x-show="receiptData">
                                <div class="flex justify-between">
                                    <span>Total Harga</span>
                                    <span x-text="'Rp ' + formatCurrency(receiptData.total_amount + receiptData.discount)"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Diskon</span>
                                    <span x-text="'- Rp ' + formatCurrency(receiptData.discount)"></span>
                                </div>
                                <div class="flex justify-between font-bold text-base mt-2">
                                    <span>TOTAL</span>
                                    <span x-text="'Rp ' + formatCurrency(receiptData.total_amount)"></span>
                                </div>

                                <template x-if="receiptData.payment_method === 'tunai'">
                                    <div class="border-t border-dashed mt-2 pt-2">
                                        <div class="flex justify-between">
                                            <span>Bayar</span>
                                            <span x-text="'Rp ' + formatCurrency(receiptData.cash_received)"></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Kembali</span>
                                            <span x-text="'Rp ' + formatCurrency(receiptData.cash_received - receiptData.total_amount)"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <div class="text-center mt-8 text-sm text-gray-600"><p>Terima kasih telah berbelanja!</p></div>
                        </div>
                        <div class="mt-6 flex justify-between no-print">
                            <button @click="showReceiptModal = false" class="bg-gray-500 text-white font-bold py-2 px-4 rounded">Tutup</button>
                            <button @click="printReceipt" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Cetak Struk</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function posApp() {
            return {
                products: @json($products),
                search: '',
                cart: [],
                discount: 0,
                cashReceived: 0,
                paymentMethod: 'tunai',
                showPaymentModal: false,
                isLoading: false,
                showReceiptModal: false,
                receiptData: null,
                heldTransactions: [],

                init() {
                    this.fetchHeldTransactions();
                },

                get filteredProducts() {
                    if (this.search === '') return this.products;
                    return this.products.filter(p => p.name.toLowerCase().includes(this.search.toLowerCase()));
                },
                addToCart(product) {
                    if (product.stock <= 0) {
                        alert('Stok produk ' + product.name + ' habis.');
                        return;
                    }
                    const existingItem = this.cart.find(item => item.id === product.id);
                    if (existingItem) {
                         if (existingItem.quantity < product.stock) {
                            existingItem.quantity++;
                        } else {
                            alert('Stok produk ' + product.name + ' tidak mencukupi.');
                        }
                    } else {
                        this.cart.push({ id: product.id, name: product.name, price: product.price, quantity: 1, stock: product.stock });
                    }
                },
                removeFromCart(index) { this.cart.splice(index, 1); },
                increaseQuantity(index) {
                    const item = this.cart[index];
                    if (item.quantity < item.stock) {
                        item.quantity++;
                    } else {
                        alert('Stok produk ' + item.name + ' tidak mencukupi.');
                    }
                },
                decreaseQuantity(index) {
                    if (this.cart[index].quantity > 1) this.cart[index].quantity--;
                    else this.removeFromCart(index);
                },
                get subtotal() { return this.cart.reduce((acc, item) => acc + (item.price * item.quantity), 0); },
                get total() {
                    const totalAfterDiscount = this.subtotal - this.discount;
                    return totalAfterDiscount > 0 ? totalAfterDiscount : 0;
                },
                get change() {
                    const changeAmount = this.cashReceived - this.total;
                    return changeAmount > 0 ? changeAmount : 0;
                },
                openPaymentModal() {
                    if (this.cart.length > 0) {
                        this.cashReceived = this.total;
                        this.showPaymentModal = true;
                    }
                },
                formatCurrency(amount) {
                    return new Intl.NumberFormat('id-ID').format(Math.round(amount));
                },
                checkout() {
                    this.isLoading = true;
                    fetch('{{ route("pos.store") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                        body: JSON.stringify({
                            cart: this.cart,
                            discount: this.discount,
                            payment_method: this.paymentMethod,
                            cash_received: this.paymentMethod === 'tunai' ? this.cashReceived : null,
                        })
                    })
                    .then(response => { if (!response.ok) return response.json().then(data => Promise.reject(data)); return response.json(); })
                    .then(data => {
                        this.receiptData = data;
                        this.showReceiptModal = true;
                        this.showPaymentModal = false;
                        this.cart = []; this.discount = 0; this.cashReceived = 0;
                        this.fetchProducts(); // Refresh product list for updated stock
                    })
                    .catch(error => { console.error('Error:', error); alert('Terjadi kesalahan: ' + (error.message || 'Silakan coba lagi.')); })
                    .finally(() => { this.isLoading = false; });
                },
                printReceipt() {
                    const receiptContent = document.getElementById('receipt-content').innerHTML;
                    const printWindow = window.open('', '', 'height=600,width=400');
                    printWindow.document.write('<html><head><title>Struk</title><script src="https://cdn.tailwindcss.com"><\/script><style>.no-print { display: none; }<\/style></head><body>');
                    printWindow.document.write(receiptContent);
                    printWindow.document.write('</body></html>');
                    printWindow.document.close();
                    setTimeout(() => { printWindow.print(); printWindow.close(); }, 250);
                },
                fetchHeldTransactions() {
                    fetch('{{ route("pos.held.index") }}')
                        .then(response => response.json())
                        .then(data => this.heldTransactions = data)
                        .catch(error => console.error('Gagal mengambil transaksi ditahan:', error));
                },
                holdTransaction() {
                    if (this.cart.length === 0) return;
                    const note = prompt('Masukkan catatan referensi (opsional):', '');
                    if (note === null) return;

                    fetch('{{ route("pos.hold") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                        body: JSON.stringify({ cart: this.cart, discount: this.discount, reference_note: note })
                    })
                    .then(response => { if (!response.ok) return Promise.reject('Gagal menahan transaksi.'); return response.json(); })
                    .then(data => {
                        alert(data.message);
                        this.cart = []; this.discount = 0;
                        this.fetchHeldTransactions();
                    })
                    .catch(error => alert(error));
                },
                resumeTransaction(heldTx) {
                    if (this.cart.length > 0 && !confirm('Ini akan menggantikan keranjang belanja saat ini. Lanjutkan?')) return;
                    
                    this.cart = JSON.parse(heldTx.cart_data);
                    this.discount = parseFloat(heldTx.discount);
                    this.deleteHeldTransaction(heldTx.id, false);
                },
                deleteHeldTransaction(id, showAlert = true) {
                    if (showAlert && !confirm('Anda yakin ingin menghapus transaksi yang ditahan ini?')) return;

                    fetch(`/pos/held/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                    })
                    .then(response => { if (!response.ok) return Promise.reject('Gagal menghapus.'); return response.json(); })
                    .then(data => {
                        if (showAlert) alert(data.message);
                        this.fetchHeldTransactions();
                    })
                    .catch(error => alert(error));
                },
                 fetchProducts() {
                    fetch('{{ route("pos.products") }}')
                        .then(response => response.json())
                        .then(data => {
                            this.products = data;
                        });
                }
            }
        }
    </script>
</x-app-layout>