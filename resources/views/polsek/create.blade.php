@extends('layouts.app', ['title' => 'Tambah Polsek Baru', 'subtitle' => 'Tambah polsek baru ke sistem'])

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('polsek.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Polsek
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
            <h3 class="text-lg font-semibold text-white">Form Polsek Baru</h3>
            <p class="text-white text-opacity-80 text-sm">Tambahkan polsek baru ke dalam sistem</p>
        </div>
        
        <form action="{{ route('polsek.store') }}" method="POST" class="p-6">
            @csrf
            
            <!-- Nama Polsek -->
            <div class="mb-6">
                <label for="nama_polsek" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-building mr-1"></i>Nama Polsek
                </label>
                <input type="text" 
                       name="nama_polsek" 
                       id="nama_polsek" 
                       value="{{ old('nama_polsek') }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_polsek') border-red-300 @enderror"
                       placeholder="Contoh: Polsek Gayamsari"
                       required>
                @error('nama_polsek')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Nama polsek harus unik dan belum terdaftar dalam sistem</p>
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                    <div>
                        <h4 class="text-sm font-medium text-blue-800 mb-1">Informasi</h4>
                        <p class="text-sm text-blue-700">
                            Setelah polsek dibuat, Anda dapat mengassign petugas ke polsek ini melalui menu manajemen user.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('polsek.index') }}" 
                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" 
                        class="btn-primary text-white px-6 py-3 rounded-lg hover:shadow-lg transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Polsek
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto format nama polsek
document.getElementById('nama_polsek').addEventListener('input', function(e) {
    let value = e.target.value;
    
    // Capitalize first letter of each word
    value = value.toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
    
    e.target.value = value;
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const namaPolsek = document.getElementById('nama_polsek').value.trim();
    
    if (!namaPolsek) {
        e.preventDefault();
        alert('Nama polsek wajib diisi!');
        document.getElementById('nama_polsek').focus();
    }
    
    if (namaPolsek.length < 3) {
        e.preventDefault();
        alert('Nama polsek minimal 3 karakter!');
        document.getElementById('nama_polsek').focus();
    }
});
</script>
@endpush