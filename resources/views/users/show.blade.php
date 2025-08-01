@extends('layouts.app', ['title' => 'Detail Personil', 'subtitle' => 'Detail informasi personil kepolisian'])

@section('content')
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('users.index') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600">
                    <i class="fas fa-users mr-2"></i>
                    Data Polisi
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    <span class="text-sm font-medium text-gray-500">Detail: {{ $user->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
            <p class="text-gray-600">{{ $user->email }}</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <a href="{{ route('users.edit', $user) }}" 
               class="inline-flex items-center px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <a href="{{ route('users.assign-role', $user) }}" 
               class="inline-flex items-center px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition-colors">
                <i class="fas fa-user-tag mr-2"></i>
                Assign Role
            </a>
            <a href="{{ route('users.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-8 text-center text-white">
                    <div class="w-24 h-24 mx-auto mb-4">
                        @if($user->image)
                            <img class="w-24 h-24 rounded-full object-cover border-4 border-white" 
                                 src="{{ asset('storage/' . $user->image) }}" 
                                 alt="{{ $user->name }}">
                        @else
                            <img class="w-24 h-24 rounded-full border-4 border-white" 
                                 src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&color=667eea&background=ffffff&size=96" 
                                 alt="{{ $user->name }}">
                        @endif
                    </div>
                    <h3 class="text-xl font-semibold">{{ $user->name }}</h3>
                    <p class="text-indigo-100 text-sm">{{ $user->email }}</p>
                    
                    <!-- Role Badge -->
                    <div class="mt-4">
                        @php
                            $userRole = $user->getRoleNames()->first() ?? 'User';
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white border border-white border-opacity-30">
                            @switch($userRole)
                                @case('Admin')
                                    <i class="fas fa-crown mr-1"></i>
                                    Admin
                                    @break
                                @case('Petugas')
                                    <i class="fas fa-shield-alt mr-1"></i>
                                    Petugas
                                    @break
                                @case('User')
                                    <i class="fas fa-user mr-1"></i>
                                    User
                                    @break
                                @default
                                    <i class="fas fa-question mr-1"></i>
                                    {{ $userRole }}
                            @endswitch
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="space-y-4">
                        <!-- Contact Info -->
                        <div>
                            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</label>
                            <div class="mt-2">
                                <div class="flex items-center text-sm text-gray-900">
                                    <i class="fas fa-phone mr-3 text-gray-400"></i>
                                    <a href="tel:{{ $user->phone }}" class="text-indigo-600 hover:text-indigo-900">
                                        {{ $user->phone }}
                                    </a>
                                </div>
                                <div class="flex items-center text-sm text-gray-900 mt-2">
                                    <i class="fas fa-envelope mr-3 text-gray-400"></i>
                                    <a href="mailto:{{ $user->email }}" class="text-indigo-600 hover:text-indigo-900">
                                        {{ $user->email }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Polsek -->
                        <div>
                            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Polsek</label>
                            <div class="mt-2">
                                @if($user->polsek)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 border border-gray-300">
                                        <i class="fas fa-building mr-1"></i>
                                        {{ $user->polsek->nama_polsek }}
                                    </span>
                                @else
                                    <span class="text-sm text-gray-500">Belum assigned ke Polsek</span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Status -->
                        <div>
                            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Status</label>
                            <div class="mt-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 border border-gray-300">
                                    <i class="fas fa-circle text-xs mr-1 text-green-500"></i>
                                    Aktif
                                </span>
                            </div>
                        </div>
                        
                        <!-- Join Date -->
                        <div>
                            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Bergabung</label>
                            <div class="mt-2 text-sm text-gray-900">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar mr-3 text-gray-400"></i>
                                    <div>
                                        <div>{{ $user->created_at->format('d F Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Total Laporan</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $user->laporans->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-calendar-month text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Bulan Ini</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $user->laporans()->whereMonth('created_at', now()->month)->count() }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-clock text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Terakhir</p>
                            <p class="text-sm font-bold text-gray-900">
                                @if($user->laporans->count() > 0)
                                    {{ $user->laporans()->latest()->first()->created_at->diffForHumans() }}
                                @else
                                    Belum ada
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Reports -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-file-alt mr-2 text-gray-600"></i>
                        Laporan Terbaru
                    </h3>
                </div>
                
                <div class="p-6">
                    @if($user->laporans->count() > 0)
                        <div class="space-y-4">
                            @foreach($user->laporans()->latest()->take(5)->get() as $laporan)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <h4 class="text-sm font-medium text-gray-900">
                                                {{ $laporan->kategoriLaporan->jenis_laporan ?? 'Kategori tidak diketahui' }}
                                            </h4>
                                            <span class="text-xs text-gray-500">
                                                {{ $laporan->created_at->format('d M Y') }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">
                                            Pelapor: {{ $laporan->nama_pelapor }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Wilayah: {{ $laporan->wilayah->wilayah ?? 'Tidak diketahui' }}
                                        </p>
                                    </div>
                                    <div class="ml-4">
                                        <a href="{{ route('laporan.show', $laporan) }}" 
                                           class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($user->laporans->count() > 5)
                            <div class="mt-6 text-center">
                                <a href="{{ route('laporan.index', ['search' => $user->name]) }}" 
                                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                    Lihat Semua Laporan ({{ $user->laporans->count() }})
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-8">
                            <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-file-alt text-2xl text-gray-400"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada laporan</h3>
                            <p class="text-gray-500">{{ $user->name }} belum membuat laporan apapun.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- User Activity Log (Optional) -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-history mr-2 text-gray-600"></i>
                        Aktivitas Terakhir
                    </h3>
                </div>
                
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="bg-green-100 p-2 rounded-full flex-shrink-0">
                                <i class="fas fa-user-check text-green-600 text-sm"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Account Created</p>
                                <p class="text-xs text-gray-500">
                                    Akun dibuat pada {{ $user->created_at->format('d F Y \p\u\k\u\l H:i') }}
                                </p>
                                <p class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        
                        @if($user->updated_at != $user->created_at)
                        <div class="flex items-start space-x-3">
                            <div class="bg-blue-100 p-2 rounded-full flex-shrink-0">
                                <i class="fas fa-edit text-blue-600 text-sm"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Profile Updated</p>
                                <p class="text-xs text-gray-500">
                                    Profil terakhir diupdate pada {{ $user->updated_at->format('d F Y \p\u\k\u\l H:i') }}
                                </p>
                                <p class="text-xs text-gray-400">{{ $user->updated_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($user->laporans->count() > 0)
                        <div class="flex items-start space-x-3">
                            <div class="bg-purple-100 p-2 rounded-full flex-shrink-0">
                                <i class="fas fa-file-alt text-purple-600 text-sm"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Latest Report</p>
                                <p class="text-xs text-gray-500">
                                    Laporan terakhir dibuat {{ $user->laporans()->latest()->first()->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add some interactive features if needed
    console.log('User detail page loaded for:', '{{ $user->name }}');
});
</script>
@endpush