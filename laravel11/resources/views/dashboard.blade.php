<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}

                    {{-- Navigation Buttons --}}
                    <div class="mt-4 d-flex flex-wrap gap-2">
                        <a href="{{ route('notes.index') }}"
                           class="btn btn-secondary">
                            <i class="fas fa-sticky-note me-2"></i>My Notes
                        </a>
                        <a href="{{ route('users.index') }}"
                           class="btn btn-primary">
                            <i class="fas fa-users me-2"></i>User Management
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
