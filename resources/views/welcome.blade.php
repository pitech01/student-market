<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-white dark:bg-gray-900 overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white dark:bg-gray-900 sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Buy, Sell & Exchange</span>
                            <span class="block text-primary-600 dark:text-primary-400 xl:inline">Student Essentials</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 dark:text-gray-400 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            The ultimate marketplace for students. Find textbooks, electronics, furniture, and more from students on your campus. Safe, easy, and local.
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                            <div class="rounded-md shadow">
                                <a href="/listings" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 md:py-4 md:text-lg md:px-10">
                                    Browse Listings
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0 sm:ml-3">
                                <a href="/register" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 md:py-4 md:text-lg md:px-10">
                                    Start Selling
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
            <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80" alt="Students studying">
        </div>
    </div>

    <!-- Categories Section -->
    <div class="bg-gray-50 dark:bg-gray-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-base font-semibold text-primary-600 dark:text-primary-400 tracking-wide uppercase">Categories</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">What are you looking for?</p>
            </div>

            <div class="mt-10">
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 text-center">
                    @foreach(['Textbooks', 'Electronics', 'Furniture', 'Clothing', 'Notes', 'Tutoring'] as $category)
                        <a href="/listings?category={{ strtolower($category) }}" class="group block p-6 bg-white dark:bg-gray-700 rounded-xl shadow-sm hover:shadow-md transition-shadow border border-gray-100 dark:border-gray-600">
                            <div class="mx-auto h-12 w-12 text-primary-500 dark:text-primary-400 mb-3 group-hover:scale-110 transition-transform">
                                <svg class="h-full w-full" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                            <span class="text-gray-900 dark:text-gray-200 font-medium group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">{{ $category }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Listings -->
    <div class="py-12 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Featured Listings</h2>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Discover the latest items from students near you.</p>
                </div>
                <a href="/listings" class="hidden sm:block text-primary-600 dark:text-primary-400 font-medium hover:text-primary-700 dark:hover:text-primary-300">View all listings &rarr;</a>
            </div>

            <div class="grid grid-cols-1 gap-y-10 sm:grid-cols-2 gap-x-6 lg:grid-cols-4 xl:gap-x-8">
                <!-- Mock Listing Cards -->
                @foreach ($products as $product)
                    <div class="group relative bg-white dark:bg-gray-800 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-full min-h-80 bg-gray-200 aspect-w-1 aspect-h-1 rounded-md overflow-hidden group-hover:opacity-75 lg:h-80 lg:aspect-none relative">
                            <img src="{{ $product->images->first() ? (Str::startsWith($product->images->first()->image_path, 'http') ? $product->images->first()->image_path : asset('storage/' . $product->images->first()->image_path)) : 'https://via.placeholder.com/400' }}" alt="{{ $product->title }}" class="w-full h-full object-center object-cover lg:w-full lg:h-full">
                             <div class="absolute top-2 right-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-white/90 text-gray-800 shadow-sm">
                                    {{ ucfirst(str_replace('_', ' ', $product->condition)) }}
                                </span>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-between p-4">
                            <div>
                                <h3 class="text-sm text-gray-700 dark:text-gray-200 font-medium">
                                    <a href="{{ route('listings.show', $product) }}">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        {{ Str::limit($product->title, 25) }}
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $product->category }}</p>
                            </div>
                            <p class="text-sm font-bold text-primary-600 dark:text-primary-400">
                                @if($product->type !== 'exchange')
                                    ₦{{ number_format($product->price, 2) }}
                                @else
                                    Swap
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-8 text-center sm:hidden">
                <a href="/listings" class="text-primary-600 dark:text-primary-400 font-medium hover:text-primary-700 dark:hover:text-primary-300">View all listings &rarr;</a>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-primary-700 dark:bg-primary-900">
        <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                <span class="block">Ready to simplify student life?</span>
                <span class="block">Start buying and selling today.</span>
            </h2>
            <p class="mt-4 text-lg leading-6 text-primary-200 dark:text-primary-300">
                Join thousands of students who are saving money and reducing waste by trading within their community.
            </p>
            <a href="/register" class="mt-8 w-full inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-primary-600 bg-white hover:bg-primary-50 sm:w-auto">
                Sign up for free
            </a>
        </div>
    </div>
</x-app-layout>
