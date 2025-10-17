@extends('layouts.app')

@section('title', 'Periods Management')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-dark">Periods Management</h2>
            @if (auth()->user()->role === 'Admin' || auth()->user()->role === 'Super Admin')
                <button class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded"
                    onclick="document.getElementById('createModal').style.display='flex'">
                    <i class="fas fa-plus mr-2"></i>Tambah Periode Baru
                </button>
            @endif
        </div>

        <!-- Filter Section -->
        <div class="mb-4">
            <form method="GET" action="{{ route('periods.index') }}" class="flex flex-wrap items-center gap-4">
                <!-- Status Filter -->
                <div class="flex-1 md:w-64">
                    <select name="status_filter" id="status_filter"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm"
                        onchange="this.form.submit()">
                        <option value="all" {{ request('status_filter', 'all') == 'all' ? 'selected' : '' }}>All Status
                        </option>
                        <option value="active" {{ request('status_filter') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status_filter') == 'inactive' ? 'selected' : '' }}>Inactive
                        </option>
                    </select>
                </div>

                <!-- Reset Filter Button -->
                @if (request()->has('status_filter') && request('status_filter') != 'all')
                    <div>
                        <a href="{{ route('periods.index') }}"
                            class="inline-flex items-center px-3 py-2 border border-gray-300 rounded text-sm font-medium hover:bg-gray-100">
                            <i class="fas fa-times mr-2"></i>Reset Filter
                        </a>
                    </div>
                @endif
            </form>

            <!-- Active Filter Info -->
            @if (request()->has('status_filter') && request('status_filter') != 'all')
                <div class="mt-2 text-sm text-gray-600 flex items-center">
                    <i class="fas fa-info-circle mr-1"></i>
                    <span>Showing periods with status:
                        <strong>{{ ucfirst(request('status_filter')) }}</strong>
                    </span>
                </div>
            @endif
        </div>

        <!-- Periods Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="bg-primary text-white text-center">
                        <th class="py-3 px-6 text-left rounded-l-lg">Nama Periode</th>
                        <th class="py-3 px-6 text-left">Tanggal Mulai</th>
                        <th class="py-3 px-6 text-left">Tanggal Selesai</th>
                        <th class="py-3 px-6 text-left">Status</th>
                        <th class="py-3 px-6 text-left rounded-r-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($periods as $period)
                        <tr>
                            <td class="py-3 px-6">{{ $period->name }}</td>
                            <td class="py-3 px-6">{{ \Carbon\Carbon::parse($period->start_date)->format('d M Y') }}</td>
                            <td class="py-3 px-6">{{ \Carbon\Carbon::parse($period->end_date)->format('d M Y') }}</td>
                            <td class="py-3 px-6">
                                <span
                                    class="px-2 py-1 rounded-full text-xs font-medium
                                    {{ $period->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($period->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <button class="bg-info hover:bg-secondary text-white py-1 px-3 rounded mr-2"
                                    onclick="document.getElementById('editModal{{ $period->id }}').style.display='flex'">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="bg-danger hover:bg-secondary text-white py-1 px-3 rounded"
                                    onclick="document.getElementById('deleteModal{{ $period->id }}').style.display='flex'">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div id="editModal{{ $period->id }}"
                            class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                            <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-xl font-bold text-dark">Edit Period</h3>
                                    <button class="text-gray-500 hover:text-gray-700"
                                        onclick="document.getElementById('editModal{{ $period->id }}').style.display='none'">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                <form action="{{ route('periods.update', $period->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-4">
                                        <label class="block text-gray-700 mb-2"
                                            for="edit_name{{ $period->id }}">Name</label>
                                        <input type="text" name="name" id="edit_name{{ $period->id }}"
                                            value="{{ $period->name }}"
                                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                            required>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label class="block text-gray-700 mb-2"
                                                for="edit_start_date{{ $period->id }}">Start Date</label>
                                            <input type="date" name="start_date" id="edit_start_date{{ $period->id }}"
                                                value="{{ $period->start_date }}"
                                                class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                                required>
                                        </div>
                                        <div>
                                            <label class="block text-gray-700 mb-2"
                                                for="edit_end_date{{ $period->id }}">End Date</label>
                                            <input type="date" name="end_date" id="edit_end_date{{ $period->id }}"
                                                value="{{ $period->end_date }}"
                                                class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                                required>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-gray-700 mb-2"
                                            for="edit_status{{ $period->id }}">Status</label>
                                        <select name="status" id="edit_status{{ $period->id }}"
                                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                            required>
                                            <option value="active" {{ $period->status == 'active' ? 'selected' : '' }}>
                                                Active</option>
                                            <option value="inactive" {{ $period->status == 'inactive' ? 'selected' : '' }}>
                                                Inactive</option>
                                        </select>
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="button"
                                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                            onclick="document.getElementById('editModal{{ $period->id }}').style.display='none'">Cancel</button>
                                        <button type="submit"
                                            class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Delete Confirmation Modal -->
                        <div id="deleteModal{{ $period->id }}"
                            class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                            <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/3 p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-xl font-bold text-dark">Confirm Delete</h3>
                                    <button class="text-gray-500 hover:text-gray-700"
                                        onclick="document.getElementById('deleteModal{{ $period->id }}').style.display='none'">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                <p class="mb-6">Are you sure you want to delete this period? This action cannot be undone.
                                </p>

                                <form action="{{ route('periods.destroy', $period->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="flex justify-end">
                                        <button type="button"
                                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                            onclick="document.getElementById('deleteModal{{ $period->id }}').style.display='none'">Cancel</button>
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
                {{ $periods->links() }}
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-dark">Tambah Periode Baru</h3>
                <button class="text-gray-500 hover:text-gray-700"
                    onclick="document.getElementById('createModal').style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('periods.store') }}" method="POST">
                @csrf
                @method('POST')
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="name">Name</label>
                    <input type="text" name="name" id="name"
                        class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                        required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2" for="start_date">Start Date</label>
                        <input type="date" name="start_date" id="start_date"
                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                            required>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2" for="end_date">End Date</label>
                        <input type="date" name="end_date" id="end_date"
                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                            required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="status">Status</label>
                    <select name="status" id="status"
                        class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                        required>
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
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
