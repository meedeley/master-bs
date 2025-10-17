@extends('layouts.appuser')

@section('title', 'Dashboard')

@section('content')
        <!-- Main content -->
        <main class="flex-1 overflow-y-auto bg-gray-50 p-4 md:p-6 w-full">
            <!-- Period Info -->
            @if ($activePeriod)
            <div
                class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg shadow-sm mb-6 flex justify-between items-center">
                <div>
                    <h5 class="font-semibold text-blue-800 mb-1">Periode Aktif: {{ $activePeriod->name }}</h5>
                    <p class="text-blue-700 text-sm">Periode:
                        {{ \Carbon\Carbon::parse($activePeriod->start_date)->format('d M Y') }} -
                        {{ \Carbon\Carbon::parse($activePeriod->end_date)->format('d M Y') }}
                    </p>
                </div>
                <span
                    class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $activePeriod->status }}</span>
            </div>
            @else
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-lg shadow-sm mb-6">
                <h5 class="font-semibold text-yellow-800 mb-1">Tidak ada periode aktif</h5>
                <p class="text-yellow-700 text-sm">Saat ini tidak ada periode penilaian yang aktif.</p>
            </div>
            @endif

            <!-- Progress Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Total Soal Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 card-hover p-6">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <p class="text-xs font-semibold text-gray-500 uppercase">Total Soal</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalQuestions }}</h3>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="bi bi-journal-text text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Telah Dikerjakan Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 card-hover p-6">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <p class="text-xs font-semibold text-gray-500 uppercase">Telah Dikerjakan</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $completedCount }}</h3>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="bi bi-check-circle text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Dalam Proses Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 card-hover p-6">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <p class="text-xs font-semibold text-gray-500 uppercase">Dalam Proses</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $inProgressCount }}</h3>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <i class="bi bi-clock-history text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Progress Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 card-hover p-6">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <p class="text-xs font-semibold text-gray-500 uppercase">Progress</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $progressPercentage }}%</h3>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                <div class="bg-blue-600 h-2 rounded-full progress-bar-transition"
                                    style="width: {{ $progressPercentage }}%"></div>
                            </div>
                        </div>
                        <div class="bg-indigo-100 p-3 rounded-full">
                            <i class="bi bi-graph-up text-indigo-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
 @endsection