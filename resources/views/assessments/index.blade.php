@extends('layouts.app')

@section('title', 'Manajemen Penilaian Supervisor')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-8">
        <div class="mb-8 border-b pb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Halaman Penilaian</h1>
                <p class="text-gray-500 mt-1">Kelola pengajuan dengan mudah dan transparan</p>
            </div>

            <form method="GET" action="{{ route('supervisor.penilaian') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pengaju..."
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64" />
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                    <i class="fas fa-search mr-1"></i>Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('supervisor.penilaian') }}"
                        class="bg-gray-200 hover:bg-gray-300 px-3 py-2 rounded-lg font-semibold text-gray-700 transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="py-3 px-6 text-left font-semibold">Nama Pengaju</th>
                        <th class="py-3 px-6 text-left font-semibold">Judul Pengajuan</th>
                        <th class="py-3 px-6 text-center font-semibold">Detail</th>
                        <th class="py-3 px-6 text-left font-semibold">Status Penilaian</th>
                        <th class="py-3 px-6 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($pengajuans as $pengajuan)
                        @php
                            $modalId = 'modal-' . $pengajuan->id;
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-3 px-6 text-gray-800 font-medium">
                                {{ $pengajuan->user->username }}
                            </td>
                            <td class="py-3 px-6 text-gray-700">
                                {{ $pengajuan->judul }}
                            </td>
                            <td class="py-3 px-6 text-center">
                                <button onclick="showModal('{{ $modalId }}')"
                                    class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-2 font-semibold transition">
                                    <i class="fas fa-circle-info mr-2"></i>Lihat Detail
                                </button>

                                <div id="{{ $modalId }}"
                                    class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
                                    <div
                                        class="bg-white rounded-lg shadow-xl w-full max-w-2xl p-8 transform transition duration-300 max-h-[90vh] overflow-y-auto">
                                        <div class="flex justify-between items-center mb-6">
                                            <h3 class="text-2xl font-bold text-gray-900">Detail Pengajuan</h3>
                                            <button type="button"
                                                class="text-gray-500 hover:text-gray-700 transition text-2xl"
                                                onclick="hideModal('{{ $modalId }}')">
                                                <i class="fas fa-xmark"></i>
                                            </button>
                                        </div>

                                        <div class="pb-3 text-justify border-b mb-4">
                                            <h1 class="text-xl font-semibold">{{ $pengajuan->judul }}</h1>
                                            <p class="text-sm text-gray-500 mt-1">
                                                Diajukan oleh: <span
                                                    class="font-medium">{{ $pengajuan->user->username }}</span>
                                            </p>
                                        </div>

                                        <div class="text-gray-700 text-justify mb-6">
                                            {!! $pengajuan->description !!}
                                        </div>

                                        <div class="text-right">
                                            <button onclick="hideModal('{{ $modalId }}')"
                                                class="px-4  w-full py-2 bg-gray-200 hover:bg-gray-300 rounded-md font-semibold transition">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-center align-middle">
                                @php
                                    $isDraft = $pengajuan;
                                    dd($isDraft);

                                    $isAccepted = $pengajuan->status_sp === 'accepted';

                                    if ($isDraft) {
                                        $status = 'Draft';
                                        $bgColor = 'bg-gray-100 text-gray-700 border-gray-400';
                                        $icon = '📝';
                                    } elseif ($isAccepted) {
                                        $status = 'Diterima';
                                        $bgColor = 'bg-green-100 text-green-700 border-green-400';
                                        $icon = '✓';
                                    } else {
                                        $status = 'Belum Dinilai';
                                        $bgColor = 'bg-yellow-100 text-yellow-700 border-yellow-400';
                                        $icon = '⏳';
                                    }
                                @endphp

                                <div
                                    class="inline-flex items-center gap-2 border rounded-md px-3 py-1.5 font-semibold text-sm {{ $bgColor }}">
                                    <span>{{ $icon }}</span>
                                    <span>{{ $status }}</span>
                                </div>
                            </td>


                            <td class="py-3 px-6 text-center">
                                <a href="{{ route('supervisor.detail', $pengajuan->id) }}"
                                    class="group relative inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-violet-600 text-white font-semibold rounded-lg shadow-md hover:bg-violet-700 transition-all duration-300 transform hover:-translate-y-0.5 active:scale-95">
                                    <i class="fas fa-pen-nib text-sm transition-transform group-hover:rotate-12"></i>
                                    <span>Nilai</span>
                                    <span
                                        class="absolute inset-0 rounded-lg ring-2 ring-violet-400 opacity-0 group-hover:opacity-100 transition duration-300"></span>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-gray-500">Belum ada data pengajuan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-6">
                {{ $pengajuans->links() }}
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function showModal(id) {
                const modal = document.getElementById(id);
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                }
            }

            function hideModal(id) {
                const modal = document.getElementById(id);
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                }
            }
        </script>
    @endpush
@endsection
