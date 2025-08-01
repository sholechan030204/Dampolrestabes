@extends('layouts.app', ['title' => 'Data Polisi', 'subtitle' => 'Kelola data personil kepolisian'])

@section('content')
<!-- Action Bar -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('users.create') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300 inline-flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Personil Baru
        </a>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter Data</h3>
    
    <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Polsek Filter -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Polsek</label>
            <select name="polsek" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Semua Polsek</option>
                @foreach($polseks as $polsek)
                    <option value="{{ $polsek->id }}" {{ request('polsek') == $polsek->id ? 'selected' : '' }}>
                        {{ $polsek->nama_polsek }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <!-- Search -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Nama, email, atau telepon..."
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        
        <!-- Action -->
        <div class="flex items-end">
            <button type="submit" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-2 rounded-lg hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 mr-2">
                <i class="fas fa-search mr-2"></i>Cari
            </button>
            <a href="{{ route('users.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors">
                <i class="fas fa-times mr-2"></i>Reset
            </a>
        </div>
    </form>
</div>

<!-- Users Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Daftar Personil Polisi</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Personil</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Polsek</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $index => $user)
                <tr class="hover:bg-gray-50 transition-all duration-200">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $users->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-12 w-12">
                                @if($user->image)
                                    <img class="h-12 w-12 rounded-full object-cover border-2 border-indigo-200" 
                                         src="{{ asset('storage/' . $user->image) }}" 
                                         alt="{{ $user->name }}">
                                @else
                                    <img class="h-12 w-12 rounded-full border-2 border-indigo-200" 
                                         src="https://ui-avatars.com/api/?name={{ $user->name }}&color=667eea&background=ffffff" 
                                         alt="{{ $user->name }}">
                                @endif
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex flex-col">
                            <a href="tel:{{ $user->phone }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                {{ $user->phone }}
                            </a>
                            <span class="text-xs text-gray-500">Telepon</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        @if($user->polsek)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 border border-gray-300">
                                {{ $user->polsek->nama_polsek }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-50 text-gray-400 border border-gray-200">
                                Belum assigned
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            // Try multiple approaches to get role
                            $userRole = null;
                            
                            // Method 1: Using hasRole() - most reliable
                            if (method_exists($user, 'hasRole')) {
                                if ($user->hasRole('Admin')) {
                                    $userRole = 'Admin';
                                } elseif ($user->hasRole('Petugas')) {
                                    $userRole = 'Petugas';
                                } elseif ($user->hasRole('User')) {
                                    $userRole = 'User';
                                }
                            }
                            
                            // Method 2: Using getRoleNames()
                            if (!$userRole && method_exists($user, 'getRoleNames')) {
                                $roleNames = $user->getRoleNames();
                                $userRole = $roleNames->first();
                            }
                            
                            // Method 3: Direct relationship access
                            if (!$userRole && $user->relationLoaded('roles') && $user->roles->isNotEmpty()) {
                                $userRole = $user->roles->first()->name;
                            }
                            
                            // Method 4: Using accessor if available
                            if (!$userRole && isset($user->role_name)) {
                                $userRole = $user->role_name;
                            }
                            
                            // Fallback
                            $userRole = $userRole ?: 'User';
                        @endphp
                        
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 border border-gray-300">
                            @switch($userRole)
                                @case('Admin')
                                    <i class="fas fa-crown mr-1 text-xs text-gray-600"></i>
                                    Admin
                                    @break
                                    
                                @case('Petugas')
                                    <i class="fas fa-shield-alt mr-1 text-xs text-gray-600"></i>
                                    Petugas
                                    @break
                                    
                                @case('User')
                                    <i class="fas fa-user mr-1 text-xs text-gray-600"></i>
                                    User
                                    @break
                                    
                                @default
                                    <i class="fas fa-question mr-1 text-xs text-gray-600"></i>
                                    {{ $userRole }}
                            @endswitch
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 border border-gray-300">
                            <i class="fas fa-circle text-xs mr-1 text-green-500"></i>
                            Aktif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('users.show', $user) }}" 
                               class="text-indigo-600 hover:text-indigo-900 p-2 hover:bg-indigo-50 rounded-lg transition-colors" 
                               title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('users.edit', $user) }}" 
                               class="text-amber-600 hover:text-amber-900 p-2 hover:bg-amber-50 rounded-lg transition-colors" 
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('users.assign-role', $user) }}" 
                               class="text-purple-600 hover:text-purple-900 p-2 hover:bg-purple-50 rounded-lg transition-colors" 
                               title="Assign Role">
                                <i class="fas fa-user-tag"></i>
                            </a>
                            <form method="POST" action="{{ route('users.destroy', $user) }}" 
                                  class="inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:text-red-900 p-2 hover:bg-red-50 rounded-lg transition-colors" 
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <div class="bg-gradient-to-br from-indigo-100 to-purple-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-users text-2xl text-indigo-500"></i>
                            </div>
                            <p class="text-gray-500 text-lg font-medium">Tidak ada data personil</p>
                            <p class="text-gray-400 text-sm mt-1 mb-4">Data akan muncul di sini setelah personil ditambahkan</p>
                            <a href="{{ route('users.create') }}" 
                                class="btn-primary text-white px-6 py-2 rounded-lg font-medium hover:shadow-lg transition-all duration-300 inline-flex items-center">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Personil Pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($users->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $users->withQueryString()->links() }}
    </div>
    @endif
