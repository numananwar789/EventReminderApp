<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Events') }}
            </h2>
            <a href="{{ route('events.create') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('+ New Event') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-400 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($events->isEmpty())
                        <div class="text-center py-6"> {{-- Reduced from py-16 --}}
                            <p class="text-gray-500 italic">{{ __('No events found.') }}</p>
                            <a href="{{ route('events.create') }}"
                                class="mt-2 inline-block text-sm text-indigo-600 hover:text-indigo-900 underline">
                                {{ __('Create your first event') }}
                            </a>
                        </div>
                    @else
                        <div class="divide-y divide-gray-200">
                            @foreach ($events as $event)
                                <div class="py-4 flex justify-between items-center">
                                    <div>
                                        <h3 class="font-bold text-gray-900">{{ $event->title }}</h3>
                                        <p class="text-sm text-gray-500">
                                            {{ $event->event_date->format('D, d M Y h:i A') }}</p>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <a href="{{ route('events.show', $event) }}"
                                            class="text-sm font-medium text-indigo-600 hover:text-indigo-900 transition">
                                            {{ __('View') }}
                                        </a>

                                        <span class="text-gray-300">|</span>

                                        <a href="{{ route('events.edit', $event) }}"
                                            class="text-sm font-medium text-orange-600 hover:text-orange-900 transition">
                                            {{ __('Edit') }}
                                        </a>

                                        <span class="text-gray-300">|</span>

                                        <form action="{{ route('events.destroy', $event) }}" method="POST"
                                            onsubmit="return confirm('{{ __('Confirm delete?') }}')"
                                            class="inline-flex m-0 p-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-sm font-medium text-red-600 hover:text-red-900 transition">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">{{ $events->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
