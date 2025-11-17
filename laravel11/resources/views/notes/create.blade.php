<x-app-layout>
    <div class="max-w-1xl mx-auto mt-10">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h1 class="text-2xl font-bold text-gray-800">Create New Note</h1>
            </div>

            <div class="p-6">
                <form action="{{ route('notes.store') }}" method="POST" class="space-y-6">
                    @csrf

                    {{-- Title --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" maxlength="100"
                            class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                            placeholder="Enter note title" required>
                    </div>

                    {{-- Content --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Content</label>
                        <textarea name="content" rows="6"
                            class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                            placeholder="Write your note here..." required></textarea>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('notes.index') }}"
                            class="px-4 py-2 bg-gray-500 text-white rounded-lg shadow hover:bg-gray-600">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-gray-500 text-white rounded-lg shadow hover:bg-gray-600">
                            Save Note
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>