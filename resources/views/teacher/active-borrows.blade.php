<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Active Borrowed Books') }}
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

                    @if($borrows->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Book</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Borrowed</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($borrows as $borrow)
                                        <tr class="{{ $borrow->due_date && $borrow->due_date->isPast() ? 'bg-red-50' : '' }}">
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $borrow->book->title }}</div>
                                                <div class="text-sm text-gray-500">{{ $borrow->book->author }}</div>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500">
                                                {{ $borrow->student->name }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500">
                                                {{ $borrow->borrowed_at ? $borrow->borrowed_at->format('M d, Y') : 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                @if($borrow->due_date)
                                                    <span class="{{ $borrow->due_date->isPast() ? 'text-red-600 font-bold' : 'text-gray-500' }}">
                                                        {{ $borrow->due_date->format('M d, Y') }}
                                                        @if($borrow->due_date->isPast())
                                                            <br><span class="text-xs">(OVERDUE)</span>
                                                        @endif
                                                    </span>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                <form action="{{ route('teacher.borrows.return', $borrow) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">
                                                        Mark Returned
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $borrows->links() }}
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No active borrowed books</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>