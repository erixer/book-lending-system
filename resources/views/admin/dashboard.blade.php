<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Stats Cards -->
               <div class="bg-gradient-to-r from-blue-500 to-indigo-600 overflow-hidden shadow-lg sm:rounded-xl p-6 text-white transform hover:scale-105 transition duration-300">
                   <div class="text-3xl font-bold">{{ $totalUsers }}</div>
                   <div class="text-blue-100 uppercase tracking-wide text-xs font-semibold">Total Students</div>
               </div>
               
               <div class="bg-gradient-to-r from-emerald-500 to-teal-600 overflow-hidden shadow-lg sm:rounded-xl p-6 text-white transform hover:scale-105 transition duration-300">
                   <div class="text-3xl font-bold">{{ $totalBooks }}</div>
                   <div class="text-emerald-100 uppercase tracking-wide text-xs font-semibold">Total Books</div>
               </div>
               
               <div class="bg-gradient-to-r from-orange-400 to-red-500 overflow-hidden shadow-lg sm:rounded-xl p-6 text-white transform hover:scale-105 transition duration-300">
                   <div class="text-3xl font-bold">{{ $activeLoans }}</div>
                   <div class="text-orange-100 uppercase tracking-wide text-xs font-semibold">Active & Pending</div>
               </div>
               
               <div class="bg-gradient-to-r from-purple-500 to-pink-600 overflow-hidden shadow-lg sm:rounded-xl p-6 text-white transform hover:scale-105 transition duration-300">
                   <div class="text-3xl font-bold">{{ $pendingLoans }}</div>
                   <div class="text-purple-100 uppercase tracking-wide text-xs font-semibold">Current Pending Requests</div>
               </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="flex space-x-4">
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">Manage Users</a>
                        <a href="{{ route('admin.books.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">Manage Books</a>
                        <a href="{{ route('admin.loans.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">Approve Loans</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
