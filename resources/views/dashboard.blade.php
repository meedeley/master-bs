@extends('layouts.app')

@section('title', 'Questions Management')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <!-- Header Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Pertanyaan Card -->
            <div
                class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Total Pertanyaan</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalQuestions }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-blue-100 text-blue-500">
                        <i class="fas fa-question-circle text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Jawaban Card -->
            <div
                class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Total Jawaban</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalAnswers }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-green-100 text-green-500">
                        <i class="fas fa-comments text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Jawaban Perlu Dinilai Card -->
            <div
                class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-cyan-500 transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Jawaban Perlu Dinilai</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $ungradedAnswers }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-cyan-100 text-cyan-500">
                        <i class="fas fa-clipboard-list text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Pengguna Terdaftar Card -->
            <div
                class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-amber-500 transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Pengguna Terdaftar</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalUsers }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-amber-100 text-amber-500">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Area Chart -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800">Statistik Jawaban per Cluster</h3>
                    </div>
                    <div class="p-6">
                        <div class="chart-area h-80">
                            <canvas id="clusterChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pie Chart -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800">Distribusi Pertanyaan per Cluster</h3>
                    </div>
                    <div class="p-6">
                        <div class="chart-pie pt-4 pb-2 h-64">
                            <canvas id="questionPieChart"></canvas>
                        </div>
                        <div class="mt-4 text-center text-sm text-gray-600" id="pieChartLegend">
                            <!-- Legend akan diisi oleh JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        // Data untuk chart
        const clusterData = @json($clusterStats);
        const questionDistribution = @json($questionDistribution);

        // Area Chart Example
        var ctx = document.getElementById("clusterChart");
        var myLineChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: Object.keys(clusterData),
                datasets: [{
                    label: "Jumlah Jawaban",
                    lineTension: 0.3,
                    backgroundColor: "rgba(79, 70, 229, 0.05)",
                    borderColor: "rgba(79, 70, 229, 1)",
                    pointRadius: 4,
                    pointBackgroundColor: "rgba(79, 70, 229, 1)",
                    pointBorderColor: "rgba(79, 70, 229, 1)",
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: "rgba(79, 70, 229, 1)",
                    pointHoverBorderColor: "rgba(79, 70, 229, 1)",
                    pointHitRadius: 10,
                    pointBorderWidth: 2,
                    data: Object.values(clusterData),
                }],
            },
            options: {
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        left: 10,
                        right: 25,
                        top: 25,
                        bottom: 0
                    }
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            fontColor: "#6B7280"
                        }
                    }],
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            maxTicksLimit: 5,
                            padding: 10,
                            fontColor: "#6B7280"
                        },
                        gridLines: {
                            color: "rgb(229, 231, 235)",
                            zeroLineColor: "rgb(229, 231, 235)",
                            drawBorder: false,
                            borderDash: [2],
                            zeroLineBorderDash: [2]
                        }
                    }],
                },
                legend: {
                    display: false
                },
                tooltips: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyFontColor: "#4B5563",
                    titleMarginBottom: 10,
                    titleFontColor: '#374151',
                    titleFontSize: 14,
                    borderColor: '#E5E7EB',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    intersect: false,
                    mode: 'index',
                    caretPadding: 10,
                }
            }
        });

        // Pie Chart Example
        var ctx = document.getElementById("questionPieChart");
        var myPieChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(questionDistribution),
                datasets: [{
                    data: Object.values(questionDistribution),
                    backgroundColor: [
                        '#4F46E5', '#10B981', '#0EA5E9', '#F59E0B',
                        '#EF4444', '#8B5CF6', '#EC4899', '#6366F1'
                    ],
                    hoverBackgroundColor: [
                        '#3730A3', '#059669', '#0284C7', '#D97706',
                        '#DC2626', '#7C3AED', '#DB2777', '#4F46E5'
                    ],
                    hoverBorderColor: "rgba(249, 250, 251, 1)",
                    borderWidth: 2,
                }],
            },
            options: {
                maintainAspectRatio: false,
                tooltips: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyFontColor: "#4B5563",
                    borderColor: '#E5E7EB',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    caretPadding: 10,
                },
                legend: {
                    display: false
                },
                cutoutPercentage: 70,
            },
        });

        // Generate legend for pie chart
        const legendContainer = document.getElementById('pieChartLegend');
        Object.keys(questionDistribution).forEach((cluster, index) => {
            const color = myPieChart.data.datasets[0].backgroundColor[index];
            legendContainer.innerHTML += `
                <span class="inline-flex items-center m-1">
                    <span class="w-3 h-3 rounded-full inline-block mr-1" style="background-color: ${color}"></span>
                    ${cluster}
                </span>
            `;
        });

        // Initialize DataTable
        $(document).ready(function() {
            $('#recentAnswersTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
                },
                "order": [
                    [3, "desc"]
                ],
                "pageLength": 5,
                "lengthMenu": [5, 10, 25, 50],
                "drawCallback": function(settings) {
                    // Menambahkan hover effect pada baris tabel
                    $('#recentAnswersTable tbody tr').hover(
                        function() {
                            $(this).addClass('bg-gray-50');
                        },
                        function() {
                            $(this).removeClass('bg-gray-50');
                        }
                    );
                }
            });
        });
    </script>
@endpush
