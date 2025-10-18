@extends('layouts.app')

@section('title', 'Manajemen Penilaian Supervisor')

@section('content')
    <div class="bg-white rounded-xl shadow-2xl p-8 transition-shadow duration-300">
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <h2 class="text-3xl font-extrabold text-gray-900 flex items-center">
                <i class="fas fa-user-shield text-blue-500 mr-3"></i>
                Manajemen Penilaian Supervisor
            </h2>
            @if (auth()->user()->role === 'Admin' || auth()->user()->role === 'Super Admin')
                <button
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2.5 px-5 rounded-lg shadow-lg transition duration-300 transform hover:scale-105"
                    onclick="document.getElementById('createModal').style.display='flex'">
                    <i class="fas fa-plus mr-2"></i>Tambah Penilaian Baru
                </button>
            @endif
        </div>

        @if (auth()->user()->role === 'Supervisor' || auth()->user()->role === 'Super Admin')
            <div class="mb-8 bg-blue-50 rounded-xl p-6 border border-blue-200 shadow-inner">
                <h3 class="text-xl font-bold text-gray-800 mb-5 border-b border-blue-200 pb-3 flex items-center">
                    <i class="fas fa-tasks mr-3 text-blue-500"></i>
                    Kelola Penilaian Per Pengguna
                </h3>

                <div class="grid grid-cols-1 gap-6">
                    @php $groupedAnswers = $answers->groupBy('user_id'); @endphp

                    @foreach ($groupedAnswers as $userId => $userAnswers)
                        <div
                            class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-5 border border-gray-100 transform hover:-translate-y-0.5">
                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">

                                {{-- Detail User --}}
                                <div class="flex items-center space-x-4">
                                    <div
                                        class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-lg shadow-md">
                                        {{ strtoupper(substr($userAnswers->first()->user->username, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg text-gray-900">
                                            {{ $userAnswers->first()->user->username }}</p>
                                        <p class="text-sm text-gray-500">{{ $userAnswers->count() }} Item Penilaian</p>
                                    </div>
                                </div>

                                {{-- Catatan Supervisor --}}
                                <div class="flex-grow mx-0 md:mx-4 w-full md:w-auto mt-3 md:mt-0">
                                    <label for="note_{{ $userId }}"
                                        class="block text-sm font-semibold text-gray-700 mb-1">Catatan Supervisor:</label>
                                    <textarea id="note_{{ $userId }}" placeholder="Tambahkan catatan untuk pengguna ini..."
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm h-16 transition duration-150">{{ $userAnswers->first()->supervisor_note ?? '' }}</textarea>
                                </div>

                                {{-- Aksi --}}
                                <div class="flex space-x-3 flex-shrink-0 mt-3 md:mt-0">
                                    <button
                                        class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200 flex items-center text-sm"
                                        onclick="updateUserStatus({{ $userId }}, 'accepted')">
                                        <i class="fas fa-check-circle mr-2"></i>Simpan Penilaian
                                    </button>
                                    <button
                                        class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200 flex items-center text-sm"
                                        onclick="updateUserStatus({{ $userId }}, 'rejected')">
                                        <i class="fas fa-times-circle mr-2"></i>Tolak Penilaian
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- TABEL PENILAIAN --}}
        <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Detail Penilaian</h3>
        <div class="overflow-x-auto shadow-lg rounded-xl border border-gray-200">
            <table class="min-w-full bg-white divide-y divide-gray-200">
                <thead class="bg-blue-500 text-white">
                    <tr>
                        <th class="py-3 px-6 text-left font-semibold">Hasil Penilaian Mandiri</th>
                        <th class="py-3 px-6 text-left w-1/5 font-semibold">URL Pendukung</th>
                        @if (auth()->user()->role === 'Admin' || auth()->user()->role === 'Super Admin')
                            <th class="py-3 px-6 text-center w-1/12 font-semibold">Skor Supervisor</th>
                            <th class="py-3 px-6 text-center w-1/12 font-semibold rounded-tr-xl">Aksi Admin</th>
                        @endif
                        @if (auth()->user()->role === 'Supervisor' || auth()->user()->role === 'Super Admin')
                            <th class="py-3 px-6 text-center w-1/6 font-semibold rounded-tr-xl">Status Penilaian</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($answers as $answer)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="py-4 px-6">
                                <button onclick="showDetail(this)"
                                    class="py-2 px-4 bg-blue-500 rounded-full text-white font-medium text-sm shadow-md hover:bg-blue-600 transition duration-200 transform hover:scale-105"
                                    data-answer-text="{{ $answer->answer_text }}"
                                    data-question-text="{{ $answer->question->question_text }}"
                                    data-independent-score="{{ $answer->score_independent ?? 'Belum Dinilai' }}">
                                    <i class="fas fa-search-plus mr-1"></i>Lihat Detail
                                </button>
                            </td>

                            <td class="py-4 px-6">
                                <a href="{{ $answer->url_link }}" target="_blank"
                                    class="inline-flex items-center bg-blue-100 text-blue-700 px-3 py-1 rounded-full shadow hover:bg-blue-200 transition duration-200 text-xs font-medium">
                                    <i class="fas fa-external-link-alt mr-1"></i>Akses URL
                                </a>
                            </td>


                            <td class="py-4 px-6 text-center">
                                <select
                                    class="w-20 px-2 py-1 border border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white"
                                    onchange="updateScore({{ $answer->id }}, this.value)">
                                    <option value="">Nilai</option>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" {{ $answer->score == $i ? 'selected' : '' }}>
                                            {{ $i }}</option>
                                    @endfor
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4 p-4">
                {{ $answers->links() }}
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    <div id="detailModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-70 transition-opacity duration-300">
        <div id="detailModalContent"
            class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl mx-4 p-6 transform transition-all duration-500 scale-90 opacity-0">
            <div class="flex justify-between items-center border-b border-gray-200 pb-4 mb-5">
                <h3 class="text-2xl font-extrabold text-blue-600 flex items-center">
                    <i class="fas fa-clipboard-list mr-3"></i> Detail Penilaian Mandiri
                </h3>
                <button class="text-gray-500 hover:text-red-600 transition duration-200" onclick="closeDetailModal()">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <div class="mb-5 p-4 bg-blue-50 border border-blue-300 rounded-xl flex items-center justify-between shadow-sm">
                <p class="font-semibold text-lg text-gray-800 flex items-center">
                    <i class="fas fa-star text-blue-500 text-xl mr-3"></i> Skor Penilaian Mandiri:
                </p>
                <p id="modalIndependentScore" class="text-3xl font-extrabold text-blue-700 tracking-wider">...</p>
            </div>

            <div class="mb-5">
                <p class="font-bold text-gray-700 mb-2 border-l-4 border-blue-500 pl-3">Pertanyaan:</p>
                <p id="modalQuestionText"
                    class="text-gray-800 italic bg-gray-100 p-4 rounded-lg border border-gray-200 shadow-inner"></p>
            </div>

            <div class="mb-6">
                <p class="font-bold text-gray-700 mb-2 border-l-4 border-blue-500 pl-3">Jawaban:</p>
                <div id="modalAnswerText"
                    class="text-gray-800 p-5 bg-blue-50 border-2 border-blue-200 rounded-lg whitespace-pre-wrap overflow-y-auto max-h-80 shadow-inner">
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="button"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2.5 px-6 rounded-lg transition duration-200 shadow-md"
                    onclick="closeDetailModal()">Tutup</button>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/debounce@1.2.1/debounce.min.js"></script>

    <script>
        function showDetail(buttonElement) {
            // Ambil data dari attribute
            const answerText = buttonElement.getAttribute('data-answer-text');
            const questionText = buttonElement.getAttribute('data-question-text');
            const independentScore = buttonElement.getAttribute('data-independent-score');

            const modal = document.getElementById('detailModal');
            const modalContent = document.getElementById('detailModalContent');

            // Isi konten modal
            document.getElementById('modalQuestionText').textContent = questionText;
            document.getElementById('modalAnswerText').textContent = answerText;
            document.getElementById('modalIndependentScore').textContent = independentScore;

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            setTimeout(() => {
                modalContent.classList.remove('scale-90', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 3);
        }

        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            const modalContent = document.getElementById('detailModalContent');

            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-90', 'opacity-0');

            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 5);
        }

        function updateScore(answerId, score) {

            console.log(score)
            if (!score || score < 1 || score > 5) {
                Swal.fire({
                    title: 'Nilai tidak valid!',
                    text: 'Nilai harus di antara 1 - 5',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            Swal.fire({
                title: 'Sedang diproses...',
                text: 'Mohon tunggu, nilai sedang disimpan',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });

            fetch(`/supervisor/penilaian/nilai/${answerId}`, {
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
                            text: data.message || 'Nilai berhasil disimpan',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: data.message || 'Gagal menyimpan nilai',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Terjadi Kesalahan!',
                        text: error,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
        }

        function updateUserStatus(userId, status) {
            const statusText = status === 'accepted' ? 'menyetujui' : 'menolak';
            const note = document.getElementById(`note_${userId}`).value;

            Swal.fire({
                title: 'Konfirmasi Aksi',
                text: `Apakah Anda yakin ingin ${statusText} SEMUA jawaban dari pengguna ini?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: status === 'accepted' ? '#10B981' : '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: `Ya, ${statusText.charAt(0).toUpperCase() + statusText.slice(1)} Semua!`,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Sedang diproses...',
                        text: 'Mohon tunggu, status sedang diperbarui',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });

                    fetch(`/supervisor/penilaian/${userId}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                status_sp: status,
                                supervisor_note: note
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
                                    window.location.href = '/supervisor/penilaian';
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
