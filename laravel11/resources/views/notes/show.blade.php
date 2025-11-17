<x-app-layout>
    <div class="flex justify-center mt-10 px-4">
        <div class="w-full max-w-3xl bg-white p-6 rounded-xl shadow-lg">
            <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Note Details</h1>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <tbody class="divide-y divide-gray-200">
                        <!-- Note Title -->
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 font-semibold text-gray-700 w-1/3">Title</td>

                            <!-- Note Content -->
                            <td class="px-6 py-4 font-semibold text-gray-700">Content</td>


                            <!-- Created Date -->
                            <td class="px-6 py-4 font-semibold text-gray-700">Created</td>
                        </tr>
                        <td class="px-6 py-4 text-gray-800">{{ $note->title }}</td>
                        <td class="px-6 py-4 text-gray-800 whitespace-pre-line">{{ $note->content }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $note->created_at->toDayDateTimeString() }}</td>



                        <tr>

                        </tr>

                        <!-- Actions -->
                        <tr>
                            <td class="px-6 py-4 font-semibold text-gray-700">Actions</td>
                            <td class="px-6 py-4">
                                <div class="flex gap-3">
                                    <a href="{{ route('notes.edit', $note) }}"
                                        class="px-4 py-2 bg-yellow-500 text-white font-semibold rounded-lg shadow hover:bg-yellow-600 transition text-center">
                                        Edit
                                    </a>

                                    <form action="{{ route('notes.destroy', $note) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this note?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-4 py-2 bg-red-500 text-white font-semibold rounded-lg shadow hover:bg-red-600 transition">
                                            Delete
                                        </button>
                                    </form>

                                    <a href="{{ route('notes.index') }}"
                                        class="px-4 py-2 bg-gray-500 text-white font-semibold rounded-lg shadow hover:bg-gray-600 transition text-center">
                                        Back
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>