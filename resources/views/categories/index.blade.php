@extends('layouts.header')

@section('title', 'All Categories')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">All Categories</h1>

        <a href="{{ route('category.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            + Create New Category
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-6 shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($categories as $category)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="{{ $category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/400x250' }}"
                     alt="{{ $category->name }}"
                     class="w-full h-48 object-cover">

                <div class="p-4">
                    <h2 class="text-xl font-semibold mb-2 text-gray-800">{{ $category->name }}</h2>
                    <p class="text-gray-600 mb-3">{{ $category->description }}</p>
                    <span class="px-3 py-1 text-sm font-semibold rounded-full
                        {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </span>

                    <div class="mt-4 flex space-x-2">
                        <a href="{{ route('category.edit', $category->id) }}"
                           class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Edit</a>

                        <form action="{{ route('category.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-3 text-center">No categories found.</p>
        @endforelse
    </div>
</div>
@endsection
