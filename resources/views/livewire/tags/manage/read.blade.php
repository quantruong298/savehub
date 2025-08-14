<div>
    @if ($tags->isEmpty())
    <div class="flex flex-col items-center justify-center min-h-[60vh] text-center px-4">
        <!-- Icon -->
        <div class="mb-6">
            <div class="h-16 w-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <!-- Tag SVG icon (Heroicons outline) -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M2 11l9.586 9.586a2 2 0 002.828 0l6.172-6.172a2 2 0 000-2.828L11 2H5a3 3 0 00-3 3v6z" />
                </svg>             
            </div>
        </div>
    
        <!-- Message -->
        <h2 class="text-2xl font-semibold text-gray-900 mb-2">
            No tags yet
        </h2>
    
        <!-- Description -->
        <p class="text-gray-600 mb-8 max-w-sm">
            Tags help you organize and filter your bookmarks. Create your first tag to get started.
        </p>
    
        <!-- Button -->
        <button wire:click="sendRequestToCreateTag()"
            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-semibold transition-colors duration-200 shadow-lg hover:shadow-xl flex items-center">
            <!-- Plus Icon SVG -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add your first tag
        </button>
    </div>
    @else
    {{-- Search and Controls --}}
    <div class="mb-6 space-y-4">
        <!-- Search Bar -->
        <div class="relative max-w-md">
            <!-- Search Icon -->
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35M16 10a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
            </div>
            <input type="text" placeholder="Search tags..."
                class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none" />
        </div>

        {{-- Add Button and Sort Controls --}}
        <div class="flex justify-between items-center">
            <!-- Add Folder Button -->
            <div class="flex items-center space-x-2">
                <button type="button" wire:click="sendRequestToCreateFolder()"
                    class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white shadow-lg hover:shadow-xl transition-all duration-200 flex items-center px-4 py-2 rounded-lg font-semibold">
                    <!-- Plus Icon SVG (Heroicons outline) -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Tags
                </button>
            </div>
            <!-- Sort Controls with Alpine.js -->
            <div class="flex items-center space-x-2" x-data="{ open: false, selected: 'Most Recent' }">
                <span class="text-sm text-gray-500">Sort by:</span>

                <div class="relative w-[180px]">
                    <!-- Trigger Button -->
                    <button @click="open = !open" @click.away="open = false"
                        class="w-full flex justify-between items-center bg-white border border-gray-300 rounded-md shadow-sm px-3 py-2 text-sm text-gray-700 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <span x-text="selected"></span>
                        <svg class="h-4 w-4 text-gray-400 ml-2" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown List -->
                    <div x-show="open" x-transition
                        class="absolute mt-2 w-full rounded-md shadow-lg bg-white border border-gray-200 divide-y divide-gray-100 text-sm text-gray-700 z-50">
                        <template x-for="option in [
                                                        'Most Recent',
                                                        'Oldest',
                                                        'Title (A-Z)',
                                                        'Title (Z-A)',
                                                        'Bookmark Count'
                                                    ]" :key="option">
                            <button @click="selected = option; open = false"
                                class="w-full text-left px-4 py-2 hover:bg-gray-50" x-text="option"></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Tags Display --}}
    <section aria-labelledby="tags-heading">
        {{-- <h2 id="tags-heading" class="sr-only">Tag list</h2> --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($tags as $tag)
            <!-- Tag item -->
            <div
                class="bg-white border border-blue-300 rounded-full px-4 py-2 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2 min-w-0">
                    <!-- Tag icon -->
                    <svg class="h-5 w-5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M2 11l9.586 9.586a2 2 0 002.828 0l6.172-6.172a2 2 0 000-2.828L11 2H5a3 3 0 00-3 3v6z" />
                      </svg>
                    <span class="text-sm font-medium text-gray-800 truncate">{{ $tag->name }}</span>
                </div>
                <button type="button" title="Remove tag" aria-label="Remove tag"
                    class="ml-3 inline-flex h-7 w-7 items-center justify-center rounded-full border border-gray-300 text-gray-500 hover:bg-red-50 hover:text-red-600 hover:border-red-300 transition-colors">
                <!-- X icon -->
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            @endforeach
        </div>
    </section>
    {{-- Pagination --}}
    <div class="mt-8 flex justify-center">
        <nav class="flex items-center space-x-2" aria-label="Pagination">
            {{-- Previous --}}
            @if ($tags->onFirstPage())
            <span class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-300 cursor-not-allowed">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Previous
            </span>
            @else
            <button wire:click="previousPage" rel="prev"
                class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-500 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Previous
            </button>
            @endif
    
            {{-- Page Numbers --}}
            @for ($page = 1; $page <= $tags->lastPage(); $page++)
                @if ($page == $tags->currentPage())
                <span
                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium border border-gray-300 rounded-md bg-white text-black font-semibold">
                    {{ $page }}
                </span>
                @else
                <button wire:click="gotoPage({{ $page }})"
                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-md">
                    {{ $page }}
                </button>
                @endif
                @endfor
    
                {{-- Next --}}
                @if ($tags->hasMorePages())
                <button wire:click="nextPage" rel="next"
                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-500 hover:text-gray-900">
                    Next
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                @else
                <span class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-300 cursor-not-allowed">
                    Next
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                @endif
        </nav>
    </div>
    @endif
</div>