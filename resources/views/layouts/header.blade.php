<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Store')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="font-bold text-xl text-indigo-600">MyStore</a>
            <ul class="flex space-x-4">
                <li><a href="#" class="hover:text-indigo-600">Home</a></li>
                <li><a href="#" class="hover:text-indigo-600">Products</a></li>
                <li><a href="#" class="hover:text-indigo-600">About</a></li>
                <li><a href="#" class="hover:text-indigo-600">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main content with sidebar -->
    <div class="flex flex-1 container mx-auto px-4 py-6 space-x-6">
        <!-- Sidebar -->
        <aside class="w-64 bg-white rounded shadow p-4">
    <h2 class="font-semibold text-lg mb-4 border-b pb-2 text-gray-700">Categories</h2>

    <ul class="space-y-3">
        @forelse ($categories as $category)
            <li>
                <a href="{{ route('category.index', $category->id) }}"
                   class="flex items-center space-x-3 p-2 rounded hover:bg-indigo-50 transition">

                    {{-- Category Image --}}
                    <img
                        src="{{ $category->image ? asset('storage/' . $category->image) : asset('images/default-category.png') }}"
                        alt="{{ $category->name }}"
                        class="w-10 h-10 object-cover rounded"
                    >

                    {{-- Category Name --}}
                    <span class="text-gray-800 font-medium">{{ $category->name }}</span>
                </a>
            </li>
        @empty
            <li class="text-gray-500 text-sm">No active categories found.</li>
        @endforelse
    </ul>
</aside>


        <!-- Main Products -->
        <main class="flex-1">
            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-white shadow-inner mt-auto">
        <div class="container mx-auto px-4 py-4 text-center text-gray-600">
            &copy; {{ date('Y') }} MyStore. All rights reserved.
        </div>
    </footer>

</body>
</html>
