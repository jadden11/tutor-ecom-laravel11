<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Pesanan Berhasil! 🎉
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            {{-- CONTAINER UTAMA --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 text-center">
                    
                    {{-- Bagian Ringkasan Utama (Tanda Centang & Ucapan Terima Kasih) --}}
                    <svg class="w-16 h-16 mx-auto text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    
                    <h3 class="text-3xl font-bold mt-4">Terima Kasih, {{ Auth::user()->name }}!</h3>
                    <p class="text-xl text-gray-600 dark:text-gray-400 mt-2">Pesanan Anda telah kami terima.</p>

                    {{-- Ringkasan Order --}}
                    <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6 text-left">
                        <p class="text-lg font-semibold">Nomor Pesanan: <span class="font-normal">#{{ $order->id }}</span></p>
                        <p class="text-lg font-semibold mt-2">Total Pembayaran: <span class="text-indigo-600 dark:text-indigo-400 font-bold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span></p>
                        <p class="text-lg font-semibold mt-2">Status: <span class="capitalize text-yellow-500">{{ $order->status }}</span></p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-4">Admin sedang memproses pesanan Anda. Anda dapat melihat dan mengubah status pesanan ini melalui panel admin.</p>
                    </div>

                    {{--- DETAIL ITEM PESANAN (BAGIAN YANG DIPINDAHKAN) ---}}
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 text-left">

                        <h3 class="text-2xl font-semibold mb-4">Detail Item Pesanan</h3>

                        <div class="space-y-4">
                            @foreach ($order->items as $item)
                                <div class="flex justify-between items-center p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                                    
                                    {{-- Nama dan Kuantitas Produk --}}
                                    <div class="flex-grow">
                                        <p class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ $item->product_name }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Kuantitas: {{ $item->quantity }}</p>
                                    </div>
                                    
                                    {{-- Subtotal --}}
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900 dark:text-gray-100">
                                            Rp{{ number_format($item->price_per_unit * $item->quantity, 0, ',', '.') }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">@ Rp{{ number_format($item->price_per_unit, 0, ',', '.') }}/unit</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Total Akhir --}}
                        <div class="mt-8 text-right pt-4 border-t dark:border-gray-700">
                            <p class="text-xl font-bold">TOTAL AKHIR: Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    {{--- AKHIR DETAIL ITEM PESANAN ---}}
                    

                    <a href="{{ route('products.index') }}" class="mt-6 inline-block py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg transition duration-150">
                        Kembali Berbelanja
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>