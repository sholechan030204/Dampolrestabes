@extends('layouts.app', ['title' => 'Assign Role', 'subtitle' => 'Kelola role personil kepolisian'])

@section('content')
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('users.index') }}"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600">
                    <i class="fas fa-users mr-2"></i>
                    Data Polisi
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    <span class="text-sm font-medium text-gray-500">Assign Role: {{ $user->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="max-w-4xl mx-auto">
        <!-- User Info Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
                <div class="flex items-center">
                    <div class="w-16 h-16 flex-shrink-0">
                        @if ($user->image)
                            <img class="w-16 h-16 rounded-full object-cover border-2 border-white"
                                src="{{ asset('storage/' . $user->image) }}" alt="{{ $user->name }}">
                        @else
                            <img class="w-16 h-16 rounded-full border-2 border-white"
                                src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&color=667eea&background=ffffff&size=64"
                                alt="{{ $user->name }}">
                        @endif
                    </div>
                    <div class="ml-4 text-white">
                        <h3 class="text-xl font-semibold">{{ $user->name }}</h3>
                        <p class="text-indigo-100 text-sm">{{ $user->email }}</p>
                        <p class="text-indigo-200 text-xs">
                            Role saat ini:
                            @php
                                $currentRole = $user->getRoleNames()->first() ?? 'Tidak ada role';
                            @endphp
                            <span class="font-medium">{{ $currentRole }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Assignment Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-user-tag mr-2 text-gray-600"></i>
                    Assign Role untuk {{ $user->name }}
                </h3>
                <p class="text-sm text-gray-600 mt-1">Pilih role yang sesuai untuk personil ini</p>
            </div>

            <form method="POST" action="{{ route('users.store-role', $user) }}" class="p-6">
                @csrf

                <!-- Role Selection -->
                <div class="space-y-4">
                    @foreach ($roles as $role)
                        @php
                            $isCurrentRole = $user->hasRole($role->name);
                        @endphp
                        <div class="relative">
                            <label
                                class="flex items-start p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 hover:border-indigo-300 hover:bg-indigo-50 {{ $isCurrentRole ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200' }}">
                                <input type="radio" name="role" value="{{ $role->name }}"
                                    {{ $isCurrentRole ? 'checked' : '' }}
                                    class="mt-1 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">

                                <div class="ml-4 flex-1">
                                    <div class="flex items-center">
                                        @switch($role->name)
                                            @case('Admin')
                                                <div class="bg-red-100 p-2 rounded-lg mr-3">
                                                    <i class="fas fa-crown text-red-600"></i>
                                                </div>
                                            @break

                                            @case('Petugas')
                                                <div class="bg-green-100 p-2 rounded-lg mr-3">
                                                    <i class="fas fa-shield-alt text-green-600"></i>
                                                </div>
                                            @break

                                            @case('User')
                                                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                                    <i class="fas fa-user text-blue-600"></i>
                                                </div>
                                            @break

                                            @default
                                                <div class="bg-gray-100 p-2 rounded-lg mr-3">
                                                    <i class="fas fa-question text-gray-600"></i>
                                                </div>
                                        @endswitch

                                        <div>
                                            <h4 class="text-lg font-semibold text-gray-900 flex items-center">
                                                {{ $role->name }}
                                                @if ($isCurrentRole)
                                                    <span
                                                        class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                        Role Saat Ini
                                                    </span>
                                                @endif
                                            </h4>

                                            <p class="text-sm text-gray-600 mt-1">
                                                @switch($role->name)
                                                    @case('Admin')
                                                        Akses penuh ke semua fitur sistem, dapat mengelola user, laporan, dan
                                                        konfigurasi sistem.
                                                    @break

                                                    @case('Petugas')
                                                        Dapat membuat dan mengelola laporan, melihat data laporan, dan mengelola
                                                        kategori laporan.
                                                    @break

                                                    @case('User')
                                                        Akses terbatas, hanya dapat melihat laporan dan membuat laporan basic.
                                                    @break

                                                    @default
                                                        Role khusus dengan permission yang disesuaikan.
                                                @endswitch
                                            </p>

                                            <!-- Permissions Preview -->
                                            <div class="mt-3">
                                                <p class="text-xs font-medium text-gray-500 mb-2">Hak Akses:</p>
                                                <div class="flex flex-wrap gap-2">
                                                    @switch($role->name)
                                                        @case('Admin')
                                                            <span
                                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                                                <i class="fas fa-check mr-1"></i>Kelola User
                                                            </span>
                                                            <span
                                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                                                <i class="fas fa-check mr-1"></i>Kelola Laporan
                                                            </span>
                                                            <span
                                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                                                <i class="fas fa-check mr-1"></i>Konfigurasi Sistem
                                                            </span>
                                                            <span
                                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                                                <i class="fas fa-check mr-1"></i>Semua Akses
                                                            </span>
                                                        @break

                                                        @case('Petugas')
                                                            <span
                                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                                                <i class="fas fa-check mr-1"></i>Buat Laporan
                                                            </span>
                                                            <span
                                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                                                <i class="fas fa-check mr-1"></i>Edit Laporan
                                                            </span>
                                                            <span
                                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                                                <i class="fas fa-check mr-1"></i>Lihat Data
                                                            </span>
                                                        @break

                                                        @case('User')
                                                            <span
                                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                                                <i class="fas fa-check mr-1"></i>Lihat Laporan
                                                            </span>
                                                            <span
                                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                                                <i class="fas fa-check mr-1"></i>Buat Laporan Basic
                                                            </span>
                                                        @break
                                                    @endswitch
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>

                @error('role')
                    <p class="mt-4 text-sm text-red-600 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                    </p>
                @enderror

                <!-- Warning Note -->
                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">Perhatian!</h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    <li>Mengubah role akan langsung mempengaruhi akses user</li>
                                    <li>User yang sedang login mungkin perlu login ulang</li>
                                    <li>Pastikan role yang dipilih sesuai dengan tanggung jawab personil</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row justify-end gap-4 pt-6 border-t border-gray-200 mt-6">
                    <a href="{{ route('users.show', $user) }}"
                        class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 rounded-lg shadow-sm bg-white text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-white bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-300">
                        <i class="fas fa-save mr-2"></i>
                        Assign Role
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const selectedRole = document.querySelector('input[name="role"]:checked');

                if (!selectedRole) {
                    e.preventDefault();
                    alert('Pilih role terlebih dahulu!');
                    return false;
                }

                // Show loading state
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
                submitBtn.disabled = true;

                // Reset after 10 seconds (fallback)
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 10000);
            });

            // Radio button interactive effects
            const radioInputs = document.querySelectorAll('input[name="role"]');
            radioInputs.forEach(input => {
                input.addEventListener('change', function() {
                    // Remove active state from all labels
                    document.querySelectorAll('label').forEach(label => {
                        label.classList.remove('border-indigo-500', 'bg-indigo-50');
                        label.classList.add('border-gray-200');
                    });

                    // Add active state to selected label
                    if (this.checked) {
                        const label = this.closest('label');
                        label.classList.remove('border-gray-200');
                        label.classList.add('border-indigo-500', 'bg-indigo-50');
                    }
                });
            });
        });
    </script>

    <style>
        /* Enhanced radio button styling */
        input[type="radio"]:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        /* Smooth transitions for all interactive elements */
        label {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hover effects */
        label:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Focus states */
        input[type="radio"]:focus {
            outline: none;
            ring: 2px;
            ring-color: rgba(79, 70, 229, 0.5);
        }
    </style>
@endpush
