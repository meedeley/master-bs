@extends('layouts.app')

@section('title', 'Manajemen Penilaian Supervisor')

@push('css')
<!-- Tambahkan CSS Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    /* Hilangkan style default Select2 */
    .select2-container--default .select2-selection--single {
        /* border: none !important; */
        padding: 5px !important;
        background: transparent !important;
        height: auto !important;
    }

    .select2-tailwind {
        @apply w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm;
    }

    .select2-tailwind-dropdown {
        @apply border border-gray-300 rounded shadow-md text-sm;
    }

    /* Supaya text vertikal tetap rata tengah */
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 1.5rem !important;
        padding-left: 0.25rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 8px !important;
        right: 8px !important;
    }

    /* Status badge styles */
    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-accepted {
        background-color: #D1FAE5;
        color: #065F46;
    }

    .status-rejected {
        background-color: #FEE2E2;
        color: #991B1B;
    }

    .status- {
        background-color: #FEF3C7;
        color: #92400E;
    }

    /* Group row styling */
    .group-row {
        background-color: #f9fafb;
        font-weight: 600;
    }

    .child-row {
        background-color: white;
    }

    .user-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
</style>
@endpush

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-dark">Manajemen Penilaian</h2>
        @if (auth()->user()->role === 'Admin' || auth()->user()->role === 'Super Admin')
        <button class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded"
            onclick="document.getElementById('createModal').style.display='flex'">
            <i class="fas fa-plus mr-2"></i>Tambah Penilaian Baru
        </button>
        @endif
    </div>

    <!-- Filter Section -->
    <div class="mb-4">
        <form method="GET" action="{{ route('assessments.index') }}" class="flex flex-wrap items-center gap-4">
            <!-- User Filter -->
            <div class="flex-1 md:w-64">
                <!-- Select -->
                <select name="user_filter" id="user_filter"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm"
                    onchange="this.form.submit()">
                    <option value="all" {{ request('user_filter', 'all') == 'all' ? 'selected' : '' }}>All Users
                    </option>
                    @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_filter') == $user->id ? 'selected' : '' }}>
                        {{ $user->username }} - {{ $user->opd->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Reset Filter Button -->
            @if (request()->has('user_filter') && request('user_filter') != 'all')
            <div>
                <a href="{{ route('assessments.index') }}"
                    class="inline-flex items-center px-3 py-2 border border-gray-300 rounded text-sm font-medium hover:bg-gray-100">
                    <i class="fas fa-times mr-2"></i>Reset Filter
                </a>
            </div>
            @endif
        </form>

        <!-- Active Filter Info -->
        @if (request()->has('user_filter') && request('user_filter') != 'all')
        <div class="mt-2 text-sm text-gray-600 flex items-center">
            <i class="fas fa-info-circle mr-1"></i>
            <span>Showing assessments for:
                <strong>{{ $users->find(request('user_filter'))->username ?? 'Selected User' }}</strong>
            </span>
        </div>
        @endif
    </div>


    <!-- Assessments Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr class="bg-primary text-white text-center">
                    <th class="py-3 px-6 text-left rounded-l-lg">User</th>
                    <th class="py-3 px-6 text-left">Status</th>
                    <th class="py-3 px-6 text-left">Question</th>
                    <th class="py-3 px-6 text-left">Answer</th>
                    <th class="py-3 px-6 text-left">Link</th>
                    {{-- Kolom Admin --}}
                    @if (auth()->user()->role === 'Admin')
                    <th class="py-3 px-6 text-left">Score</th>
                    <th class="py-3 px-6 text-left">Graded By</th>
                    <th class="py-3 px-6 text-left rounded-r-lg">Actions</th>
                    @endif

                    {{-- Kolom Admin --}}
                    @if (auth()->user()->role === 'Super Admin')
                    <th class="py-3 px-6 text-left">Score</th>
                    <th class="py-3 px-6 text-left">Graded By</th>
                    <th class="py-3 px-6 text-left">Actions</th>
                    @endif

                    {{-- Kolom Supervisor --}}
                    @if (auth()->user()->role === 'Supervisor' || auth()->user()->role === 'Super Admin')
                    <th class="py-3 px-6 text-left">Score</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @php
                $currentUserId = null;
                @endphp

                @foreach ($answers as $answer)
                <tr class="{{ $currentUserId == $answer->user_id ? 'child-row' : 'group-row' }}">
                    <td class="py-3 px-6">
                        @if ($currentUserId != $answer->user_id)
                        <div class="font-semibold">{{ $answer->user->username }}</div>
                        <!-- Tombol untuk Supervisor -->
                        @if (
                        (auth()->user()->role === 'Supervisor' || auth()->user()->role === 'Super Admin') &&
                        $currentUserId != $answer->user_id)
                        <div class="user-actions">
                            <button
                                class="bg-green-600 hover:bg-green-700 text-white text-xs py-1 px-2 rounded"
                                onclick="updateUserStatus({{ $answer->user_id }}, 'accepted')">
                                <i class="fas fa-check mr-1"></i>Accept All
                            </button>
                            <button class="bg-red-600 hover:bg-red-700 text-white text-xs py-1 px-2 rounded"
                                onclick="updateUserStatus({{ $answer->user_id }}, 'rejected')">
                                <i class="fas fa-times mr-1"></i>Reject All
                            </button>
                        </div>
                        @endif
                        @php
                        $currentUserId = $answer->user_id;
                        @endphp
                        @endif
                    </td>
                    <td class="py-3 px-6">
                        @if ($currentUserId == $answer->user_id)
                        <span class="status-badge status-{{ $answer->status_sp ?? 'In Review' }}">
                            {{ $answer->status_sp ? ucfirst($answer->status_sp) : 'In Review' }}
                        </span>
                        @endif
                    </td>
                    <td class="py-3 px-6">{{ $answer->question->question_text }}</td>
                    <td class="py-3 px-6">{{ Str::limit($answer->answer_text, 50) }}</td>
                    <td class="py-3 px-6">
                        <a href="{{ $answer->url_link }}"
                            class="inline-block bg-blue-500 text-white px-4 py-2 text-center rounded-lg shadow hover:bg-blue-600 transition duration-200">
                            link
                        </a>
                    </td>
                    {{-- Admin / Super Admin --}}
                    @if (auth()->user()->role === 'Admin' || auth()->user()->role === 'Super Admin')
                    <td class="py-3 px-6">{{ $answer->score ?? 'Not graded' }}</td>
                    <td class="py-3 px-6">{{ $answer->gradedBy->username ?? 'Not graded' }}</td>
                    <td class="py-3 px-6 text-center">
                        <button class="bg-info hover:bg-secondary text-white py-1 px-3 rounded mr-2"
                            onclick="document.getElementById('editModal{{ $answer->id }}').style.display='flex'">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="bg-danger hover:bg-secondary text-white py-1 px-3 rounded"
                            onclick="document.getElementById('deleteModal{{ $answer->id }}').style.display='flex'">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                    @endif
                    {{-- Supervisor / Super Admin --}}
                    @if (auth()->user()->role === 'Supervisor' || auth()->user()->role === 'Super Admin')
                    <td class="py-3 px-6">
                        <input type="number" class="score-input w-16 px-2 py-1 border rounded"
                            value="{{ $answer->score ?? '' }}"
                            onchange="updateScore({{ $answer->id }}, this.value)">
                    </td>
                    @endif
                </tr>

                <!-- Edit Modal -->
                <div id="editModal{{ $answer->id }}"
                    class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-dark">Edit Assessment</h3>
                            <button class="text-gray-500 hover:text-gray-700"
                                onclick="document.getElementById('editModal{{ $answer->id }}').style.display='none'">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <form action="{{ route('assessments.update', $answer->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2"
                                    for="edit_user_id{{ $answer->id }}">User</label>
                                <input type="text" value="{{ $users->find($answer->user_id)->username ?? '' }}"
                                    name="user_id"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                    readonly>
                                <input type="hidden" name="user_id" value="{{ $answer->user_id }}">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2"
                                    for="edit_question_id{{ $answer->id }}">Question</label>
                                <select name="question_id" id="edit_question_id{{ $answer->id }}"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                    required>
                                    @foreach ($questions as $question)
                                    <option value="{{ $question->id }}"
                                        {{ $answer->question_id == $question->id ? 'selected' : '' }}>
                                        {{ Str::limit($question->question_text, 50) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2"
                                    for="edit_answer_text{{ $answer->id }}">Answer Text</label>
                                <textarea name="answer_text" id="edit_answer_text{{ $answer->id }}" rows="4"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary" required>{{ $answer->answer_text }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2"
                                    for="edit_score{{ $answer->id }}">Score</label>
                                <input type="number" name="score" id="edit_score{{ $answer->id }}"
                                    value="{{ $answer->score }}"
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>

                            <div class="flex justify-end">
                                <button type="button"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                    onclick="document.getElementById('editModal{{ $answer->id }}').style.display='none'">Cancel</button>
                                <button type="submit"
                                    class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded">Update</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Delete Confirmation Modal -->
                <div id="deleteModal{{ $answer->id }}"
                    class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/3 p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-dark">Confirm Delete</h3>
                            <button class="text-gray-500 hover:text-gray-700"
                                onclick="document.getElementById('deleteModal{{ $answer->id }}').style.display='none'">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <p class="mb-6">Are you sure you want to delete this assessment? This action cannot be
                            undone.</p>

                        <form action="{{ route('assessments.destroy', $answer->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="flex justify-end">
                                <button type="button"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                    onclick="document.getElementById('deleteModal{{ $answer->id }}').style.display='none'">Cancel</button>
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
            {{ $answers->links() }}
        </div>
    </div>
</div>

<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-dark">Tambah Penilaian Baru</h3>
            <button class="text-gray-500 hover:text-gray-700"
                onclick="document.getElementById('createModal').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form action="{{ route('assessments.store') }}" method="POST">
            @csrf
            @method('POST')
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="user_id">Pengguna</label>
                <select name="user_id" id="user_id"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                    required>
                    <option value="">Select User</option>
                    @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->username }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="question_id">Pertanyaan</label>
                <select name="question_id" id="question_id"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                    required>
                    <option value="">Select Question</option>
                    @foreach ($questions as $question)
                    <option value="{{ $question->id }}">{{ Str::limit($question->question_text, 50) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="answer_text">Text Jawaban</label>
                <textarea name="answer_text" id="answer_text" rows="4"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary" required></textarea>
            </div>

            <div class="flex justify-end">
                <button type="button"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                    onclick="document.getElementById('createModal').style.display='none'">Cancel</button>
                <button type="submit"
                    class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<!-- Tambahkan JS jQuery & Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('#user_filter').select2({
            placeholder: "Pilih user",
            allowClear: true,
            width: '100%' // biar ngikutin lebar w-full
        });
    });
</script>

<script>
    function updateScore(answerId, score) {
        if (score < 0 || score > 100) {
            Swal.fire({
                title: 'Nilai tidak valid!',
                text: 'Score harus di antara 0 - 100',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Tampilkan indikator loading
        Swal.fire({
            title: 'Sedang diproses...',
            text: 'Mohon tunggu, nilai sedang disimpan',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        fetch(`/assessments/${answerId}/score`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    score: score
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message || 'Score berhasil disimpan',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload(); // reload setelah klik OK
                    });
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: data.message || 'Gagal menyimpan score',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Terjadi Kesalahan!',
                    text: 'Terjadi error saat menyimpan score',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
    }

    function updateUserStatus(userId, status) {
        // Konversi status ke teks Indonesia
        const statusText = status === 'accepted' ? 'setujui' : 'tolak';

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: `Apakah Anda yakin ingin ${statusText} semua jawaban dari pengguna ini?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: `Ya, ${statusText}!`,
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan indikator loading
                Swal.fire({
                    title: 'Sedang diproses...',
                    text: 'Mohon tunggu, status sedang diperbarui',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });

                fetch(`/assessments/user/${userId}/status`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            status_sp: status
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: data.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // Reload halaman setelah user klik OK
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: data.message || 'Gagal memperbarui status',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            title: 'Terjadi Kesalahan!',
                            text: 'Terjadi error saat memperbarui status',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    });
            }
        });
    }
</script>
@endpush