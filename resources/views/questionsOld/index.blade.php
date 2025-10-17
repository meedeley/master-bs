@extends('layouts.app')

@section('title', 'Questions Management')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-dark">Questions Management</h2>
        <button class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded"
            onclick="document.getElementById('createModal').style.display='flex'">
            <i class="fas fa-plus mr-2"></i>Add New Question
        </button>
    </div>

    <!-- Questions Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr class="bg-primary text-white text-center">
                    {{-- <th class="py-3 px-6 text-left bg-primary text-white">NO</th> --}}
                    <th class="py-3 px-6 text-left rounded-l-lg">Question Text</th>
                    <th class="py-3 px-6 text-left">Cluster</th>
                    <th class="py-3 px-6 rounded-r-lg">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($questions as $question)
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    {{-- <td class="py-3 px-6">{{ $question->id }}</td> --}}
                    <td class="py-3 px-6">{{ Str::limit($question->question_text, 50) }}</td>
                    <td class="py-3 px-6">{{ $question->cluster }}</td>
                    <td class="py-3 px-6 text-center">
                        <button class="bg-info hover:bg-secondary text-white py-1 px-3 rounded mr-2"
                            onclick="document.getElementById('editModal{{ $question->id }}').style.display='flex'">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="bg-danger hover:bg-secondary text-white py-1 px-3 rounded"
                            onclick="document.getElementById('deleteModal{{ $question->id }}').style.display='flex'">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>


                <!-- Edit Modal -->
                <div id="editModal{{ $question->id }}"
                    class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-dark">Edit Question</h3>
                            <button class="text-gray-500 hover:text-gray-700"
                                onclick="document.getElementById('editModal{{ $question->id }}').style.display='none'">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <form id="editForm" action="{{ route('questions.update', $question->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2" for="edit_question_text">Question
                                    Text</label>
                                <textarea name="question_text" id="edit_question_text" rows="4"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary" required>{{ $question->question_text }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2" for="edit_cluster">Cluster</label>
                                <input type="text" name="cluster" id="edit_cluster"
                                    value="{{ $question->cluster }}"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                    required>
                            </div>

                            <div class="flex justify-end">
                                <button type="button"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                    onclick="document.getElementById('editModal{{ $question->id }}').style.display='none'">Cancel</button>
                                <button type="submit"
                                    class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded">Update</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Delete Confirmation Modal -->
                <div id="deleteModal{{ $question->id }}"
                    class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/3 p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-dark">Confirm Delete</h3>
                            <button class="text-gray-500 hover:text-gray-700"
                                onclick="document.getElementById('deleteModal{{ $question->id }}').style.display='none'">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <p class="mb-6">Are you sure you want to delete this question? This action cannot be
                            undone.</p>

                        <form id="deleteForm" action="{{ route('questions.destroy', $question->id) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="flex justify-end">
                                <button type="button"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                    onclick="document.getElementById('deleteModal{{ $question->id }}').style.display='none'">Cancel</button>
                                <button type="submit"
                                    class="bg-danger hover:bg-secondary text-white font-bold py-2 px-4 rounded">Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $questions->links() }}
        </div>
    </div>
</div>

<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-dark">Add New Question</h3>
            <button class="text-gray-500 hover:text-gray-700"
                onclick="document.getElementById('createModal').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form action="{{ route('questions.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="question_text">Question Text</label>
                <textarea name="question_text" id="question_text" rows="4"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary" required></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="cluster">Cluster</label>
                <input type="text" name="cluster" id="cluster"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary" required>
            </div>

            <div class="flex justify-end">
                <button type="button"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                    onclick="document.getElementById('createModal').style.display='none'">Cancel</button>
                <button type="submit"
                    class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@endpush