<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $event->title }}</h2>
            <a href="{{ route('events.index') }}" class="text-sm text-indigo-600 hover:underline">←
                {{ __('Back') }}</a>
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
                <div class="p-6 space-y-6">
                    <div class="mb-4">
                        @if ($status === 'Upcoming')
                            <span
                                class="inline-flex items-center rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                {{ __('Upcoming') }}
                            </span>
                        @else
                            <span
                                class="inline-flex items-center rounded-full bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                {{ __('Passed') }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">{{ __('Date & Time') }}
                        </h3>
                        <p class="mt-1 text-lg text-gray-900">{{ $event->event_date->format('l, d F Y \a\t h:i A') }}
                        </p>
                    </div>

                    @if ($event->description)
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('Description') }}</h3>
                            <p class="mt-1 text-gray-900 whitespace-pre-line">{{ $event->description }}</p>
                        </div>
                    @endif

                    <div class="pt-6 border-t border-gray-100 flex items-center space-x-4">
                        <a href="{{ route('events.edit', $event) }}"
                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-900 transition">
                            {{ __('Edit Event') }}
                        </a>
                        <span class="text-gray-300">|</span>
                        <form action="{{ route('events.destroy', $event) }}" method="POST"
                            onsubmit="return confirm('Delete this event?')" class="inline-flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-sm font-semibold text-red-600 hover:text-red-900 transition">
                                {{ __('Delete Event') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
