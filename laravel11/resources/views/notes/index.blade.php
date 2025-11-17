<x-app-layout>
    <div class="max-w-4xl mx-auto mt-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">My Notes</h1>
            <a href="{{ route('notes.create') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
               + Create Note
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse($notes as $note)
                <div class="p-4 border rounded shadow bg-white">
                    <h2 class="text-xl font-semibold">{{ $note->title }}</h2>
                    <p class="text-gray-700 mt-1">{{ Str::limit($note->content, 120) }}</p>
                    <div class="flex justify-between items-center mt-3">
                        <small class="text-gray-500">Created: {{ $note->created_at->format('d M, Y h:i A') }}</small>
                        <div class="flex gap-3">
                            <a href="{{ route('notes.show', $note) }}" class="text-blue-600 hover:underline">View</a>
                            <a href="{{ route('notes.edit', $note) }}" class="text-yellow-600 hover:underline">Edit</a>
                            <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Delete this note?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-600">No notes found. Start by creating one!</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notes->links() }}
        </div>
    </div>
</x-app-layout>
