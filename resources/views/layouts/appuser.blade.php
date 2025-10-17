<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Pengguna</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSS Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        secondary: {
                            50: '#f8f9fc',
                            100: '#f1f3f9',
                            200: '#e2e7f2',
                            300: '#cbd3e6',
                            400: '#a0aec0',
                            500: '#6b7280',
                            600: '#4b5563',
                            700: '#374151',
                            800: '#1f2937',
                            900: '#111827',
                        },
                        success: '#1cc88a',
                        warning: '#f6c23e',
                        danger: '#e74a3b',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            width: 100%;
        }

        body {
            font-family: 'Inter', sans-serif;
            overflow: hidden;
        }

        body.swal2-shown {
            overflow: hidden !important;
        }

        .sidebar-transition {
            transition: all 0.3s ease;
        }

        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }

        .status-badge {
            transition: all 0.2s ease;
        }

        .table-row-hover:hover {
            background-color: #f9fafb;
        }

        .progress-bar-transition {
            transition: width 0.5s ease-in-out;
        }

        /* SweetAlert Fix */
        .swal2-container {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100% !important;
            height: 100% !important;
            z-index: 9999 !important;
        }

        .swal2-backdrop {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            z-index: 9998 !important;
        }

        .swal2-popup {
            position: fixed !important;
            z-index: 10000 !important;
        }
    </style>
</head>

