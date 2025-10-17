@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-dark">User Management</h2>
        <button class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded"
            onclick="document.getElementById('createModal').style.display='flex'">
            <i class="fas fa-plus mr-2"></i>Add New User
        </button>
    </div>

    <!-- Users Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr class="bg-primary text-white text-center">
                    <th class="py-3 px-6 text-left rounded-l-lg">Username</th>
                    <th class="py-3 px-6 text-left">Email</th>
                    <th class="py-3 px-6 text-left">Role</th>
                    <th class="py-3 px-6 text-left">OPD</th>
                    <th class="py-3 px-6 text-left">Created At</th>
                    <th class="py-3 px-6 rounded-r-lg">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6">{{ $user->username }}</td>
                    <td class="py-3 px-6">{{ $user->email }}</td>
                    <td class="py-3 px-6">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="py-3 px-6">{{ $user->opd ? $user->opd->name : '-' }}</td>
                    <td class="py-3 px-6">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="py-3 px-6 text-center">
                        <button class="bg-info hover:bg-secondary text-white py-1 px-3 rounded mr-2"
                            onclick="document.getElementById('editModal{{ $user->id }}').style.display='flex'">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="bg-danger hover:bg-secondary text-white py-1 px-3 rounded"
                            onclick="document.getElementById('deleteModal{{ $user->id }}').style.display='flex'">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div id="editModal{{ $user->id }}"
                    class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-dark">Edit User</h3>
                            <button class="text-gray-500 hover:text-gray-700"
                                onclick="document.getElementById('editModal{{ $user->id }}').style.display='none'">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <form action="{{ route('users.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2" for="edit_username">Username</label>
                                <input type="text" name="username" id="edit_username"
                                    value="{{ $user->username }}"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2" for="edit_email">Email</label>
                                <input type="email" name="email" id="edit_email" value="{{ $user->email }}"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2" for="edit_password">Password (Leave blank to
                                    keep current password)</label>
                                <input type="password" name="password" id="edit_password"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2" for="edit_password_confirmation">Confirm
                                    Password</label>
                                <input type="password" name="password_confirmation" id="edit_password_confirmation"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2" for="edit_role">Role</label>
                                <select name="role" id="edit_role"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                    required>
                                    <option value="Admin" {{ $user->role == 'Admin' ? 'selected' : '' }}>Admin
                                    </option>
                                    <option value="Supervisor" {{ $user->role == 'Supervisor' ? 'selected' : '' }}>
                                        Supervisor</option>
                                    <option value="User" {{ $user->role == 'User' ? 'selected' : '' }}>User
                                    </option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2" for="edit_opd_id">OPD</label>
                                <select name="opd_id" id="edit_opd_id"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary">
                                    <option value="">Pilih OPD (Opsional)</option>
                                    @foreach ($opds as $opd)
                                    <option value="{{ $opd->id }}"
                                        {{ $user->opd_id == $opd->id ? 'selected' : '' }}>
                                        {{ $opd->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex justify-end">
                                <button type="button"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                    onclick="document.getElementById('editModal{{ $user->id }}').style.display='none'">Cancel</button>
                                <button type="submit"
                                    class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded">Update</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Delete Confirmation Modal -->
                <div id="deleteModal{{ $user->id }}"
                    class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/3 p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-dark">Confirm Delete</h3>
                            <button class="text-gray-500 hover:text-gray-700"
                                onclick="document.getElementById('deleteModal{{ $user->id }}').style.display='none'">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <p class="mb-6">Are you sure you want to delete user
                            <strong>{{ $user->username }}</strong>? This action cannot be undone.
                        </p>

                        <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="flex justify-end">
                                <button type="button"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                    onclick="document.getElementById('deleteModal{{ $user->id }}').style.display='none'">Cancel</button>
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
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-dark">Add New User</h3>
            <button class="text-gray-500 hover:text-gray-700"
                onclick="document.getElementById('createModal').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            @method('POST')
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="username">Username</label>
                <input type="text" name="username" id="username"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="email">Email</label>
                <input type="email" name="email" id="email"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="password">Password</label>
                <input type="password" name="password" id="password"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="role">Role</label>
                <select name="role" id="role"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                    required>
                    <option value="">Select Role</option>
                    <option value="Admin">Admin</option>
                    <option value="Supervisor">Supervisor</option>
                    <option value="User">User</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="opd_id">OPD</label>
                <select name="opd_id" id="opd_id"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Pilih OPD (Opsional)</option>
                    @foreach ($opds as $opd)
                    <option value="{{ $opd->id }}">{{ $opd->name }}</option>
                    @endforeach
                </select>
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