<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Activity Logs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <ul class="divide-y divide-gray-200">
                        @foreach($logs as $log)
                        <li class="py-4 flex justify-between">
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $log->user ? $log->user->name : 'System' }} 
                                    <span class="text-gray-500 font-normal">performed</span> 
                                    {{ $log->action }}
                                </span>
                                <span class="text-sm text-gray-500">{{ $log->description }}</span>
                            </div>
                            <div class="text-sm text-gray-400">
                                {{ $log->created_at->diffForHumans() }}
                            </div>
                        </li>
                        @endforeach
                    </ul>
                     <div class="mt-4">
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
