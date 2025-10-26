@extends('layouts.header')

@section('title', $category->name)

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Category Image -->
        <img src="{{ $category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/800x400' }}"
             alt="{{ $category->name }}"
             class="w-full h-64 object-cover">

        <div class="p-6">
            <!-- Name & Status -->
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-3xl font-bold text-gray-800">{{ $category->name }}</h1>
                <span class="px-3 py-1 text-sm font-semibold rounded-full
                    {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <!-- Description -->
            <p class="text-gray-700 mb-6">{{ $category->description ?? 'No description available.' }}</p>

            <!-- Optional: List products under this category -->
            @if($category->products && $category->products->count())
                <h2 class="text-2xl font-semibold mb-4 text-gray-800">Products in this category</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($category->products as $product)
                        <div class="bg-gray-50 p-4 rounded shadow-sm">
                            <h3 class="font-semibold text-gray-800">{{ $product->name }}</h3>
                            <p class="text-gray-600">${{ number_format($product->price, 2) }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Back Button -->
            <a href="{{ route('category.index') }}"
               class="inline-block mt-6 px-6 py-2 bg-indigo-600 text-white font-semibold rounded hover:bg-indigo-700">
               Back to Categories
            </a>
        </div>
    </div>
</div>
@endsection
