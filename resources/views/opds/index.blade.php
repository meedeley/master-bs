@extends('layouts.app')

@section('title', 'OPD Management')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-dark">Pengaturan Organisasi Perangkat Daerah</h2>
            @if (auth()->user()->role === 'Admin' || auth()->user()->role === 'Super Admin')
                <button class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded"
                    onclick="document.getElementById('createModal').style.display='flex'">
                    <i class="fas fa-plus mr-2"></i>Tambah OPD Baru
                </button>
            @endif
        </div>

        <!-- OPDs Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="bg-primary text-white text-center">
                        <th class="py-3 px-6 text-left rounded-l-lg">Name</th>
                        <th class="py-3 px-6 text-left">Address</th>
                        <th class="py-3 px-6 text-left">Created At</th>
                        <th class="py-3 px-6 text-left rounded-r-lg">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($opds as $opd)
                        <tr>
                            <td class="py-3 px-6">{{ $opd->name }}</td>
                            <td class="py-3 px-6">{{ $opd->address ?? '-' }}</td>
                            <td class="py-3 px-6">{{ $opd->created_at->format('d M Y') }}</td>
                            <td class="py-3 px-6 text-center">
                                <button class="bg-info hover:bg-secondary text-white py-1 px-3 rounded mr-2"
                                    onclick="document.getElementById('editModal{{ $opd->id }}').style.display='flex'">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="bg-danger hover:bg-secondary text-white py-1 px-3 rounded"
                                    onclick="document.getElementById('deleteModal{{ $opd->id }}').style.display='flex'">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div id="editModal{{ $opd->id }}"
                            class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                            <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-xl font-bold text-dark">Edit OPD</h3>
                                    <button class="text-gray-500 hover:text-gray-700"
                                        onclick="document.getElementById('editModal{{ $opd->id }}').style.display='none'">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                <form action="{{ route('opds.update', $opd->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-4">
                                        <label class="block text-gray-700 mb-2"
                                            for="edit_name{{ $opd->id }}">Name</label>
                                        <input type="text" name="name" id="edit_name{{ $opd->id }}"
                                            value="{{ $opd->name }}"
                                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                            required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-gray-700 mb-2"
                                            for="edit_address{{ $opd->id }}">Address</label>
                                        <textarea name="address" id="edit_address{{ $opd->id }}" rows="3"
                                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary">{{ $opd->address }}</textarea>
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="button"
                                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                            onclick="document.getElementById('editModal{{ $opd->id }}').style.display='none'">Cancel</button>
                                        <button type="submit"
                                            class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Delete Confirmation Modal -->
                        <div id="deleteModal{{ $opd->id }}"
                            class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                            <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/3 p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-xl font-bold text-dark">Confirm Delete</h3>
                                    <button class="text-gray-500 hover:text-gray-700"
                                        onclick="document.getElementById('deleteModal{{ $opd->id }}').style.display='none'">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                <p class="mb-6">Are you sure you want to delete "{{ $opd->name }}"? This action cannot
                                    be undone.</p>

                                <form action="{{ route('opds.destroy', $opd->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="flex justify-end">
                                        <button type="button"
                                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                            onclick="document.getElementById('deleteModal{{ $opd->id }}').style.display='none'">Cancel</button>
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
                {{ $opds->links() }}
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-dark">Add New OPD</h3>
                <button class="text-gray-500 hover:text-gray-700"
                    onclick="document.getElementById('createModal').style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('opds.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="name">Name</label>
                    <input type="text" name="name" id="name"
                        class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="address">Address</label>
                    <textarea name="address" id="address" rows="3"
                        class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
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
