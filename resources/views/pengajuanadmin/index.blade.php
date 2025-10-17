@extends('layouts.app')

@section('title', 'Manajemen Pengajuan')

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .select2-container--default .select2-selection--single {
            padding: 5px !important;
            background: transparent !important;
            height: auto !important;
        }

        .select2-tailwind {
            @apply w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary text-sm;
        }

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

        .status-pending {
            background-color: #FEF3C7;
            color: #92400E;
        }
    </style>
@endpush

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-dark">Manajemen Pengajuan</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="bg-primary text-white text-center">
                        <th class="py-3 px-6 text-left rounded-l-lg">Judul Pengajuan</th>
                        <th class="py-3 px-6 text-left">Nama Pengaju</th>
                        <th class="py-3 px-6 text-left">OPD Pengaju</th>
                        <th class="py-3 px-6 text-left">Status</th>
                        <th class="py-3 px-6 text-left">Dibuat Pada</th>
                        <th class="py-3 px-6 text-left">Periksa Pengajuan</th>
                        <th class="py-3 px-6 rounded-r-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $value)
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6">{{ $value->judul }}</td>
                            <td class="py-3 px-6">{{ $value->user->username }}</td>
                            <td class="py-3 px-6">{{ $value->user->opd->name }}</td>
                            <td class="py-3 px-6">
                                <span
                                    class="px-2 py-1 rounded-full text-xs {{ $value->is_valid == 1 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $value->is_valid == 1 ? 'Valid' : 'Belum Valid' }}
                                </span>
                            </td>


                            <td class="py-3 px-6">{{ $value->created_at->format('d M Y') }}</td>

                            <td class="py-3 px-6 text-white">
                                <button onclick="showDetailPengajuan()" class="bg-blue-500 rounded-lg px-3 py-2"><i
                                        class="fas mr-2 fa-circle-info"></i>Detail</button>
                            </td>

                            <td class="py-3 px-6 text-center space-x-1">

                                {{-- Tombol Validasi / Batalkan --}}
                                <button
                                    class="inline-flex items-center px-3 py-1.5 text-white text-xs font-medium rounded focus:outline-none focus:ring-2 focus:ring-offset-2
                            {{ $value->is_valid == 1 ? 'bg-yellow-500 hover:bg-yellow-600 focus:ring-yellow-400' : 'bg-green-600 hover:bg-green-700 focus:ring-green-500' }}"
                                    onclick="toggleValidasi({{ $value->id }}, {{ $value->is_valid }})">
                                    <i class="fas fa-check-circle"></i>
                                </button>

                                {{-- Tombol Hapus --}}
                                <button
                                    class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                    onclick="document.getElementById('deleteModal{{ $value->id }}').style.display='flex'">
                                    <i class="fas fa-trash"></i>
                                </button>

                            </td>
                        </tr>

                        <!-- Delete Confirmation Modal -->
                        <div id="deleteModal{{ $value->id }}"
                            class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
                            <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/3 p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-xl font-bold text-dark">Confirm Delete</h3>
                                    <button class="text-gray-500 hover:text-gray-700"
                                        onclick="document.getElementById('deleteModal{{ $value->id }}').style.display='none'">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                <p class="mb-6">Apakah Anda yakin ingin menghapus pengajuan
                                    <strong>{{ $value->judul }}</strong>? Tindakan ini tidak dapat dibatalkan.
                                </p>

                                <form action="{{ route('pengajuan.destroy', $value->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="flex justify-end">
                                        <button type="button"
                                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
                                            onclick="document.getElementById('deleteModal{{ $value->id }}').style.display='none'">Batal</button>
                                        <button type="submit"
                                            class="bg-danger hover:bg-secondary text-white font-bold py-2 px-4 rounded">Hapus</button>
                                    </div>
                                </form>
                            </div>
                        </div>


                        {{-- Detail Pengajuan --}}
                        <div id="detailModal"
                            class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50 p-4">
                            <div
                                class="bg-white rounded-lg shadow-xl w-full max-w-2xl p-8 transform transition duration-300 max-h-[90vh] overflow-y-auto">
                                <div class="flex justify-between items-center mb-6">
                                    <h3 class="text-2xl font-bold text-gray-900">Detail Pengajuan</h3>
                                    <button type="button" class="text-gray-500 hover:text-gray-700 transition text-2xl"
                                        onclick="hideDetailPengajuan()">
                                        <i class="fas fa-xmark"></i>
                                    </button>
                                </div>


                                {{-- Judul Pengajuan --}}
                                <div class="pb-2">
                                    <h1 class="text-xl font-semibold">{{ $value->judul }}</h1>
                                </div>

                                <div>
                                    <p class="text-base">{!! $value->description !!}</p>
                                </div>
                                <button onclick="hideDetailPengajuan()"
                                    class="w-full bg-gray-200 py-2 px-3 rounded-lg font-semibold">Tutup</button>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 px-6 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-inbox text-gray-400 text-5xl mb-3"></i>
                                    <p class="text-gray-500 text-lg font-medium">Belum ada pengajuan</p>
                                    <p class="text-gray-400 text-sm">Data pengajuan akan muncul di sini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Modal --}}
    <script>
        function showDetailPengajuan() {
            document.getElementById("detailModal").style.display = "flex";
        }

        function hideDetailPengajuan() {
            document.getElementById("detailModal").style.display = "none";
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function toggleValidasi(id, currentStatus) {
            const newStatus = currentStatus === 1 ? 0 : 1;
            const actionText = newStatus === 1 ? 'Validasi' : 'Batalkan Validasi';
            const confirmColor = newStatus === 1 ? '#16A34A' : '#EAB308';

            Swal.fire({
                title: `${actionText} Data?`,
                text: `Apakah Anda yakin ingin ${actionText.toLowerCase()} pengajuan ini?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: confirmColor,
                cancelButtonColor: '#6B7280',
                confirmButtonText: `Ya, ${actionText}`,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`{{ route('savevalidasiadmin') }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                id: id,
                                is_valid: newStatus
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Berhasil!', data.message, 'success').then(() => location.reload());
                            } else {
                                Swal.fire('Gagal!', data.message, 'error');
                            }
                        })
                        .catch(() => {
                            Swal.fire('Error!', 'Terjadi kesalahan pada server.', 'error');
                        });
                }
            });
        }
    </script>
@endpush