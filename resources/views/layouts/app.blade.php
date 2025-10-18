<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSS Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4361ee',
                        secondary: '#3f37c9',
                        success: '#4cc9f0',
                        danger: '#f72585',
                        warning: '#f8961e',
                        info: '#4895ef',
                        dark: '#212529',
                        light: '#f8f9fa',
                    }
                }
            }
        }
    </script>
    <style>
        /* Semua link dan span */
        nav[role="navigation"] a.relative.inline-flex,
        nav[role="navigation"] span.relative.inline-flex {
            padding: 0.5rem 0.75rem;
            /* px-4 py-2 */
            border-radius: 0.375rem;
            /* rounded-md */
            font-size: 0.875rem;
            /* text-sm */
            font-weight: 500;
            /* font-medium */
            border: 1px solid #d1d5db;
            /* gray-300 */
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }

        /* Link normal */
        nav[role="navigation"] a.relative.inline-flex {
            color: #4361ee;
            /* primary */
            background-color: #ffffff;
            /* putih */
        }

        nav[role="navigation"] a.relative.inline-flex:hover {
            color: #ffffff;
            background-color: #3f37c9;
            /* secondary */
        }

        /* Active page */
        nav[role="navigation"] span[aria-current="page"]>span.relative.inline-flex {
            color: #ffffff !important;
            /* teks putih */
            background-color: #4361ee !important;
            /* primary */
            border-color: #4361ee !important;
            /* border primary */
            cursor: default;
        }

        /* Tombol disabled (prev/next) */
        nav[role="navigation"] span[aria-disabled="true"]>span.relative.inline-flex {
            color: #9ca3af !important;
            /* teks gray-400 */
            background-color: #f8f9fa !important;
            /* light */
            border-color: #e5e7eb !important;
            /* gray-200 */
            cursor: not-allowed;
        }

        /* Prev/Next icon buttons */
        nav[role="navigation"] a[rel="prev"],
        nav[role="navigation"] a[rel="next"] {
            color: #4361ee;
            /* primary */
            background-color: #ffffff;
        }

        nav[role="navigation"] a[rel="prev"]:hover,
        nav[role="navigation"] a[rel="next"]:hover {
            color: #ffffff;
            background-color: #3f37c9;
            /* secondary */
        }

        /* Prev/Next yang aktif (misal page 2, tombol prev/next ikut highlight) */
        nav[role="navigation"] a[rel="prev"][aria-current="page"],
        nav[role="navigation"] a[rel="next"][aria-current="page"] {
            color: #ffffff;
            background-color: #4361ee;
            /* primary */
            border-color: #4361ee;
        }
    </style>
    @stack('css')
</head>

<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="hidden md:flex md:w-64 flex-col bg-white shadow-lg">
            <div class="p-5 border-b">
                <h1 class="text-xl font-bold text-primary">Admin Panel</h1>
            </div>
            <div class="flex-grow overflow-y-auto">
                <nav class="p-4">
                    <div class="mb-6">
                        <p class="text-xs uppercase text-gray-500 font-semibold px-3 mb-3">Menu Utama</p>

                        {{-- Dashboard --}}
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center p-3 rounded-lg mb-2 transition duration-300
                {{ request()->routeIs('dashboard') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-home mr-3"></i>
                            <span>Dashboard</span>
                        </a>

                        @if (auth()->user()->role === 'Super Admin' || auth()->user()->role === 'Admin')
                            <a href="{{ route('pengajuanadmin') }}"
                                class="flex items-center p-3 rounded-lg mb-2 transition duration-300
                {{ request()->routeIs('pengajuanadmin') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-list mr-3"></i>
                                <span>Manajemen Pengajuan</span>
                            </a>

                              <a href="{{ route('pertanyaan.index') }}"
                                class="flex items-center p-3 rounded-lg mb-2 transition duration-300
                {{ request()->routeIs('pertanyaan.*') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fa fa-receipt mr-3"></i>
                                <span>Daftar Pertanyaan</span>
                            </a>

                            {{-- Period --}}
                            <a href="{{ route('periods.index') }}"
                                class="flex items-center p-3 rounded-lg mb-2 transition duration-300
                    {{ request()->routeIs('periods.*') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-calendar-alt mr-3"></i>
                                <span>Pengaturan Periode</span>
                            </a>
                            {{-- Opd --}}
                            <a href="{{ route('opds.index') }}"
                                class="flex items-center p-3 rounded-lg mb-2 transition duration-300
                    {{ request()->routeIs('opds.*') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-building mr-3"></i>
                                <span>Pengaturan OPD</span>
                            </a>
                            {{-- Users --}}


                            <a href="{{ route('users.index') }}"
                                class="flex items-center p-3 rounded-lg mb-2 transition duration-300
        {{ request()->routeIs('users.*') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-users mr-3"></i>
                                <span>Pengaturan Pengguna</span>
                            </a>
                        @endif

                        {{-- Assessment --}}
                        @if (auth()->user()->role === 'Supervisor')
                            <a href="{{ route('supervisor.penilaian') }}"
                                class="flex items-center p-3 rounded-lg mb-2 transition duration-300
                {{ request()->routeIs('assessments.*') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-tasks mr-3"></i>
                                <span>Daftar Tugas Penilaian</span>
                            </a>
                        @endif
                    </div>
                </nav>
            </div>

            <div class="p-4 mt-auto border-t">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center p-3 rounded-lg text-gray-700 hover:bg-red-100 hover:text-red-600 transition duration-300">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center">
                        <button class="md:hidden mr-3 text-gray-600">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        {{-- <h2 class="text-xl font-semibold">Dashboard</h2> --}}
                    </div>
                    <div class="flex items-center">
                        <div class="relative">
                            <button class="relative">
                                <div
                                    class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white font-bold">
                                    <span>AD</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-5 bg-gray-100">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- JS Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Stack untuk JavaScript khusus halaman -->
    @stack('scripts')

    @if (session('success'))
        <script>
            toastr.success("{{ session('success') }}");
        </script>
    @endif

    @if (session('error'))
        <script>
            toastr.error("{{ session('error') }}");
        </script>
    @endif

    <script>
        // Script sederhana untuk toggle sidebar di mode mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.querySelector('button.md\\:hidden');
            const sidebar = document.querySelector('.hidden.md\\:flex');

            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('hidden');
                sidebar.classList.toggle('absolute');
                sidebar.classList.toggle('z-50');
            });
        });
    </script>
</body>

</html>
