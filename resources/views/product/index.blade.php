@extends('layouts.header')

@section('title', 'Products')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- Header + Add Button -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                @if (isset($category))
                    {{ $category->name }} Products
                @else
                    All Products
                @endif
            </h1>

            <a href="{{ route('product.create') }}"
                class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">
                + Add New Product
            </a>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-6 bg-green-100 text-green-800 px-4 py-3 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Product Grid -->
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($products as $product)
                <div
                    class="bg-white border border-gray-200 rounded-xl shadow-md overflow-hidden hover:shadow-lg transition transform hover:-translate-y-1 flex flex-col">

                    <!-- Image -->
                    <a href="{{ route('product.show', $product->id) }}">
                        <div class="relative">
                            <img class="w-full h-48 object-cover"
                                src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/400x300' }}"
                                alt="{{ $product->name }}" />
                            <span
                                class="absolute top-2 left-2 px-3 py-1 text-xs font-semibold rounded-full
                            {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </a>

                    <!-- Product Info -->
                    <div class="p-4 flex flex-col flex-grow">
                        <div class="mb-4">
                            <h2 class="text-lg font-semibold text-gray-800 hover:text-indigo-600">
                                {{ $product->name }}
                            </h2>
                            <p class="text-sm text-gray-500">
                                Category: {{ $product->category->name ?? 'N/A' }}
                            </p>
                        </div>

                        <div class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xl font-bold text-indigo-600">
                                ${{ number_format($product->price, 2) }}
                            </span>

                            <div class="flex space-x-2">
                                <!-- Edit -->
                                <a href="{{ route('product.edit', $product->id) }}"
                                    class="px-3 py-1 bg-yellow-400 text-white text-sm font-semibold rounded-md hover:bg-yellow-500 transition">
                                    Edit
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('product.destroy', $product->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 bg-red-500 text-white text-sm font-semibold rounded-md hover:bg-red-600 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-3 text-center">No products found.</p>
            @endforelse
        </div>
    </div>
@endsection
