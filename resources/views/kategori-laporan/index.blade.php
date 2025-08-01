@extends('layouts.app', ['title' => 'Kategori Laporan', 'subtitle' => 'Kelola jenis-jenis kategori laporan'])

@section('content')
<!-- Action Bar -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('kategori-laporan.create') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300 inline-flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Kategori Baru
        </a>
    </div>
    
    <div class="flex items-center space-x-4">
        <div class="bg-white rounded-lg px-4 py-2 shadow-sm border border-gray-200">
            <span class="text-sm text-gray-600">Total Kategori: </span>
            <span class="font-semibold text-gray-900">{{ $kategoris->count() }}</span>
        </div>
    </div>
</div>

<!-- Kategori Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @foreach($kategoris as $index => $kategori)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden card-hover animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s;">
        <!-- Header -->
        <div class="bg-gradient-to-r from-purple-500 to-indigo-600 p-6 text-white relative">
            <div class="absolute top-4 right-4">
                <div class="relative">
                    <button class="text-white opacity-80 hover:opacity-100" onclick="toggleDropdown({{ $kategori->id }})">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div id="dropdown-{{ $kategori->id }}" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10">
                        <a href="{{ route('kategori-laporan.edit', $kategori) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-t-lg">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                        <form method="POST" action="{{ route('kategori-laporan.destroy', $kategori) }}" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-b-lg">
                                <i class="fas fa-trash mr-2"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center space-x-3">
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    @php
                        $icons = [
                            'PENCURIAN' => 'fas fa-mask',
                            'PENIPUAN' => 'fas fa-user-secret',
                            'PEMBUNUHAN' => 'fas fa-skull-crossbones',
                            'NARKOBA' => 'fas fa-pills',
                            'KEKERASAN DALAM RUMAH TANGGA' => 'fas fa-home',
                            'PENGANIAYAAN' => 'fas fa-fist-raised',
                            'KECELAKAAN LALU LINTAS' => 'fas fa-car-crash'
                        ];
                        $icon = $icons[$kategori->jenis_laporan] ?? 'fas fa-exclamation-triangle';
                    @endphp
                    <i class="{{ $icon }} text-2xl"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-lg leading-tight truncate">{{ $kategori->jenis_laporan }}</h3>
                    <p class="text-white text-opacity-80 text-sm">ID: {{ $kategori->id }}</p>
                </div>
            </div>
        </div>
        
        <!-- Body -->
        <div class="p-6">
            <!-- Stats -->
            <div class="grid grid-cols-1 gap-4 mb-4">
                <div class="text-center">
                    <div class="text-3xl font-bold text-gray-900">{{ $kategori->laporans_count ?? 0 }}</div>
                    <div class="text-sm text-gray-500">Total Laporan</div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="mb-4">
                <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
                    <span>Aktivitas Terakhir</span>
                    @if($kategori->laporans()->latest()->first())
                        <span>{{ $kategori->laporans()->latest()->first()->created_at->diffForHumans() }}</span>
                    @else
                        <span>Tidak ada</span>
                    @endif
                </div>
                <div class="bg-gray-100 rounded-full h-2">
                    @php
                        $maxLaporans = $kategoris->max('laporans_count') ?: 1;
                        $percentage = ($kategori->laporans_count / $maxLaporans) * 100;
                    @endphp
                    <div class="bg-purple-500 h-2 rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                </div>
            </div>
            
            <!-- Status -->
            <div class="pt-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                        <i class="fas fa-circle text-xs mr-1"></i>
                        Aktif
                    </span>
                    <div class="text-xs text-gray-400">
                        {{ $kategori->created_at->format('d M Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    
    <!-- Add New Card -->
    <a href="{{ route('kategori-laporan.create') }}" class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl flex flex-col items-center justify-center p-8 text-gray-500 hover:text-gray-700 hover:border-gray-400 transition-all duration-300 card-hover min-h-[300px]">
        <div class="bg-gray-200 p-4 rounded-full mb-4">
            <i class="fas fa-plus text-2xl"></i>
        </div>
        <h3 class="font-medium text-lg mb-2">Tambah Kategori Baru</h3>
        <p class="text-sm text-center">Klik untuk menambah kategori laporan baru</p>
    </a>
</div>

<!-- Empty State -->
@if($kategoris->isEmpty())
<div class="text-center py-16">
    <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fas fa-tags text-3xl text-gray-400"></i>
    </div>
    <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada Kategori Laporan</h3>
    <p class="text-gray-500 mb-6">Mulai dengan menambahkan kategori laporan pertama Anda</p>
    <a href="{{ route('kategori-laporan.create') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300 inline-flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Tambah Kategori Pertama
    </a>
</div>
@endif

<!-- Success/Error Messages -->
@if(session('success'))
<div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in" id="success-message">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
// Toggle dropdown
function toggleDropdown(id) {
    const dropdown = document.getElementById(`dropdown-${id}`);
    
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
        if (el.id !== `dropdown-${id}`) {
            el.classList.add('hidden');
        }
    });
    
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('[onclick^="toggleDropdown"]') && !event.target.closest('[id^="dropdown-"]')) {
        document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
            el.classList.add('hidden');
        });
    }
});

// Auto hide success messages
document.addEventListener('DOMContentLoaded', function() {
    const successMessage = document.getElementById('success-message');
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.opacity = '0';
            setTimeout(() => successMessage.remove(), 300);
        }, 3000);
    }
});
</script>
@endpush