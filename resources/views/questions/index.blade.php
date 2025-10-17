@extends('layouts.app')

@section('title', 'Pertanyaan untuk ')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-8">

        <div class="py-5">
            <h1 class="text-2xl font-semibold"># Halaman Daftar Pertanyaan</h1>
        </div>
        <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <!-- Klaster -->
            <div>
                <label for="klaster" class="block text-gray-700 font-semibold mb-1">Klaster</label>
                <select name="klaster" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200">
                    <option value="">Semua</option>
                    @foreach ($fetchCluster as $cluster)
                        <option value="{{ $cluster }}" @selected(request('klaster') == $cluster)>
                            Klaster Ke - {{ $cluster }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Search -->
            <div>
                <label for="search" class="block text-gray-700 font-semibold mb-1">Cari Pertanyaan</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200"
                    placeholder="Masukkan kata kunci...">
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button type="submit"
                    class="flex-1 bg-primary hover:bg-secondary text-white font-semibold py-2 rounded-lg shadow transition">
                    Filter
                </button>

                <button type="button"
                    class="flex-1 bg-green-500 hover:bg-green-600 text-white font-semibold py-2 rounded-lg shadow transition"
                    onclick="openModal('importModal')">
                    <i class="fas fa-download mr-2"></i> Import Data
                </button>
            </div>
        </form>



        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Daftar Pertanyaan</h2>
                <p class="text-gray-500 mt-1">Kelola pertanyaan untuk pengajuan</p>
            </div>
            <button
                class="bg-blue-500 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition duration-200"
                onclick="openModal('createModal')">
                <i class="fas fa-plus mr-2"></i> Tambah Pertanyaan
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="bg-primary text-white text-center">
                        <th class="py-3 px-6 text-left rounded-l-lg">Daftar Pertanyaan</th>
                        <th class="py-3 px-6 text-left">Klaster</th>
                        <th class="py-3 px-6 text-center rounded-r-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($questions as $question)
                        <tr class="hover:bg-blue-50 transition duration-150">
                            <td class="py-3 px-6 text-gray-800">
                                {{ Str::limit($question->question_text, 50) }}
                            </td>
                            <td class="py-3 px-6">
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $question->cluster }}
                                </span>
                            </td>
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
                                    <h3 class="text-xl font-bold text-dark">Edit Pertanyaan</h3>
                                    <button class="text-gray-500 hover:text-gray-700"
                                        onclick="document.getElementById('editModal{{ $question->id }}').style.display='none'">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                <form action="{{ route('pertanyaan.update', $question->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-4">
                                        <label class="block text-gray-700 mb-2">Pertanyaan</label>
                                        <textarea name="question_text" rows="3"
                                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary" required>{{ $question->question_text }}</textarea>
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-gray-700 mb-2">Klaster</label>
                                        <input type="number" name="cluster" value="{{ $question->cluster }}"
                                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                            required>
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="button"
                                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                            onclick="document.getElementById('editModal{{ $question->id }}').style.display='none'">Batal</button>
                                        <button type="submit"
                                            class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Delete Modal -->
                        <div id="deleteModal{{ $question->id }}"
                            class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                            <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/3 p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-xl font-bold text-dark">Konfirmasi Hapus</h3>
                                    <button class="text-gray-500 hover:text-gray-700"
                                        onclick="document.getElementById('deleteModal{{ $question->id }}').style.display='none'">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                <p class="mb-6 text-gray-700">
                                    Apakah Anda yakin ingin menghapus pertanyaan ini? Tindakan ini tidak dapat dibatalkan.
                                </p>

                                <form action="{{ route('pertanyaan.destroy', $question->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="flex justify-end">
                                        <button type="button"
                                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                            onclick="document.getElementById('deleteModal{{ $question->id }}').style.display='none'">Batal</button>
                                        <button type="submit"
                                            class="bg-danger hover:bg-secondary text-white font-bold py-2 px-4 rounded">Hapus</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-gray-500">
                                Tidak ada pertanyaan ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $questions->links() }}
            </div>
        </div>

    </div>

    <!-- Create Modal -->
    <div id="createModal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-full mr-3">
                        <i class="fas fa-plus text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Tambah Pertanyaan Baru</h3>
                </div>
                <button onclick="closeModal('createModal')" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <form action="{{ route('pertanyaan.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-5">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-question-circle mr-2 text-blue-500"></i>Pertanyaan
                        </label>
                        <textarea name="question_text" rows="4"
                            class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-3 transition duration-200"
                            placeholder="Masukkan pertanyaan..." required></textarea>
                    </div>
                    <div class="mb-5">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-layer-group mr-2 text-blue-500"></i>Klaster (Contoh Angka 1 - 10)
                        </label>
                        <input type="number" name="cluster"
                            class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-3 transition duration-200"
                            placeholder="Masukkan cluster..." required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('createModal')">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="importModal" class="modal-overlay max-w-full px-4">
        <div class="modal-container w-full max-w-md mx-auto">
            <div class="modal-header flex justify-between items-center mb-4">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-full mr-3">
                        <i class="fas fa-upload text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Import Pertanyaan</h3>
                </div>
                <button onclick="closeModal('importModal')" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form action="{{ route('pertanyaan.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body space-y-5">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-file-import mr-2 text-green-500"></i>Upload File
                        </label>
                        <input type="file" name="data" accept=".xlsx,.csv"
                            class="w-full border-2 border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200 rounded-lg p-3 transition duration-200"
                            required>
                    </div>
                </div>

                <div class="modal-footer flex justify-between mt-5">
                    <a href="{{  asset('Template/Template.xlsx') }}"
                        class="btn-secondary flex items-center gap-2 px-4 py-2 border rounded-lg hover:bg-green-50 transition">
                        <i class="fas fa-download"></i>Download Template
                    </a>
                    <button type="submit"
                        class="bg-green-500 font-semibold text-white flex items-center gap-2 px-4 py-2 rounded-lg">
                        <i class="fa-solid fa-arrow-up-from-bracket"></i>
                        Import
                    </button>

                </div>
            </form>
        </div>
    </div>



    <style>
        .modal-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 50;
            animation: fadeIn 0.3s ease-out;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-container {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease-out;
        }

        .modal-container.max-w-md {
            max-width: 28rem;
        }

        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to bottom, #f9fafb, white);
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            background-color: #f9fafb;
        }

        .btn-primary {
            background: linear-gradient(to right, #3b82f6, #2563eb);
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #2563eb, #1d4ed8);
            transform: translateY(-2px);
            box-shadow: 0 6px 8px -1px rgba(59, 130, 246, 0.4);
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }

        .btn-secondary:hover {
            background-color: #d1d5db;
        }

        .btn-danger {
            background: linear-gradient(to right, #ef4444, #dc2626);
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
            box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            background: linear-gradient(to right, #dc2626, #b91c1c);
            transform: translateY(-2px);
            box-shadow: 0 6px 8px -1px rgba(239, 68, 68, 0.4);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal-overlay')) {
                event.target.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal-overlay.active').forEach(modal => {
                    modal.classList.remove('active');
                });
                document.body.style.overflow = 'auto';
            }
        });
    </script>
@endsection
