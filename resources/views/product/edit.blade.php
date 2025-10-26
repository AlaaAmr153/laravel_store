@extends('layouts.header')

@section('title', 'Edit Product')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md p-8 mt-10">

    <h2 class="text-3xl font-semibold text-gray-800 mb-6 text-center">Edit Product</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 bg-green-100 text-green-800 px-4 py-3 rounded-lg shadow">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Product Name --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Product Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Description</label>
            <textarea name="description" rows="4"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Price --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Price ($)</label>
            <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('price') border-red-500 @enderror">
            @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Category --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Category</label>
            <select name="category_id"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('category_id') border-red-500 @enderror">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Image --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Product Image</label>
            <input type="file" name="image"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                     class="w-32 h-32 object-cover mt-3 rounded-lg shadow-md">
            @endif
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Stock Quantity --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Stock Quantity</label>
            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('stock_quantity') border-red-500 @enderror">
            @error('stock_quantity')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Active --}}
        <div class="flex items-center">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
            <label class="ml-2 text-gray-700">Active Product</label>
        </div>

        {{-- Submit --}}
        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('product.index') }}" class="text-gray-600 hover:underline">← Back to Products</a>
            <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">
                Update Product
            </button>
        </div>
    </form>
</div>
@endsection
