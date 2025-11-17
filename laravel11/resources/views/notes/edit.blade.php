<x-app-layout>
    <div class="max-w-2xl mx-auto mt-6 bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Edit Note</h1>

        <form action="{{ route('notes.update', $note) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block font-semibold">Title</label>
                <input type="text" name="title" value="{{ $note->title }}" maxlength="100"
                       class="w-full border rounded p-2 focus:ring focus:ring-blue-200" required>
            </div>

            <div>
                <label class="block font-semibold">Content</label>
                <textarea name="content" rows="5" 
                          class="w-full border rounded p-2 focus:ring focus:ring-blue-200" required>{{ $note->content }}</textarea>
            </div>

            <button type="submit" 
                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Update Note
            </button>
        </form>
    </div>
</x-app-layout>
