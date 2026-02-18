<x-app-layout>
    <div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumb -->
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="/" class="inline-flex items-center text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400">
                             Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400 dark:text-gray-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                            <a href="/listings" class="ml-1 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 md:ml-2">Listings</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400 dark:text-gray-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">{{ Str::limit($product->title, 20) }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="lg:grid lg:grid-cols-2 lg:gap-x-8 lg:items-start">
                <!-- Image Gallery -->
                <div class="flex flex-col-reverse" x-data="{ activeImage: '{{ $product->images->first()->image_path ?? 'https://via.placeholder.com/800x600' }}' }">
                    <div class="hidden mt-6 w-full max-w-2xl mx-auto sm:block lg:max-w-none">
                        <div class="grid grid-cols-4 gap-6" aria-orientation="horizontal" role="tablist">
                            @foreach($product->images as $image)
                            <button @click="activeImage = '{{ $image->image_path }}'" class="relative h-24 bg-white dark:bg-gray-800 rounded-md flex items-center justify-center text-sm font-medium uppercase text-gray-900 dark:text-white cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring focus:ring-offset-4 focus:ring-opacity-50" aria-controls="tabs-1-panel-1" role="tab" type="button">
                                <span class="sr-only"> Image {{ $loop->iteration }} </span>
                                <span class="absolute inset-0 rounded-md overflow-hidden">
                                     <!-- Check if image is URL or local storage path -->
                                    <img src="{{ Str::startsWith($image->image_path, 'http') ? $image->image_path : asset('storage/' . $image->image_path) }}" alt="" class="w-full h-full object-center object-cover">
                                </span>
                                <span :class="{ 'ring-2 ring-primary-500': activeImage === '{{ $image->image_path }}', 'ring-transparent': activeImage !== '{{ $image->image_path }}' }" class="absolute inset-0 rounded-md ring-offset-2 pointer-events-none" aria-hidden="true"></span>
                            </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="w-full aspect-w-1 aspect-h-1 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800">
                         <img :src="activeImage.startsWith('http') ? activeImage : '{{ asset('storage') }}/' + activeImage" alt="{{ $product->title }}" class="w-full h-full object-center object-cover sm:rounded-lg">
                    </div>
                </div>

                <!-- Product Info -->
                <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0">
                    <div class="mb-4">
                        <span class="text-sm text-primary-600 dark:text-primary-400 font-semibold tracking-wide uppercase">{{ $product->category }}</span>
                        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">{{ $product->title }}</h1>
                         <div class="mt-2 flex items-center space-x-2">
                             <div class="text-sm text-gray-500 dark:text-gray-400">Posted {{ $product->created_at->diffForHumans() }}</div>
                             <span class="text-gray-300 dark:text-gray-600">&bull;</span>
                             <div class="text-sm text-gray-500 dark:text-gray-400">{{ $product->campus_location }}</div>
                             <span class="text-gray-300 dark:text-gray-600">&bull;</span>
                             <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                {{ ucfirst(str_replace('_', ' ', $product->condition)) }}
                             </span>
                         </div>
                    </div>

                    <div class="mt-3">
                        <h2 class="sr-only">Product information</h2>
                        <p class="text-3xl text-gray-900 dark:text-white font-bold">
                            @if($product->type !== 'exchange')
                                ₦{{ number_format($product->price, 2) }}
                            @else
                                Exchange Only
                            @endif
                        </p>
                    </div>

                    <div class="mt-6">
                        <h3 class="sr-only">Description</h3>
                        <div class="text-base text-gray-700 dark:text-gray-300 space-y-6">
                            <p>{{ $product->description }}</p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row gap-4">
                        @if($product->type !== 'exchange')
                        <form action="{{ route('listings.buy', $product) }}" method="POST" class="w-full sm:w-auto flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-primary-600 border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                Buy Now
                            </button>
                        </form>
                        @endif

                        @if($product->type !== 'sale')
                         <button type="button" class="w-full sm:w-auto flex-1 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md py-3 px-8 flex items-center justify-center text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            Request Exchange
                        </button>
                        @endif
                    </div>

                    <!-- Seller Card -->
                    <div class="mt-10 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 flex items-center justify-between">
                        <div class="flex items-center">
                            <img class="h-12 w-12 rounded-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode($product->user->name) }}&background=random" alt="">
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ $product->user->name }}</h3>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $product->user->products->count() }} Listings</div>
                            </div>
                        </div>
                        <button class="text-primary-600 dark:text-primary-400 font-medium hover:text-primary-500">Message</button>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
             <div class="mt-16 border-t border-gray-200 dark:border-gray-700 pt-10">
                <h2 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Similar Items</h2>

                <div class="mt-6 grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                    @foreach($relatedProducts as $related)
                    <div class="group relative">
                        <div class="min-h-80 aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-md bg-gray-200 dark:bg-gray-700 group-hover:opacity-75 lg:aspect-none lg:h-80">
                            <img src="{{ $related->images->first() ? (Str::startsWith($related->images->first()->image_path, 'http') ? $related->images->first()->image_path : asset('storage/' . $related->images->first()->image_path)) : 'https://via.placeholder.com/400' }}" alt="{{ $related->title }}" class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                        </div>
                        <div class="mt-4 flex justify-between">
                            <div>
                                <h3 class="text-sm text-gray-700 dark:text-gray-200">
                                    <a href="{{ route('listings.show', $related) }}">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        {{ $related->title }}
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $related->category }}</p>
                            </div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">₦{{ number_format($related->price, 2) }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
