@extends('layouts.app', ['title' => 'Wilayah Hukum', 'subtitle' => 'Kelola data wilayah hukum kepolisian'])

@section('content')
<!-- Action Bar -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('wilayah.create') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300 inline-flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Wilayah Hukum
        </a>
    </div>
    
    <div class="flex items-center space-x-4">
        <div class="bg-white rounded-lg px-4 py-2 shadow-sm border border-gray-200">
            <span class="text-sm text-gray-600">Total Wilayah: </span>
            <span class="font-semibold text-gray-900">{{ $wilayahs->count() }}</span>
        </div>
    </div>
</div>

<!-- Wilayah Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($wilayahs as $index => $wilayah)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden card-hover animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s;">
        <!-- Header dengan gradient yang sama seperti sidebar -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-white relative">
            <div class="absolute top-4 right-4">
                <div class="relative">
                    <button class="text-white opacity-80 hover:opacity-100 p-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-200" onclick="toggleDropdown({{ $wilayah->id }})">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div id="dropdown-{{ $wilayah->id }}" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10 border border-gray-200">
                        <a href="{{ route('wilayah.edit', $wilayah) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 rounded-t-lg transition-colors duration-200">
                            <i class="fas fa-edit mr-2 text-indigo-500"></i>Edit
                        </a>
                        <form method="POST" action="{{ route('wilayah.destroy', $wilayah) }}" onsubmit="return confirm('Yakin ingin menghapus wilayah ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-b-lg transition-colors duration-200">
                                <i class="fas fa-trash mr-2"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center space-x-3">
                <div class="bg-white bg-opacity-20 p-3 rounded-xl backdrop-filter backdrop-blur-sm">
                    <i class="fas fa-map-marker-alt text-2xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-lg leading-tight">{{ $wilayah->wilayah }}</h3>
                    <p class="text-white text-opacity-80 text-sm">ID: {{ $wilayah->id }}</p>
                </div>
            </div>
        </div>
        
        <!-- Body -->
        <div class="p-6">
            <!-- Stats dengan accent warna yang konsisten -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="text-center bg-gradient-to-br from-indigo-50 to-purple-50 rounded-xl p-4 border border-indigo-100">
                    <div class="text-2xl font-bold text-indigo-600">{{ $wilayah->laporans_count ?? 0 }}</div>
                    <div class="text-xs text-indigo-500 font-medium">Total Laporan</div>
                </div>
                <div class="text-center bg-gradient-to-br from-purple-50 to-indigo-50 rounded-xl p-4 border border-purple-100">
                    <div class="text-2xl font-bold text-purple-600">{{ $wilayah->laporans()->whereMonth('created_at', now()->month)->count() }}</div>
                    <div class="text-xs text-purple-500 font-medium">Laporan Bulan Ini</div>
                </div>
            </div>
            
            <!-- Status dengan warna konsisten -->
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700 border border-indigo-200">
                        <i class="fas fa-circle text-xs mr-1 text-green-500"></i>
                        Aktif
                    </span>
                    <div class="text-xs text-gray-400">
                        Dibuat {{ $wilayah->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    
    <!-- Add New Card dengan tema konsisten -->
    <a href="{{ route('wilayah.create') }}" class="bg-gradient-to-br from-indigo-50 to-purple-50 border-2 border-dashed border-indigo-300 rounded-2xl flex flex-col items-center justify-center p-8 text-indigo-600 hover:text-indigo-700 hover:border-indigo-400 hover:from-indigo-100 hover:to-purple-100 transition-all duration-300 card-hover min-h-[280px]">
        <div class="bg-gradient-to-br from-indigo-100 to-purple-100 p-4 rounded-full mb-4 border border-indigo-200">
            <i class="fas fa-plus text-2xl text-indigo-600"></i>
        </div>
        <h3 class="font-medium text-lg mb-2">Tambah Wilayah Baru</h3>
        <p class="text-sm text-center text-indigo-500">Klik untuk menambah wilayah hukum baru</p>
    </a>
</div>

<!-- Empty State dengan tema konsisten -->
@if($wilayahs->isEmpty())
<div class="text-center py-16">
    <div class="bg-gradient-to-br from-indigo-100 to-purple-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6 border border-indigo-200">
        <i class="fas fa-map-marker-alt text-3xl text-indigo-500"></i>
    </div>
    <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada data Wilayah Hukum</h3>
    <p class="text-gray-500 mb-6">Mulai dengan menambahkan wilayah hukum pertama Anda</p>
    <a href="{{ route('wilayah.create') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300 inline-flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Tambah Wilayah Pertama
    </a>
</div>
@endif

<!-- Success/Error Messages dengan tema konsisten -->
@if(session('success'))
<div class="fixed top-4 right-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in border border-indigo-400" id="success-message">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
</div>
@endif

<!-- Loading State (optional) -->
<div id="loading-overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl p-6 flex items-center space-x-3 shadow-2xl">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-500"></div>
        <span class="text-gray-700 font-medium">Memuat data...</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Toggle dropdown dengan animasi yang smooth
function toggleDropdown(id) {
    const dropdown = document.getElementById(`dropdown-${id}`);
    
    // Hide all other dropdowns dengan animasi
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
        if (el.id !== `dropdown-${id}`) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                el.classList.add('hidden');
                el.style.opacity = '';
                el.style.transform = '';
            }, 150);
        }
    });
    
    // Toggle current dropdown dengan animasi
    if (dropdown.classList.contains('hidden')) {
        dropdown.classList.remove('hidden');
        dropdown.style.opacity = '0';
        dropdown.style.transform = 'translateY(-10px)';
        
        // Trigger animation
        setTimeout(() => {
            dropdown.style.transition = 'all 0.2s ease-out';
            dropdown.style.opacity = '1';
            dropdown.style.transform = 'translateY(0)';
        }, 10);
    } else {
        dropdown.style.transition = 'all 0.15s ease-in';
        dropdown.style.opacity = '0';
        dropdown.style.transform = 'translateY(-10px)';
        
        setTimeout(() => {
            dropdown.classList.add('hidden');
            dropdown.style.opacity = '';
            dropdown.style.transform = '';
            dropdown.style.transition = '';
        }, 150);
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('[onclick^="toggleDropdown"]') && !event.target.closest('[id^="dropdown-"]')) {
        document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
            if (!el.classList.contains('hidden')) {
                el.style.transition = 'all 0.15s ease-in';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-10px)';
                
                setTimeout(() => {
                    el.classList.add('hidden');
                    el.style.opacity = '';
                    el.style.transform = '';
                    el.style.transition = '';
                }, 150);
            }
        });
    }
});

