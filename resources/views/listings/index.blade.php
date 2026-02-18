<x-app-layout>
    <div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-6">
                
                <!-- Sidebar Filters -->
                <div class="w-full md:w-64 flex-shrink-0">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 sticky top-20">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Filters</h2>
                            <a href="#" class="text-sm text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300">Reset</a>
                        </div>
                        
                        <!-- Search -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search</label>
                            <input type="text" placeholder="Search items..." class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                        </div>

                        <!-- Categories -->
                        <div class="mb-6">
                            <h3 class="text-sm font-medium text-gray-900 dark:text-gray-200 mb-2">Categories</h3>
                            <div class="space-y-2">
                                @foreach(['All', 'Textbooks', 'Electronics', 'Furniture', 'Clothing', 'Services'] as $category)
                                    <div class="flex items-center">
                                        <input id="cat-{{ $loop->index }}" name="category" type="radio" class="focus:ring-primary-500 h-4 w-4 text-primary-600 border-gray-300 dark:border-gray-700 dark:bg-gray-900">
                                        <label for="cat-{{ $loop->index }}" class="ml-3 text-sm text-gray-600 dark:text-gray-400">{{ $category }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="mb-6">
                            <h3 class="text-sm font-medium text-gray-900 dark:text-gray-200 mb-2">Price Range</h3>
                            <div class="flex items-center space-x-2">
                                <input type="number" placeholder="Min" class="w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                <span class="text-gray-500 dark:text-gray-400">-</span>
                                <input type="number" placeholder="Max" class="w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                            </div>
                        </div>

                        <button class="w-full bg-primary-600 text-white rounded-md py-2 text-sm font-medium hover:bg-primary-700 transition">Apply Filters</button>
                    </div>
                </div>

                <!-- Listings Grid -->
                <div class="flex-1">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">All Listings</h1>
                        <div class="flex items-center">
                            <label for="sort" class="text-sm font-medium text-gray-700 dark:text-gray-300 mr-2">Sort by:</label>
                            <select id="sort" name="sort" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-md">
                                <option>Newest</option>
                                <option>Price: Low to High</option>
                                <option>Price: High to Low</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($products as $product)
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow group">
                            <div class="relative">
                                <img src="{{ $product->images->first() ? (Str::startsWith($product->images->first()->image_path, 'http') ? $product->images->first()->image_path : asset('storage/' . $product->images->first()->image_path)) : 'https://via.placeholder.com/400' }}" alt="{{ $product->title }}" class="w-full h-48 object-cover">
                                <span class="absolute top-2 right-2 bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-semibold text-gray-900 dark:text-white shadow-sm">
                                    {{ ucfirst(str_replace('_', ' ', $product->condition)) }}
                                </span>
                            </div>
                            <div class="p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-sm text-primary-600 dark:text-primary-400 font-medium">{{ $product->category }}</p>
                                        <h3 class="mt-1 text-lg font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
                                            <a href="{{ route('listings.show', $product) }}">{{ Str::limit($product->title, 40) }}</a>
                                        </h3>
                                    </div>
                                </div>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 line-clamp-2">{{ Str::limit($product->description, 80) }}</p>
                                <div class="mt-4 flex items-center justify-between">
                                    <span class="text-xl font-bold text-gray-900 dark:text-white">
                                        @if($product->type !== 'exchange')
                                            ₦{{ number_format($product->price, 2) }}
                                        @else
                                            Exchange
                                        @endif
                                    </span>
                                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ Str::limit($product->campus_location, 15) }}
                                    </div>
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                                    <div class="flex items-center">
                                        <img class="h-8 w-8 rounded-full bg-gray-100" src="https://ui-avatars.com/api/?name={{ urlencode($product->user->name) }}&background=random" alt="">
                                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">{{ $product->user->name }}</span>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $product->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-3 text-center py-10">
                            <p class="text-gray-500 dark:text-gray-400">No listings found matching your criteria.</p>
                        </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8 flex justify-center">
                        <x-pagination :paginator="$products" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
