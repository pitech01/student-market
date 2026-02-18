<x-app-layout>
    <div class="bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row gap-6">
                 <!-- Sidebar -->
                 <aside class="w-full md:w-64 flex-shrink-0">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden sticky top-20">
                         <div class="p-6 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-700/50">
                            <div class="flex items-center space-x-3">
                                <img class="h-10 w-10 rounded-full bg-gray-200" src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Student' }}&background=6366f1&color=fff" alt="">
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name ?? 'Student Name' }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">View Profile</p>
                                </div>
                            </div>
                        </div>
                        <nav class="p-4 space-y-1">
                            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white rounded-lg group transition-colors">
                                <svg class="h-5 w-5 mr-3 text-gray-400 dark:text-gray-500 group-hover:text-gray-500 dark:group-hover:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                Dashboard
                            </a>
                             <!-- Active State for Messages -->
                            <a href="#" class="flex items-center px-4 py-3 bg-primary-50 dark:bg-primary-900/50 text-primary-700 dark:text-primary-300 rounded-lg group transition-colors">
                                <svg class="h-5 w-5 mr-3 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                </svg>
                                Messages
                            </a>
                        </nav>
                    </div>
                </aside>

                <!-- Content -->
                <div class="flex-1">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 h-[600px] flex">
                        <!-- Chat List -->
                        <div class="w-1/3 border-r border-gray-100 dark:border-gray-700 flex flex-col">
                            <div class="p-4 border-b border-gray-100 dark:border-gray-700">
                                <input type="text" placeholder="Search conversations..." class="w-full bg-gray-50 dark:bg-gray-700/50 border-none rounded-lg text-sm mb-0">
                            </div>
                            <div class="flex-1 overflow-y-auto">
                                <div class="px-4 py-3 bg-primary-50 dark:bg-primary-900/20 border-l-2 border-primary-500 cursor-pointer">
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">Jane Smith</h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">Hey, is the textbook still available?</p>
                                </div>
                                <div class="px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer">
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">Mike Johnson</h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">Can we meet at the library?</p>
                                </div>
                            </div>
                        </div>

                        <!-- Chat Area -->
                        <div class="flex-1 flex flex-col">
                            <div class="p-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Jane Smith</h3>
                            </div>
                            <div class="flex-1 p-4 overflow-y-auto space-y-4">
                                <div class="flex justify-end">
                                    <div class="bg-primary-600 text-white rounded-lg px-4 py-2 max-w-xs text-sm">
                                        Hi! Yes, I still have it.
                                    </div>
                                </div>
                                <div class="flex justify-start">
                                    <div class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg px-4 py-2 max-w-xs text-sm">
                                        Great! When can I pick it up?
                                    </div>
                                </div>
                            </div>
                            <div class="p-4 border-t border-gray-100 dark:border-gray-700">
                                <div class="flex gap-2">
                                    <input type="text" placeholder="Type a message..." class="flex-1 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <button class="bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700">Send</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
