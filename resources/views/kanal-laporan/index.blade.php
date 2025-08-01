@extends('layouts.app', ['title' => 'Kanal Laporan', 'subtitle' => 'Kelola saluran penerimaan laporan'])

@section('content')
<!-- Action Bar -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('kanal-laporan.create') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300 inline-flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Kanal Baru
        </a>
    </div>
    
    <div class="flex items-center space-x-4">
        <div class="bg-white rounded-lg px-4 py-2 shadow-sm border border-gray-200">
            <span class="text-sm text-gray-600">Total Kanal: </span>
            <span class="font-semibold text-gray-900">{{ $kanals->count() }}</span>
        </div>
    </div>
</div>

<!-- Kanal Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @foreach($kanals as $index => $kanal)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden card-hover animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s;">
        <!-- Header -->
        <div class="bg-gradient-to-r 
            @if($kanal->kanal_laporan == 'WA') from-green-500 to-green-600
            @elseif($kanal->kanal_laporan == '110') from-blue-500 to-blue-600
            @elseif($kanal->kanal_laporan == '112') from-red-500 to-red-600
            @elseif($kanal->kanal_laporan == 'EMAIL') from-yellow-500 to-orange-600
            @elseif($kanal->kanal_laporan == 'WEBSITE') from-indigo-500 to-purple-600
            @else from-gray-500 to-gray-600
            @endif p-6 text-white relative">
            
            <div class="absolute top-4 right-4">
                <div class="relative">
                    <button class="text-white opacity-80 hover:opacity-100" onclick="toggleDropdown({{ $kanal->id }})">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div id="dropdown-{{ $kanal->id }}" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10">
                        <a href="{{ route('kanal-laporan.edit', $kanal) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-t-lg">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                        <form method="POST" action="{{ route('kanal-laporan.destroy', $kanal) }}" onsubmit="return confirm('Yakin ingin menghapus kanal ini?')">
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
                            'WA' => 'fab fa-whatsapp',
                            '110' => 'fas fa-phone',
                            '112' => 'fas fa-ambulance',
                            'EMAIL' => 'fas fa-envelope',
                            'WEBSITE' => 'fas fa-globe',
                            'DATANG LANGSUNG' => 'fas fa-walking'
                        ];
                        $icon = $icons[$kanal->kanal_laporan] ?? 'fas fa-comments';
                    @endphp
                    <i class="{{ $icon }} text-2xl"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-lg leading-tight">{{ $kanal->kanal_laporan }}</h3>
                    <p class="text-white text-opacity-80 text-sm">ID: {{ $kanal->id }}</p>
                </div>
            </div>
        </div>
        
        <!-- Body -->
        <div class="p-6">
            <!-- Stats -->
            <div class="grid grid-cols-1 gap-4 mb-4">
                <div class="text-center">
                    <div class="text-3xl font-bold text-gray-900">{{ $kanal->laporans_count ?? 0 }}</div>
                    <div class="text-sm text-gray-500">Total Laporan</div>
                </div>
            </div>
            
            <!-- Usage Stats -->
            <div class="mb-4">
                <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
                    <span>Tingkat Penggunaan</span>
                    @php
                        $totalLaporans = $kanals->sum('laporans_count') ?: 1;
                        $usage = $kanal->laporans_count ? round(($kanal->laporans_count / $totalLaporans) * 100) : 0;
                    @endphp
                    <span>{{ $usage }}%</span>
                </div>
                <div class="bg-gray-100 rounded-full h-2">
                    <div class="h-2 rounded-full transition-all duration-300
                        @if($kanal->kanal_laporan == 'WA') bg-green-500
                        @elseif($kanal->kanal_laporan == '110') bg-blue-500
                        @elseif($kanal->kanal_laporan == '112') bg-red-500
                        @elseif($kanal->kanal_laporan == 'EMAIL') bg-yellow-500
                        @elseif($kanal->kanal_laporan == 'WEBSITE') bg-indigo-500
                        @else bg-gray-500
                        @endif" style="width: {{ $usage }}%"></div>
                </div>
            </div>
            
            <!-- Channel Info -->
            <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                <div class="text-xs text-gray-600 mb-1">Deskripsi Kanal</div>
                <div class="text-sm text-gray-800">
                    @switch($kanal->kanal_laporan)
                        @case('WA')
                            Laporan melalui WhatsApp
                            @break
                        @case('110')
                            Hotline Polisi 110
                            @break
                        @case('112')
                            Emergency Call 112
                            @break
                        @case('EMAIL')
                            Laporan via Email
                            @break
                        @case('WEBSITE')
                            Form Laporan Website
                            @break
                        @case('DATANG LANGSUNG')
                            Datang ke Kantor Polisi
                            @break
                        @default
                            Kanal Laporan Lainnya
                    @endswitch
                </div>
            </div>
            
            <!-- Status -->
            <div class="pt-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                        @if($kanal->kanal_laporan == 'WA') bg-green-100 text-green-800
                        @elseif($kanal->kanal_laporan == '110') bg-blue-100 text-blue-800
                        @elseif($kanal->kanal_laporan == '112') bg-red-100 text-red-800
                        @elseif($kanal->kanal_laporan == 'EMAIL') bg-yellow-100 text-yellow-800
                        @elseif($kanal->kanal_laporan == 'WEBSITE') bg-indigo-100 text-indigo-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        <i class="fas fa-circle text-xs mr-1"></i>
                        Aktif
                    </span>
                    <div class="text-xs text-gray-400">
                        {{ $kanal->created_at->format('d M Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    
    <!-- Add New Card -->
    <a href="{{ route('kanal-laporan.create') }}" class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl flex flex-col items-center justify-center p-8 text-gray-500 hover:text-gray-700 hover:border-gray-400 transition-all duration-300 card-hover min-h-[320px]">
        <div class="bg-gray-200 p-4 rounded-full mb-4">
            <i class="fas fa-plus text-2xl"></i>
        </div>
        <h3 class="font-medium text-lg mb-2">Tambah Kanal Baru</h3>
        <p class="text-sm text-center">Klik untuk menambah kanal laporan baru</p>
    </a>
</div>

<!-- Empty State -->
@if($kanals->isEmpty())
<div class="text-center py-16">
    <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fas fa-comments text-3xl text-gray-400"></i>
    </div>
    <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada Kanal Laporan</h3>
    <p class="text-gray-500 mb-6">Mulai dengan menambahkan kanal laporan pertama Anda</p>
    <a href="{{ route('kanal-laporan.create') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300 inline-flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Tambah Kanal Pertama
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