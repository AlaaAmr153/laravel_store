@extends('layouts.header')

@section('title', $product->name)

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Product Image -->
        <div class="lg:w-1/2">
            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/600x400' }}"
                 alt="{{ $product->name }}"
                 class="w-full rounded-xl shadow-md object-cover">
        </div>

        <!-- Product Info -->
        <div class="lg:w-1/2 flex flex-col justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
                <p class="text-gray-500 mb-4">Category:
                    <span class="font-medium">{{ $product->category->name }}</span>
                </p>

                <div class="flex items-center mb-4 space-x-4">
                    <span class="text-2xl font-bold text-indigo-600">${{ number_format($product->price, 2) }}</span>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                        {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <p class="text-gray-700 mb-4">{{ $product->description }}</p>
                <p class="text-gray-500 mb-2">
                    Stock: <span class="font-medium">{{ $product->stock_quantity }}</span>
                </p>
            </div>

            <button class="mt-4 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 w-full lg:w-auto">
                Add to Cart
            </button>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="mt-12 max-w-3xl mx-auto">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Comments</h2>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Comment Form -->
        <form action="{{ route('product.comment.store', $product->id) }}" method="POST" class="mb-8 space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <input type="text" name="author_name" placeholder="Your Name" value="{{ old('author_name') }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('author_name') border-red-500 @enderror">
                @error('author_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <input type="email" name="author_email" placeholder="Your Email" value="{{ old('author_email') }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('author_email') border-red-500 @enderror">
                @error('author_email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Comment Content -->
            <div>
                <textarea name="content" rows="4" placeholder="Write a comment..."
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('content') border-red-500 @enderror">{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700">
                Submit Comment
            </button>
        </form>

        <!-- List Comments -->
        <div class="space-y-6">
            @forelse($product->comments as $comment)
                <div class="p-4 bg-gray-50 rounded-lg shadow-sm flex justify-between items-start">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-semibold text-gray-800">{{ $comment->author_name }}</span>
                            <span class="text-xs text-gray-500">{{ $comment->created_at->format('M d, Y') }}</span>
                        </div>
                        <p class="text-gray-700">{{ $comment->content }}</p>
                    </div>

                    <!-- Delete Button -->
                    <form action="{{ route('comment.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Delete this comment?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700 ml-3">
                            <!-- Trash Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v0a1 1 0 001 1h4a1 1 0 001-1v0a1 1 0 00-1-1m-4 0h4" />
                            </svg>
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-gray-500 text-center">No comments yet. Be the first to comment!</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