</div>

<!-- Success/Error Messages -->
@if(session('success'))
<div class="fixed top-4 right-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in border border-indigo-400" id="success-message">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
</div>
@endif

@if(session('error'))
<div class="fixed top-4 right-4 bg-gradient-to-r from-red-500 to-pink-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in border border-red-400" id="error-message">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
// Auto hide success/error messages dengan animasi smooth
document.addEventListener('DOMContentLoaded', function() {
    const successMessage = document.getElementById('success-message');
    const errorMessage = document.getElementById('error-message');
    
    function hideMessage(element) {
        if (element) {
            // Add entrance animation
            element.style.opacity = '0';
            element.style.transform = 'translateX(100px)';
            
            setTimeout(() => {
                element.style.transition = 'all 0.3s ease-out';
                element.style.opacity = '1';
                element.style.transform = 'translateX(0)';
            }, 100);
            
            // Auto hide after 3 seconds
            setTimeout(() => {
                element.style.transition = 'all 0.3s ease-in';
                element.style.opacity = '0';
                element.style.transform = 'translateX(100px)';
                setTimeout(() => element.remove(), 300);
            }, 3000);
        }
    }

    hideMessage(successMessage);
    hideMessage(errorMessage);
    
    // Enhanced table row hover effects
    document.querySelectorAll('tbody tr').forEach(row => {
        if (!row.querySelector('td[colspan]')) { // Skip empty state row
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.01)';
                this.style.boxShadow = '0 4px 12px rgba(102, 126, 234, 0.15)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });
        }
    });

    // Enhanced button hover effects
    document.querySelectorAll('.btn-primary').forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-1px) scale(1.02)';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
});
</script>

<style>
/* Enhanced animations and effects */
button, a, tr {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Enhanced gradient backgrounds */
.bg-gradient-to-r {
    background-image: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Custom scrollbar for table */
.overflow-x-auto::-webkit-scrollbar {
    height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

/* Table header styling */
thead tr {
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}

/* Enhanced focus states */
input:focus, select:focus, button:focus {
    outline: none;
    ring: 2px;
    ring-color: rgba(102, 126, 234, 0.5);
    border-color: #667eea;
}

/* Avatar border animation */
.rounded-full {
    transition: all 0.3s ease;
}

tbody tr:hover .rounded-full {
    border-color: #667eea;
    box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.2);
}
</style>
@endpush