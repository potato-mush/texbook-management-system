{{-- filepath: c:\Users\DarkNight_007\Downloads\book-management\main-app\resources\views\teacher\requests.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Borrow Requests') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($requests->count() > 0)
                        <div class="space-y-4">
                            @foreach($requests as $request)
                                <div class="border rounded-lg p-4 bg-gray-50">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h3 class="font-bold text-lg">{{ $request->book->title }}</h3>
                                            <p class="text-gray-600 text-sm">by {{ $request->book->author }}</p>
                                            <p class="text-sm mt-2"><span class="font-semibold">Student:</span> {{ $request->student->name }}</p>
                                            <p class="text-sm"><span class="font-semibold">Requested:</span> {{ $request->created_at->format('M d, Y H:i') }}</p>
                                        </div>
                                        <div class="ml-4 flex gap-2">
                                            <button onclick="openApproveModal({{ $request->id }}, '{{ addslashes($request->book->title) }}', '{{ addslashes($request->student->name) }}')" 
                                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-150">
                                                Approve
                                            </button>
                                            <form action="{{ route('teacher.requests.reject', $request) }}" method="POST" onsubmit="return confirm('Are you sure you want to reject this request?')">
                                                @csrf
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-150">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            {{ $requests->links() }}
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No pending requests</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div id="approveModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
        <div class="relative bg-white rounded-lg shadow-xl mx-auto" style="max-width: 400px !important; width: 100%;">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-4 py-3 rounded-t-lg">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-black">Approve Borrow Request</h3>
                    <button onclick="closeApproveModal()" class="text-black hover:text-gray-200 transition duration-150">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <form id="approveForm" method="POST" class="p-4">
                @csrf
                
                <!-- Book and Student Info -->
                <div class="mb-4 p-3 bg-green-50 rounded-lg">
                    <p class="text-sm font-semibold text-gray-700 mb-1">Book:</p>
                    <p class="text-lg font-bold text-gray-900" id="modalBookTitle"></p>
                    <p class="text-sm font-semibold text-gray-700 mt-3 mb-1">Student:</p>
                    <p class="text-base text-gray-900" id="modalStudentName"></p>
                </div>

                <!-- Date Fields -->
                <div class="space-y-3 mb-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">
                            Borrow Date <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="date" 
                            name="borrowed_at" 
                            value="{{ date('Y-m-d') }}" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-150" 
                            required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">
                            Due Date <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="date" 
                            name="due_date" 
                            value="{{ date('Y-m-d', strtotime('+14 days')) }}" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-150" 
                            required>
                        <p class="text-xs text-gray-500 mt-1">Default: 14 days from today</p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex gap-2 pt-3 border-t border-gray-200">
                    <button 
                        type="submit" 
                        class="flex-1 bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-3 rounded-lg transition duration-150 text-sm">
                        <span class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Approve Request
                        </span>
                    </button>
                    <button 
                        type="button" 
                        onclick="closeApproveModal()" 
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 px-3 rounded-lg transition duration-150 text-sm">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openApproveModal(requestId, bookTitle, studentName) {
            document.getElementById('approveModal').classList.remove('hidden');
            document.getElementById('modalBookTitle').textContent = bookTitle;
            document.getElementById('modalStudentName').textContent = studentName;
            document.getElementById('approveForm').action = '/teacher/requests/' + requestId + '/approve';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }

        function closeApproveModal() {
            document.getElementById('approveModal').classList.add('hidden');
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }

        // Close modal when clicking outside
        document.getElementById('approveModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeApproveModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeApproveModal();
            }
        });
    </script>
</x-app-layout>