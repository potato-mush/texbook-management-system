<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Browse Books') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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

            <div class="mb-6">
                <form method="GET" action="{{ route('student.books') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, author, or category..." class="flex-1 rounded-md border-gray-300">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Search</button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($books as $book)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : asset('storage/covers/default.jpg') }}" 
                             class="w-full h-48 object-cover" 
                             alt="{{ $book->title }}"
                             onerror="this.onerror=null; this.src='{{ asset('storage/covers/default.jpg') }}'">
                        <div class="p-4">
                            <h3 class="font-bold text-lg">{{ $book->title }}</h3>
                            <p class="text-gray-600 text-sm">by {{ $book->author }}</p>
                            <p class="text-gray-500 text-xs mt-1">{{ $book->category }} • {{ $book->published_year }}</p>
                            
                            <div class="mt-2">
                                <p class="text-gray-700 text-sm" id="desc-{{ $book->id }}">
                                    {{ Str::limit($book->description, 100) }}
                                </p>
                                @if(strlen($book->description) > 100)
                                    <button onclick="toggleDescription({{ $book->id }})" class="text-blue-500 text-sm hover:underline mt-1">
                                        Read more
                                    </button>
                                    <p class="text-gray-700 text-sm hidden" id="full-desc-{{ $book->id }}">
                                        {{ $book->description }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-3 flex justify-between items-center">
                                <span class="px-2 py-1 text-xs rounded {{ $book->status === 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($book->status) }}
                                </span>
                                @if($book->status === 'available')
                                    <form action="{{ route('student.books.request', $book) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                            Request to Borrow
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $books->links() }}
            </div>
        </div>
    </div>

    <script>
        function toggleDescription(id) {
            const shortDesc = document.getElementById('desc-' + id);
            const fullDesc = document.getElementById('full-desc-' + id);
            
            if (fullDesc.classList.contains('hidden')) {
                shortDesc.classList.add('hidden');
                fullDesc.classList.remove('hidden');
                event.target.textContent = 'Read less';
            } else {
                shortDesc.classList.remove('hidden');
                fullDesc.classList.add('hidden');
                event.target.textContent = 'Read more';
            }
        }
    </script>
</x-app-layout>