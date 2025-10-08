<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 grid grid-cols-1 md:grid-cols-2 gap-8">

                    <div>
                        <img class="w-full h-96 object-contain rounded-lg shadow-xl" src="{{ $product->image_url ?? asset('placeholder.jpg') }}" alt="{{ $product->name }}">
                    </div>

                    <div>
                        <h1 class="text-4xl font-extrabold mb-2">{{ $product->name }}</h1>
                        <p class="text-2xl font-semibold text-gray-500 dark:text-gray-400 mb-4">
                            Brand: {{ $product->brand->name }} | Kategori: {{ $product->category->name }}
                        </p>

                        <p class="text-4xl font-bold text-indigo-600 dark:text-indigo-400 mb-8">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <form method="POST" action="{{ route('checkout.store', $product) }}">
                            @csrf
                        <input type="hidden" name="quantity" value="1"> 
                            <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg transition duration-150">
        Beli Sekarang (Simulasi Checkout)
                            </button>
                        </form>
                        <p class="mt-8 text-gray-700 dark:text-gray-300">
                            *Ini adalah simulasi pembelian cepat. Dalam e-commerce nyata, ini akan melalui Keranjang (Cart) terlebih dahulu.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>