// Auto hide success messages dengan animasi fade
document.addEventListener('DOMContentLoaded', function() {
    const successMessage = document.getElementById('success-message');
    if (successMessage) {
        // Add entrance animation
        successMessage.style.opacity = '0';
        successMessage.style.transform = 'translateX(100px)';
        
        setTimeout(() => {
            successMessage.style.transition = 'all 0.3s ease-out';
            successMessage.style.opacity = '1';
            successMessage.style.transform = 'translateX(0)';
        }, 100);
        
        // Auto hide after 3 seconds
        setTimeout(() => {
            successMessage.style.transition = 'all 0.3s ease-in';
            successMessage.style.opacity = '0';
            successMessage.style.transform = 'translateX(100px)';
            setTimeout(() => successMessage.remove(), 300);
        }, 3000);
    }
    
    // Add hover effects to cards
    document.querySelectorAll('.card-hover').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
});

// Loading state function (optional)
function showLoading() {
    document.getElementById('loading-overlay').classList.remove('hidden');
}

function hideLoading() {
    document.getElementById('loading-overlay').classList.add('hidden');
}

// Enhanced button click effects
document.querySelectorAll('.btn-primary').forEach(btn => {
    btn.addEventListener('click', function(e) {
        // Create ripple effect
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        this.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });
});
</script>

<style>
/* Additional styles for enhanced UI */
.ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    pointer-events: none;
    transform: scale(0);
    animation: ripple-animation 0.6s linear;
}

@keyframes ripple-animation {
    to {
        transform: scale(2);
        opacity: 0;
    }
}

/* Enhanced card hover effects */
.card-hover {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.card-hover:hover {
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.15);
}

/* Smooth dropdown animations */
[id^="dropdown-"] {
    transform-origin: top right;
}

/* Enhanced gradient backgrounds */
.bg-gradient-to-r {
    background-image: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Loading spinner styling */
@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.animate-spin {
    animation: spin 1s linear infinite;
}
</style>
@endpush