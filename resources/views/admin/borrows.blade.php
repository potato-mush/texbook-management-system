<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Borrow Records') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Book</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Teacher</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Borrowed Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Returned Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($borrows as $borrow)
                                <tr class="{{ $borrow->isOverdue() ? 'bg-red-50' : '' }}">
                                    <td class="px-6 py-4">{{ $borrow->book->title }}</td>
                                    <td class="px-6 py-4">{{ $borrow->student->name }}</td>
                                    <td class="px-6 py-4">{{ $borrow->teacher ? $borrow->teacher->name : '-' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded 
                                            {{ $borrow->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $borrow->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $borrow->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                                            {{ $borrow->status === 'returned' ? 'bg-blue-100 text-blue-800' : '' }}">
                                            {{ ucfirst($borrow->status) }}
                                            @if($borrow->isOverdue())
                                                <span class="text-red-600">(Overdue)</span>
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">{{ $borrow->borrowed_at ? $borrow->borrowed_at->format('Y-m-d') : '-' }}</td>
                                    <td class="px-6 py-4">{{ $borrow->due_date ? $borrow->due_date->format('Y-m-d') : '-' }}</td>
                                    <td class="px-6 py-4">{{ $borrow->returned_at ? $borrow->returned_at->format('Y-m-d') : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $borrows->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>