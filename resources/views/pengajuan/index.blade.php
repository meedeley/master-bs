@extends('layouts.appuser')

@section('title', 'Pengajuan Management')

@section('content')

    <div class="p-6 md:p-8 prose">
        <div class="max-w-5xl mx-auto">
            <!-- Header Section -->
            <div class="mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Halaman Pengajuan</h1>
                <p class="text-gray-600">Kelola pengajuan dengan mudah dan transparan</p>
            </div>

            @if ($data)
                <!-- Data Card -->
                <div class="overflow-hidden mb-6">
                    <div class="p-6">
                        <!-- Status Bar -->
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 rounded-full {{ $data->is_valid ? 'bg-green-500' : 'bg-yellow-500' }}">
                                </div>
                                <span
                                    class="text-sm font-medium {{ $data->is_valid ? 'text-green-600' : 'text-yellow-600' }}">
                                    {{ $data->is_valid ? 'Valid' : 'Menunggu Validasi' }}
                                </span>

                                <span class="text-sm text-gray-500 font-semibold">DATA ID : {{ $data->id }}</span>
                            </div>

                            @if(!$data->is_valid)
                            <div class="text-sm text-gray-500">

                                 <button onclick="showEditModal()"
                                    class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors duration-200">
                                    <i class="fas fa-edit mr-2"></i>
                                   Perbaiki Pengajuan
                                </button>

                                <button onclick="confirmDelete()"
                                    class="inline-flex items-center px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors duration-200">
                                    <i class="fas fa-trash mr-2"></i>
                                    Hapus
                                </button>
                            </div>
                            @endif
                        </div>

                        <!-- Main Content -->
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $data->judul }}</h3>
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-user mr-2"></i>
                                    {{ $data->user->username }}
                                </div>

                                <div class="prose text-justify">
                                {!! $data->description !!}

                                </div>
                            </div>

                            <!-- Info Grid -->
                            <div class="grid grid-cols-2 gap-4 py-4 border-t border-b border-gray-100">
                                <div>
                                    <div class="text-sm text-gray-500">Dibuat</div>
                                    <div class="font-medium">{{ $data->created_at->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-400">{{ $data->created_at->diffForHumans() }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Terakhir Diubah</div>
                                    <div class="font-medium">{{ $data->updated_at->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-400">{{ $data->updated_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div id="editModal" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50 p-4">
                    <div
                        class="bg-white rounded-lg shadow-xl w-full max-w-2xl p-8 transform transition duration-300 max-h-[90vh] overflow-y-auto">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-2xl font-bold text-gray-900">Edit Pengajuan</h3>
                            <button type="button" class="text-gray-500 hover:text-gray-700 transition text-2xl"
                                onclick="hideEditModal()">
                                <i class="fas fa-xmark"></i>
                            </button>
                        </div>

                        <form action="{{ route('pengajuan.update', $data->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-6">
                                <label for="edit-judul" class="block text-gray-700 font-bold mb-2">Judul Baru</label>
                                <input type="text" name="judul" id="edit-judul" value="{{ $data->judul }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition"
                                    required>
                            </div>

                            <div>
                                <label for="create-description"
                                    class="block text-start text-gray-900 font-bold mb-4 text-lg">
                                    Deskripsi Pengajuan <sup class="text-red-500">*</sup>
                                </label>

                                <!-- Editor -->
                                <div id="create-description" style="height: 300px;"
                                    class="w-full border border-gray-300 rounded-lg overflow-hidden bg-white">
                                    {!! $data->description !!}</div>

                                <!-- Hidden input for form submission -->
                                <textarea id="description-content" name="description" class="hidden"></textarea>
                            </div>

                            <div class="flex mt-4 gap-3">
                                <button type="button"
                                    class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition"
                                    onclick="hideEditModal()">Batal</button>
                                <button type="submit"
                                    class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="overflow-hidden">
                    <div class="px-8  text-center">
                        <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto">Mulai dengan membuat pengajuan baru untuk
                            dapat mengakses fitur-fitur lainnya</p>

                        <!-- Create Form -->
                        <form action="{{ route('pengajuan.store') }}" method="POST" class="max-w-4xl mx-auto">
                            @csrf
                            @method('POST')

                            <div class="bg-gray-50 rounded-lg p-8 border border-gray-200 mb-6">
                                <div class="mb-6">
                                    <label for="create-judul" class="block text-gray-900 font-bold mb-4 text-start text-lg">
                                        Judul Pengajuan <sup class="text-red-500">*</sup>
                                    </label>
                                    <input type="text" name="judul" id="create-judul"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition"
                                        placeholder="Masukkan judul pengajuan Anda..." required>
                                </div>

                                <div>
                                    <label class="block text-start text-gray-900 font-bold mb-4 text-lg">
                                        Deskripsi Pengajuan <sup class="text-red-500">*</sup>
                                    </label>

                                    <!-- Editor -->
                                    <div id="create-description" style="height: 300px;"
                                        class="w-full border border-gray-300 rounded-lg overflow-hidden bg-white"></div>

                                    <!-- Hidden input for form submission -->
                                    <textarea id="description-content" name="description" class="hidden"></textarea>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full inline-flex items-center justify-center px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 text-lg">
                                <i class="fas fa-rocket mr-2"></i>Buat Pengajuan
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>


    @push('scripts')
        <!-- Quill Editor CSS -->
        <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
        <!-- Prose CSS untuk styling preview -->
        <link href="https://cdn.tailwindcss.com/prose.css" rel="stylesheet">

        <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

        <style>
            #create-description {
                font-size: 14px;
            }

            .ql-container {
                font-size: 14px;
            }

            .ql-editor {
                min-height: 300px;
                padding: 15px;
            }

            .ql-toolbar {
                border-top: 1px solid #ddd;
                border-left: 1px solid #ddd;
                border-right: 1px solid #ddd;
                border-radius: 4px 4px 0 0;
            }

            .ql-container {
                border: 1px solid #ddd;
                border-radius: 0 0 4px 4px;
                border-top: none;
            }
        </style>

        <script>
            // Initialize Create Quill Editor
            const quill = new Quill('#create-description', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{
                            'header': [1, 2, 3, 4, 5, 6, false]
                        }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote', 'code-block'],
                        [{
                            'list': 'ordered'
                        }, {
                            'list': 'bullet'
                        }],
                        [{
                            'indent': '-1'
                        }, {
                            'indent': '+1'
                        }],
                        [{
                            'align': []
                        }],
                        ['link', 'image'],
                        ['clean']
                    ]
                },
                placeholder: 'Masukkan deskripsi pengajuan Anda...'
            });

            // Initialize Edit Quill Editor
            let editQuill = null;

            // Update hidden textarea when create editor changes
            quill.on('text-change', function() {
                const editorContent = quill.root.innerHTML;
                document.getElementById('description-content').value = editorContent;
            });

            function showDetailModal() {
                document.getElementById("detailModal").style.display = 'flex';
            }
            // Show Edit Modal Function
            function showEditModal() {
                document.getElementById('editModal').style.display = 'flex';

                // Initialize edit Quill editor if not already initialized
                if (!editQuill) {
                    editQuill = new Quill('#edit-description', {
                        theme: 'snow',
                        modules: {
                            toolbar: [
                                [{
                                    'header': [1, 2, 3, 4, 5, 6, false]
                                }],
                                ['bold', 'italic', 'underline', 'strike'],
                                ['blockquote', 'code-block'],
                                [{
                                    'list': 'ordered'
                                }, {
                                    'list': 'bullet'
                                }],
                                [{
                                    'indent': '-1'
                                }, {
                                    'indent': '+1'
                                }],
                                [{
                                    'align': []
                                }],
                                ['link', 'image'],
                                ['clean']
                            ]
                        },
                        placeholder: 'Masukkan deskripsi pengajuan Anda...'
                    });

                    // Update hidden textarea when edit editor changes
                    editQuill.on('text-change', function() {
                        const editorContent = editQuill.root.innerHTML;
                        document.getElementById('edit-description-content').value = editorContent;
                    });
                }

                // Load existing content into edit editor
                const existingContent = @json($data->description ?? '');
                editQuill.root.innerHTML = existingContent;
                document.getElementById('edit-description-content').value = existingContent;
            }


            // Hide Edit Modal Function
            function hideDetailModal() {
                document.getElementById('detailModal').style.display = 'none';
            }

            // Hide Edit Modal Function
            function hideEditModal() {
                document.getElementById('editModal').style.display = 'none';
            }

            // Handle Create Form Submission
            document.querySelector('form[action*="pengajuan.store"]')?.addEventListener('submit', function(e) {
                const editorContent = quill.root.innerHTML;
                document.getElementById('description-content').value = editorContent;

                // Validate content
                if (!editorContent || editorContent === '<p><br></p>' || editorContent.trim() === '') {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: 'Deskripsi pengajuan tidak boleh kosong!',
                        confirmButtonColor: '#3085d6'
                    });
                }
            });

            // Handle Edit Form Submission
            document.getElementById('editForm')?.addEventListener('submit', function(e) {
                e.preventDefault();

                if (editQuill) {
                    const editorContent = editQuill.root.innerHTML;
                    document.getElementById('edit-description-content').value = editorContent;

                    // Validate content
                    if (!editorContent || editorContent === '<p><br></p>' || editorContent.trim() === '') {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'warning',
                            title: 'Perhatian',
                            text: 'Deskripsi pengajuan tidak boleh kosong!',
                            confirmButtonColor: '#3085d6'
                        });
                    }
                }
            });

            // Confirm Delete Function
            function confirmDelete() {
                Swal.fire({
                    title: 'Konfirmasi Penghapusan',
                    text: @if ($data)
                        "Apakah Anda yakin ingin menghapus pengajuan '{{ $data->judul }}'?"
                    @else
                        ""
                    @endif ,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                }).then((result) => {
                    if (result.isConfirmed) {
                        @if ($data)
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = '{{ route('pengajuan.destroy', $data->id) }}';

                            const csrf = document.createElement('input');
                            csrf.type = 'hidden';
                            csrf.name = '_token';
                            csrf.value = '{{ csrf_token() }}';

                            const method = document.createElement('input');
                            method.type = 'hidden';
                            method.name = '_method';
                            method.value = 'DELETE';

                            form.appendChild(csrf);
                            form.appendChild(method);
                            document.body.appendChild(form);
                            form.submit();
                        @endif
                    }
                });
            }

            // Handle Flash Messages
            $(function() {
                const successMsg = @json(session('success'));
                const errorMsg = @json(session('error'));
                const warningMsg = @json(session('warning'));
                const errors = @json($errors->all() ?? []);

                let alertQueue = [];

                if (successMsg) {
                    alertQueue.push({
                        icon: 'success',
                        title: 'Berhasil',
                        text: successMsg,
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                    });
                }

                if (warningMsg) {
                    alertQueue.push({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: warningMsg,
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                    });
                }

                if (errors.length > 0) {
                    alertQueue.push({
                        icon: 'error',
                        title: 'Terjadi kesalahan',
                        html: errors.map(e => `<div style="text-align:left">${e}</div>`).join(''),
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                    });
                } else if (errorMsg) {
                    alertQueue.push({
                        icon: 'error',
                        title: 'Gagal',
                        text: errorMsg,
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                    });
                }

                function showNextAlert(index) {
                    if (index < alertQueue.length) {
                        Swal.fire(alertQueue[index]).then(() => {
                            showNextAlert(index + 1);
                        });
                    }
                }

                if (alertQueue.length > 0) {
                    showNextAlert(0);
                }
            });
        </script>
    @endpush


@endsection
