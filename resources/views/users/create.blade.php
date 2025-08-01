@extends('layouts.app', ['title' => 'Tambah Personil', 'subtitle' => 'Tambah personil kepolisian baru'])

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
                    <span class="text-sm font-medium text-gray-500">Tambah Personil</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Form Container -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
            <h3 class="text-lg font-semibold text-white flex items-center">
                <i class="fas fa-user-plus mr-3"></i>
                Form Tambah Personil Baru
            </h3>
            <p class="text-indigo-100 text-sm mt-1">Lengkapi data personil kepolisian dengan benar</p>
        </div>

        <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data" class="p-6">
            @csrf
            
            <!-- Personal Information Section -->
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <div class="bg-gradient-to-r from-indigo-100 to-purple-100 p-2 rounded-lg mr-3">
                        <i class="fas fa-user text-indigo-600"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-900">Informasi Personal</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2 text-indigo-500"></i>Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors
                            @error('name') border-red-300 ring-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2 text-indigo-500"></i>Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors
                            @error('email') border-red-300 ring-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone mr-2 text-indigo-500"></i>Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required
                            placeholder="08xxxxxxxxxx"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors
                            @error('phone') border-red-300 ring-red-500 @enderror">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Profile Image -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-camera mr-2 text-indigo-500"></i>Foto Profil
                        </label>
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <img id="image-preview" class="h-16 w-16 rounded-full object-cover border-2 border-gray-300" 
                                     src="https://ui-avatars.com/api/?name=Preview&color=667eea&background=ffffff" 
                                     alt="Preview">
                            </div>
                            <div class="flex-1">
                                <input type="file" name="image" id="image" accept="image/*"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors
                                    @error('image') border-red-300 ring-red-500 @enderror">
                                <p class="text-xs text-gray-500 mt-1">JPG, PNG, GIF max 2MB</p>
                            </div>
                        </div>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Work Information Section -->
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <div class="bg-gradient-to-r from-indigo-100 to-purple-100 p-2 rounded-lg mr-3">
                        <i class="fas fa-building text-indigo-600"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-900">Informasi Pekerjaan</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Polsek -->
                    <div>
                        <label for="polsek_id" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-building mr-2 text-indigo-500"></i>Polsek
                        </label>
                        <select name="polsek_id" id="polsek_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors
                            @error('polsek_id') border-red-300 ring-red-500 @enderror">
                            <option value="">Pilih Polsek</option>
                            @foreach($polseks as $polsek)
                                <option value="{{ $polsek->id }}" {{ old('polsek_id') == $polsek->id ? 'selected' : '' }}>
                                    {{ $polsek->nama_polsek }}
                                </option>
                            @endforeach
                        </select>
                        @error('polsek_id')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user-tag mr-2 text-indigo-500"></i>Role <span class="text-red-500">*</span>
                        </label>
                        <select name="role" id="role" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors
                            @error('role') border-red-300 ring-red-500 @enderror">
                            <option value="">Pilih Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Security Information Section -->
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <div class="bg-gradient-to-r from-indigo-100 to-purple-100 p-2 rounded-lg mr-3">
                        <i class="fas fa-lock text-indigo-600"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-900">Keamanan Akun</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-indigo-500"></i>Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors
                                @error('password') border-red-300 ring-red-500 @enderror">
                            <button type="button" onclick="togglePassword('password')" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye" id="password-icon"></i>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-indigo-500"></i>Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                            <button type="button" onclick="togglePassword('password_confirmation')" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye" id="password_confirmation-icon"></i>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Harus sama dengan password</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-end gap-4 pt-6 border-t border-gray-200">
                <a href="{{ route('users.index') }}" 
                   class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 rounded-lg shadow-sm bg-white text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                
                <button type="submit" 
                        class="inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-white bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Personil
                </button>
            </div>
        </form>
    </div>

    <!-- Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
            <div class="flex items-center mb-3">
                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                    <i class="fas fa-info-circle text-blue-600"></i>
                </div>
                <h5 class="font-semibold text-blue-900">Informasi</h5>
            </div>
            <p class="text-blue-700 text-sm">
                Pastikan semua data yang dimasukkan sudah benar sebelum menyimpan. 
                Data personil akan digunakan untuk login dan pembuatan laporan.
            </p>
        </div>

        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border border-green-200">
            <div class="flex items-center mb-3">
                <div class="bg-green-100 p-2 rounded-lg mr-3">
                    <i class="fas fa-shield-alt text-green-600"></i>
                </div>
                <h5 class="font-semibold text-green-900">Keamanan</h5>
            </div>
            <p class="text-green-700 text-sm">
                Password akan dienkripsi dengan aman. Pastikan memberikan password yang kuat 
                dan mudah diingat oleh personil yang bersangkutan.
            </p>
        </div>

        <div class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-xl p-6 border border-amber-200">
            <div class="flex items-center mb-3">
                <div class="bg-amber-100 p-2 rounded-lg mr-3">
                    <i class="fas fa-user-tag text-amber-600"></i>
                </div>
                <h5 class="font-semibold text-amber-900">Role</h5>
            </div>
            <p class="text-amber-700 text-sm">
                Role menentukan hak akses personil dalam sistem. Admin memiliki akses penuh, 
                Petugas dapat mengelola laporan, User hanya dapat melihat.
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview functionality
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.classList.add('border-indigo-300');
            }
            reader.readAsDataURL(file);
        }
    });
    
    // Update preview with name
    const nameInput = document.getElementById('name');
    nameInput.addEventListener('input', function(e) {
        if (!imageInput.files.length) {
            const name = encodeURIComponent(e.target.value || 'Preview');
            imagePreview.src = `https://ui-avatars.com/api/?name=${name}&color=667eea&background=ffffff`;
        }
    });
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Password dan konfirmasi password tidak sama!');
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
    
    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        
        // Ensure it starts with 08 or 62
        if (value.length > 0 && !value.startsWith('08') && !value.startsWith('62')) {
            if (value.startsWith('8')) {
                value = '0' + value;
            }
        }
        
        e.target.value = value;
    });
    
    // Enhanced form animations
    const inputs = document.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('transform', 'scale-105');
            this.style.boxShadow = '0 0 0 2px rgba(102, 126, 234, 0.2)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('transform', 'scale-105');
            this.style.boxShadow = '';
        });
    });
});

// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

// Real-time password strength checker
document.getElementById('password').addEventListener('input', function(e) {
    const password = e.target.value;
    const strengthIndicator = document.createElement('div');
    
    // Remove existing indicator
    const existing = document.querySelector('.password-strength');
    if (existing) existing.remove();
    
    if (password.length > 0) {
        let strength = 0;
        let strengthText = '';
        let strengthColor = '';
        
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        switch (strength) {
            case 0:
            case 1:
                strengthText = 'Lemah';
                strengthColor = 'text-red-600 bg-red-100';
                break;
            case 2:
                strengthText = 'Sedang';
                strengthColor = 'text-yellow-600 bg-yellow-100';
                break;
            case 3:
                strengthText = 'Kuat';
                strengthColor = 'text-blue-600 bg-blue-100';
                break;
            case 4:
                strengthText = 'Sangat Kuat';
                strengthColor = 'text-green-600 bg-green-100';
                break;
        }
        
        strengthIndicator.className = `password-strength mt-1 px-2 py-1 rounded text-xs font-medium ${strengthColor}`;
        strengthIndicator.textContent = `Kekuatan Password: ${strengthText}`;
        e.target.parentElement.appendChild(strengthIndicator);
    }
});
</script>

<style>
/* Enhanced form styles */
.form-group {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Custom file input styling */
input[type="file"] {
    padding: 8px 12px;
}

input[type="file"]::-webkit-file-upload-button {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 6px;
    color: white;
    padding: 8px 16px;
    margin-right: 12px;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.3s ease;
}

input[type="file"]::-webkit-file-upload-button:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
    transform: translateY(-1px);
}

/* Enhanced focus states */
input:focus, select:focus {
    transform: scale(1.02);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Button hover effects */
button, .btn-primary {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

button:hover, .btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

/* Image preview animation */
#image-preview {
    transition: all 0.3s ease;
}

#image-preview:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

/* Form section animations */
.mb-8 {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.6s ease forwards;
}

.mb-8:nth-child(2) { animation-delay: 0.1s; }
.mb-8:nth-child(3) { animation-delay: 0.2s; }
.mb-8:nth-child(4) { animation-delay: 0.3s; }

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Loading spinner */
.fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>
@endpush