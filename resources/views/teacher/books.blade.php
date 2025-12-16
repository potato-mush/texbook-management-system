{{-- filepath: c:\Users\DarkNight_007\Downloads\book-management\main-app\resources\views\teacher\books.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Browse Books') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Search Form -->
                    <form method="GET" class="mb-6">
                        <div class="flex gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search books..." class="flex-1 shadow appearance-none border rounded py-2 px-3 text-gray-700">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Search
                            </button>
                        </div>
                    </form>

                    @if($books->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($books as $book)
                                <div class="border rounded-lg p-4">
                                    <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : asset('storage/covers/default.jpg') }}" 
                                         class="w-full h-48 object-cover rounded mb-3" 
                                         alt="{{ $book->title }}"
                                         onerror="this.onerror=null; this.src='{{ asset('storage/covers/default.jpg') }}'">
                                    <h3 class="font-bold text-lg">{{ $book->title }}</h3>
                                    <p class="text-gray-600 text-sm">by {{ $book->author }}</p>
                                    <p class="text-sm mt-2"><span class="font-semibold">Category:</span> {{ $book->category }}</p>
                                    <p class="text-sm"><span class="font-semibold">Published:</span> {{ $book->published_year }}</p>
                                    <p class="text-sm mt-2 text-gray-700">{{ Str::limit($book->description, 100) }}</p>
                                    <div class="mt-3">
                                        <span class="px-2 py-1 text-xs rounded {{ $book->status === 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($book->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            {{ $books->links() }}
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No books found</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>