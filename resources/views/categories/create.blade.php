@extends('layouts.header')

@section('title', 'Create Category')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Create New Category</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-6 shadow">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Category Name -->
        <div>
            <label for="name" class="block font-medium text-gray-700 mb-1">Category Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Description -->
        <div>
            <label for="description" class="block font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" id="description" rows="4"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Image Upload -->
        <div>
            <label for="image" class="block font-medium text-gray-700 mb-1">Category Image</label>
            <input type="file" name="image" id="image"
                class="w-full text-gray-700 border rounded-lg px-3 py-2 @error('image') border-red-500 @enderror">
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Active Toggle -->
        <div class="flex items-center space-x-2">
            <input type="checkbox" name="is_active" id="is_active" value="1" checked
                class="w-4 h-4 text-indigo-600 border-gray-300 rounded">
            <label for="is_active" class="text-gray-700 font-medium">Active</label>
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit"
                class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700">
                Create Category
            </button>
        </div>
    </form>
</div>
@endsection

