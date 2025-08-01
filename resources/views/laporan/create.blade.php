@extends('layouts.app', ['title' => 'Buat Laporan Baru', 'subtitle' => 'Tambah laporan baru ke sistem'])

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('laporan.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Laporan
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
            <h3 class="text-lg font-semibold text-white">Form Laporan Baru</h3>
            <p class="text-white text-opacity-80 text-sm">Lengkapi semua informasi yang diperlukan</p>
        </div>
        
        <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kategori Laporan -->
                <div>
                    <label for="category_laporan_id" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tags mr-1"></i>Kategori Laporan
                    </label>
                    <select name="category_laporan_id" id="category_laporan_id" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('category_laporan_id') border-red-300 @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('category_laporan_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->jenis_laporan }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_laporan_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Wilayah -->
                <div>
                    <label for="wilayah_id" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-map-marker-alt mr-1"></i>Wilayah Hukum
                    </label>
                    <select name="wilayah_id" id="wilayah_id" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('wilayah_id') border-red-300 @enderror">
                        <option value="">Pilih Wilayah</option>
                        @foreach($wilayahs as $wilayah)
                            <option value="{{ $wilayah->id }}" {{ old('wilayah_id') == $wilayah->id ? 'selected' : '' }}>
                                {{ $wilayah->wilayah }}
                            </option>
                        @endforeach
                    </select>
                    @error('wilayah_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kanal Laporan -->
                <div>
                    <label for="kanal_laporan_id" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-phone mr-1"></i>Kanal Laporan
                    </label>
                    <select name="kanal_laporan_id" id="kanal_laporan_id" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('kanal_laporan_id') border-red-300 @enderror">
                        <option value="">Pilih Kanal</option>
                        @foreach($kanals as $kanal)
                            <option value="{{ $kanal->id }}" {{ old('kanal_laporan_id') == $kanal->id ? 'selected' : '' }}>
                                {{ $kanal->kanal_laporan }}
                            </option>
                        @endforeach
                    </select>
                    @error('kanal_laporan_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Pelapor -->
                <div>
                    <label for="nama_pelapor" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-1"></i>Nama Pelapor
                    </label>
                    <input type="text" name="nama_pelapor" id="nama_pelapor" value="{{ old('nama_pelapor') }}" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_pelapor') border-red-300 @enderror"
                           placeholder="Masukkan nama pelapor">
                    @error('nama_pelapor')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nomor HP -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-mobile-alt mr-1"></i>Nomor HP
                    </label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('phone') border-red-300 @enderror"
                           placeholder="Contoh: 081234567890">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Dokumentasi -->
                <div>
                    <label for="documentasi" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-camera mr-1"></i>Dokumentasi (Opsional)
                    </label>
                    <div class="relative">
                        <input type="file" name="documentasi" id="documentasi" accept="image/*"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('documentasi') border-red-300 @enderror">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-upload text-gray-400"></i>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Maksimal 2MB</p>
                    @error('documentasi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Detail Laporan -->
            <div class="mt-6">
                <label for="detail_laporan" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-file-alt mr-1"></i>Detail Laporan
                </label>
                <textarea name="detail_laporan" id="detail_laporan" rows="6" 
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('detail_laporan') border-red-300 @enderror"
                          placeholder="Jelaskan detail kronologi kejadian, lokasi, waktu, dan informasi penting lainnya...">{{ old('detail_laporan') }}</textarea>
                @error('detail_laporan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('laporan.index') }}" 
                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" 
                        class="btn-primary text-white px-6 py-3 rounded-lg hover:shadow-lg transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Preview Image Modal -->
<div id="imagePreview" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-lg w-full">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold">Preview Gambar</h3>
        </div>
        <div class="p-4">
            <img id="previewImg" src="" alt="Preview" class="w-full h-auto rounded">
        </div>
        <div class="p-4 border-t flex justify-end">
            <button onclick="closePreview()" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Image preview functionality
document.getElementById('documentasi').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
});

function closePreview() {
    document.getElementById('imagePreview').classList.add('hidden');
}

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const requiredFields = ['category_laporan_id', 'wilayah_id', 'kanal_laporan_id', 'nama_pelapor', 'phone', 'detail_laporan'];
    let isValid = true;
    
    requiredFields.forEach(field => {
        const input = document.getElementById(field);
        if (!input.value.trim()) {
            input.classList.add('border-red-300');
            isValid = false;
        } else {
            input.classList.remove('border-red-300');
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Mohon lengkapi semua field yang wajib diisi!');
    }
});

// Phone number formatting
document.getElementById('phone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.startsWith('0')) {
        value = value;
    } else if (value.startsWith('62')) {
        value = '0' + value.substring(2);
    }
    e.target.value = value;
});
</script>
@endpush