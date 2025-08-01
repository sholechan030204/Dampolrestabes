@extends('layouts.app', ['title' => 'Dashboard', 'subtitle' => 'Ringkasan data dan statistik laporan'])

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Laporan -->
        <div class="stats-card rounded-2xl p-6 card-hover animate-fade-in">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Jumlah Laporan</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalLaporans }}</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-up text-green-500 text-sm mr-1"></i>
                        <span class="text-sm text-green-600">+12% dari bulan lalu</span>
                    </div>
                </div>
                <div class="bg-blue-500 bg-opacity-10 p-4 rounded-xl">
                    <i class="fas fa-file-alt text-2xl text-blue-500"></i>
                </div>
            </div>
        </div>

        <!-- Kategori Laporan -->
        <div class="stats-card rounded-2xl p-6 card-hover animate-fade-in" style="animation-delay: 0.1s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Kategori Laporan</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalKategori }}</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-minus text-yellow-500 text-sm mr-1"></i>
                        <span class="text-sm text-gray-500">Tidak ada perubahan</span>
                    </div>
                </div>
                <div class="bg-purple-500 bg-opacity-10 p-4 rounded-xl">
                    <i class="fas fa-tags text-2xl text-purple-500"></i>
                </div>
            </div>
        </div>

        <!-- Wilayah -->
        <div class="stats-card rounded-2xl p-6 card-hover animate-fade-in" style="animation-delay: 0.2s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Wilayah</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalWilayah }}</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-up text-green-500 text-sm mr-1"></i>
                        <span class="text-sm text-green-600">+1 wilayah baru</span>
                    </div>
                </div>
                <div class="bg-green-500 bg-opacity-10 p-4 rounded-xl">
                    <i class="fas fa-map-marker-alt text-2xl text-green-500"></i>
                </div>
            </div>
        </div>

        <!-- Laporan Hari Ini -->
        <div class="stats-card rounded-2xl p-6 card-hover animate-fade-in" style="animation-delay: 0.3s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Laporan Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $laporanHariIni }}</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-clock text-orange-500 text-sm mr-1"></i>
                        <span class="text-sm text-orange-600">Real-time</span>
                    </div>
                </div>
                <div class="bg-orange-500 bg-opacity-10 p-4 rounded-xl">
                    <i class="fas fa-clock text-2xl text-orange-500"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart and Recent Reports -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Chart -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 card-hover animate-fade-in"
            style="animation-delay: 0.4s;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Data Aduan Masyarakat Perbulan/Pertahun</h3>
                    <p class="text-sm text-gray-500">Statistik laporan masuk per hari</p>
                </div>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-xs font-medium bg-blue-100 text-blue-600 rounded-lg">Bulanan</button>
                    <button
                        class="px-3 py-1 text-xs font-medium text-gray-500 hover:bg-gray-100 rounded-lg">Tahunan</button>
                </div>
            </div>

            <div class="h-64">
                <canvas id="reportChart"></canvas>
            </div>
        </div>

        <!-- Recent Reports -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 card-hover animate-fade-in"
            style="animation-delay: 0.5s;">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Laporan Terbaru</h3>
                <a href="{{ route('laporan.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="space-y-4">
                @forelse(\App\Models\Laporan::with(['kategoriLaporan', 'wilayah'])->latest()->limit(5)->get() as $laporan)
                    <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-file-alt text-blue-600"></i>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $laporan->nama_pelapor }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $laporan->kategoriLaporan->jenis_laporan }} •
                                {{ $laporan->wilayah->wilayah }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $laporan->formatted_created_at }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Baru
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Belum ada laporan terbaru</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 card-hover animate-fade-in"
        style="animation-delay: 0.6s;">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('laporan.create') }}"
                class="btn-primary text-white rounded-xl p-4 text-center hover:shadow-lg transition-all duration-300 group">
                <i class="fas fa-plus text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-medium">Buat Laporan Baru</p>
            </a>

            <a href="{{ route('polsek.index') }}"
                class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl p-4 text-center hover:shadow-lg transition-all duration-300 group">
                <i class="fas fa-building text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-medium">Kelola Polsek</p>
            </a>

            <a href="#"
                class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-xl p-4 text-center hover:shadow-lg transition-all duration-300 group">
                <i class="fas fa-chart-line text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-medium">Lihat Statistik</p>
            </a>

            <a href="#"
                class="bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-xl p-4 text-center hover:shadow-lg transition-all duration-300 group">
                <i class="fas fa-cog text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-medium">Pengaturan</p>
            </a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart Configuration
            const ctx = document.getElementById('reportChart').getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(102, 126, 234, 0.3)');
            gradient.addColorStop(1, 'rgba(102, 126, 234, 0.05)');

            const monthlyData = @json($monthlyData);

            // Prepare chart data
            const labels = monthlyData.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short'
                });
            });

            const data = monthlyData.map(item => item.count);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels.length ? labels : ['20-Jan-2022', '22-Jan-2023', '24-Jan-2023',
                        '25-Jan-2023'
                    ],
                    datasets: [{
                        label: 'Jumlah Laporan',
                        data: data.length ? data : [1, 1, 2, 1],
                        borderColor: '#667eea',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#667eea',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 3,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#6B7280'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#F3F4F6'
                            },
                            ticks: {
                                color: '#6B7280',
                                stepSize: 1
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });
        });
    </script>
@endpush
