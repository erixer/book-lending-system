<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Available Books') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($books as $book)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col h-full transform transition duration-300 hover:scale-105 hover:shadow-xl">
                    <div class="h-48 bg-gray-200 w-full object-cover flex items-center justify-center text-gray-400">
                        @if($book->cover_image)
                            <img src="{{ $book->cover_image }}" alt="{{ $book->title }}" class="h-full w-full object-cover">
                        @else
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        @endif
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $book->author }}</p>
                        <div class="mt-auto">
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-xs px-2 py-1 rounded-full {{ $book->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $book->stock > 0 ? $book->stock . ' in stock' : 'Out of Stock' }}
                                </span>
                            </div>
                            <form action="{{ route('student.loans.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <button type="submit" 
                                    class="w-full px-4 py-2 rounded-md text-white font-semibold transition {{ $book->stock > 0 ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-gray-400 cursor-not-allowed' }}"
                                    {{ $book->stock < 1 ? 'disabled' : '' }}>
                                    Borrow
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
             <div class="mt-8">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
