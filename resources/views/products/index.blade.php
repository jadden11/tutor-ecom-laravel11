<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Produk Terbaru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <div class="bg-gray-100 dark:bg-gray-700 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
                            <a href="{{ route('products.show', $product) }}">
                                <img class="w-full h-48 object-cover rounded-t-lg" src="{{ $product->image_url ?? asset('placeholder.jpg') }}" alt="{{ $product->name }}">
                            </a>
                            <div class="p-4">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white truncate">
                                    <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                                </h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Brand: {{ $product->brand->name }}</p>
                                <p class="text-xl font-extrabold text-indigo-600 dark:text-indigo-400 mt-2">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $products->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>