<body x-data="main()" class="bg-gray-50 flex w-screen">

    <div
        class="sidebar-transition w-64 bg-gradient-to-b from-primary-700 to-primary-900 text-white hidden md:flex md:flex-col h-screen">
        <div class="p-5 border-b border-primary-600">
            <h1 class="text-xl font-bold">Sistem Penilaian</h1>
        </div>
        <nav class="mt-6 flex-1 overflow-y-auto">
            {{-- Dashboard --}}
            <a href="{{ route('user-dashboard') }}"
                class="flex items-center px-4 py-3 mt-2 mx-2 rounded
                    {{ request()->routeIs('user-dashboard')
                        ? 'bg-primary-800 border-l-4 border-white text-white'
                        : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                <i class="bi bi-speedometer2 mr-3"></i>
                <span>Dashboard</span>
            </a>

            {{-- Pengajuan --}}
            <a href="{{ route('pengajuan.index') }}"
                class="flex items-center px-4 py-3 mt-2 mx-2 rounded
                    {{ request()->routeIs('pengajuan.*')
                        ? 'bg-primary-800 border-l-4 border-white text-white'
                        : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                <i class="bi bi-journal-text mr-3"></i>
                <span>Pengajuan Penilaian</span>
            </a>


            @php
                $userId = auth()->user()->id;
                $pengajuan = App\Models\Pengajuan::query()->where('user_id', $userId)->first();

                $canDoSelfAssessment = $pengajuan?->is_valid == true ?? false;

            @endphp
            <div class="mx-2 mt-2">
                <a href="{{ route('answers.index') }}"
                    class="flex items-center px-4 py-3 rounded transition
        {{ request()->routeIs('answers.index')
            ? 'bg-primary-800 border-l-4 border-white text-white'
            : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}
        {{ !$canDoSelfAssessment ? 'opacity-50 cursor-not-allowed pointer-events-none' : 'cursor-pointer' }}"
                    {{ !$canDoSelfAssessment ? 'onclick="return false;"' : '' }}>
                    <i class="bi bi-stickies mr-3"></i>
                    <span>Penilaian Mandiri</span>
                </a>


                <!-- Badge di bawah -->
                <div class="px-4 flex justify-end py-2">
                    @if ($canDoSelfAssessment)
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="bi bi-check-circle mr-1"></i>
                            Di Setujui
                        </span>
                    @else
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <i class="bi bi-x-circle mr-1"></i>
                            Tidak Di Setujui
                        </span>
                    @endif
                </div>
            </div>
        </nav>

        {{-- Logout --}}
        <div class="p-4 border-t border-primary-600">
            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full text-left flex items-center px-4 py-3 rounded
                        text-primary-100 hover:bg-primary-800 hover:text-white transition">
                    <i class="bi bi-box-arrow-right mr-3"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div x-show="mobileSidebarOpen" class="fixed inset-0 bg-black bg-opacity-50 z-30 md:hidden"
        @click="mobileSidebarOpen = false" x-transition:enter="transition ease-in-out duration-300"
        x-transition:leave="transition ease-in-out duration-300" style="display: none;">
    </div>

    <!-- Mobile Sidebar -->
    <div x-show="mobileSidebarOpen"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-gradient-to-b from-primary-700 to-primary-900 text-white md:hidden sidebar-transition"
        x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform"
        x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" style="display: none;">
        <div class="p-5 border-b border-primary-600 flex justify-between items-center">
            <h1 class="text-xl font-bold">Sistem Penilaian</h1>
            <button @click="mobileSidebarOpen = false" class="text-white hover:text-gray-200">
                <i class="bi bi-x-lg text-2xl"></i>
            </button>
        </div>
        <nav class="mt-6">
            <a href="{{ route('user-dashboard') }}" @click="mobileSidebarOpen = false"
                class="flex items-center px-4 py-3 mt-2 rounded
                    {{ request()->routeIs('user-dashboard')
                        ? 'bg-primary-800 border-l-4 border-white text-white mx-2'
                        : 'text-primary-100 hover:bg-primary-800 hover:text-white mx-2' }}">
                <i class="bi bi-speedometer2 mr-3"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('pengajuan.index') }}" @click="mobileSidebarOpen = false"
                class="flex items-center px-4 py-3 mt-2 rounded
                    {{ request()->routeIs('pengajuan.*')
                        ? 'bg-primary-800 border-l-4 border-white text-white mx-2'
                        : 'text-primary-100 hover:bg-primary-800 hover:text-white mx-2' }}">
                <i class="bi bi-journal-text mr-3"></i>
                <span>Pengajuan Penilaian</span>
            </a>

            <div class="p-4 border-t border-primary-600 mt-6">
                <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full text-left flex items-center px-4 py-3 rounded
                            text-primary-100 hover:bg-primary-800 hover:text-white transition">
                        <i class="bi bi-box-arrow-right mr-3"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden w-full">
        <!-- Header -->
        <header class="bg-white border-b border-gray-200 py-4 px-6 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center">
                <button @click="mobileSidebarOpen = true" class="text-gray-500 mr-4 md:hidden hover:text-gray-700">
                    <i class="bi bi-list text-2xl"></i>
                </button>
                <h2 class="text-2xl font-semibold text-gray-800">Dashboard Pengguna</h2>
            </div>
            <div class="flex items-center space-x-3">
                <span class="text-gray-600 hidden md:block">Selamat datang,</span>
                <span class="font-medium text-gray-800">{{ Auth::user()->name }}</span>
                <img class="w-8 h-8 rounded-full"
                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=fff"
                    alt="Profile">
            </div>
        </header>

        <!-- Main content -->
        <main class="flex-1 overflow-y-auto bg-gray-50 p-4 md:p-6 w-full">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        function main() {
            return {
                mobileSidebarOpen: false,

                init() {
                    // Perbaikan SweetAlert
                    this.setupSweetAlertFix();

                    // Setup filter functionality
                    const filterButtons = document.querySelectorAll('.filter-btn');
                    const questionsList = document.getElementById('questions-list');

                    if (questionsList) {
                        const rows = questionsList.querySelectorAll('tr');
                        const filterDropdown = document.getElementById('filterDropdown');
                        const filterDropdownButton = document.getElementById('filterDropdownButton');

                        if (filterDropdownButton && filterDropdown) {
                            // Toggle dropdown
                            filterDropdownButton.addEventListener('click', function() {
                                filterDropdown.classList.toggle('hidden');
                            });

                            // Close dropdown when clicking outside
                            document.addEventListener('click', function(event) {
                                const isClickInside = filterDropdownButton.contains(event.target) ||
                                    filterDropdown.contains(event.target);
                                if (!isClickInside) {
                                    filterDropdown.classList.add('hidden');
                                }
                            });

                            filterButtons.forEach(button => {
                                button.addEventListener('click', function(e) {
                                    e.preventDefault();

                                    // Update active state
                                    filterButtons.forEach(btn => btn.classList.remove('active'));
                                    this.classList.add('active');

                                    // Hide dropdown after selection on mobile
                                    if (window.innerWidth < 768) {
                                        filterDropdown.classList.add('hidden');
                                    }

                                    const filter = this.getAttribute('data-filter');

                                    rows.forEach(row => {
                                        if (filter === 'all') {
                                            row.classList.remove('hidden');
                                        } else {
                                            const statusBadge = row.querySelector('.status-badge');
                                            const statusText = statusBadge.textContent
                                                .toLowerCase();

                                            if (
                                                (filter === 'not_started' &&
                                                    statusText === 'belum dikerjakan') ||
                                                (filter === 'in_progress' && (
                                                    statusText === 'dalam proses' ||
                                                    statusText === 'draft')) ||
                                                (filter === 'completed' && (
                                                    statusText === 'selesai' ||
                                                    statusText === 'diterima' ||
                                                    statusText === 'ditolak')) ||
                                                (filter === 'graded' && (statusText ===
                                                    'telah dinilai' ||
                                                    statusText === 'dalam review'))
                                            ) {
                                                row.classList.remove('hidden');
                                            } else {
                                                row.classList.add('hidden');
                                            }
                                        }
                                    });
                                });
                            });
                        }
                    }
                },

                setupSweetAlertFix() {
                    // Intercept Swal.fire calls
                    const originalFire = Swal.fire;
                    Swal.fire = function(...args) {
                        // Ensure body stays hidden during alert
                        document.body.style.overflow = 'hidden';
                        return originalFire.apply(this, args);
                    };

                    // Listen for alert close
                    document.addEventListener('swal2.didClose', () => {
                        document.body.style.overflow = 'hidden';
                    });
                }
            }
        }
    </script>

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif

    @stack('scripts')
</body>

</html>
