<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Data Diri | ViewCam</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-b from-yellow-50 to-amber-100 min-h-screen flex flex-col items-center justify-center">

    <div class="max-w-3xl w-full bg-white shadow-xl rounded-2xl overflow-hidden border border-yellow-200">
        <div class="bg-gradient-to-r from-yellow-400 to-amber-500 px-8 py-5">
            <h2 class="text-2xl font-bold text-white">Lengkapi Data Diri</h2>
            <p class="text-white/90 text-sm mt-1">Pastikan data di bawah benar agar proses peminjaman lebih cepat.</p>
        </div>

        <div class="p-8">

            {{-- 🔥 ERROR VALIDATION GLOBAL --}}
            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                    <p class="font-bold">Terjadi kesalahan:</p>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Warning dari middleware --}}
            @if (session('warning'))
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-3 mb-6 rounded">
                    {{ session('warning') }}
                </div>
            @endif

            <form action="{{ route('user.complete-profile.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf

                {{-- Foto Wajah --}}
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Foto Wajah</label>
                    <div class="flex items-center space-x-6">
                        <div
                            class="w-32 h-32 bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center overflow-hidden">
                            <img id="preview-wajah" class="hidden w-full h-full object-cover">
                            <span id="icon-wajah" class="text-gray-400 text-sm">Belum dipilih</span>
                        </div>

                        <input type="file" name="foto_wajah" accept="image/*" required
                            class="bg-yellow-50 border border-gray-300 rounded-lg p-2 w-full focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                            onchange="previewImage(this, 'preview-wajah', 'icon-wajah')">
                    </div>

                    {{-- ⛔ Error --}}
                    @error('foto_wajah')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Foto KTP --}}
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Foto KTP</label>
                    <div class="flex items-center space-x-6">
                        <div
                            class="w-32 h-32 bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center overflow-hidden">
                            <img id="preview-ktp" class="hidden w-full h-full object-cover">
                            <span id="icon-ktp" class="text-gray-400 text-sm">Belum dipilih</span>
                        </div>

                        <input type="file" name="foto_ktp" accept="image/*" required
                            class="bg-yellow-50 border border-gray-300 rounded-lg p-2 w-full focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                            onchange="previewImage(this, 'preview-ktp', 'icon-ktp')">
                    </div>

                    {{-- ⛔ Error --}}
                    @error('foto_ktp')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nomor HP --}}
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nomor HP Aktif</label>

                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" required
                        class="block w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                        placeholder="Masukkan nomor WhatsApp aktif...">

                    {{-- ⛔ Error --}}
                    @error('no_hp')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Alamat Lengkap</label>

                    <textarea name="alamat" rows="3" required
                        class="block w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                        placeholder="Masukkan alamat lengkap sesuai KTP atau domisili saat ini...">{{ old('alamat') }}</textarea>

                    {{-- ⛔ Error --}}
                    @error('alamat')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Action Buttons --}}
                <div class="flex justify-end pt-4 space-x-3">
                    <a href="{{ route('home') }}"
                        class="bg-gradient-to-r from-yellow-400 to-amber-500 hover:from-yellow-500 hover:to-amber-600 text-white font-semibold px-6 py-2 rounded-xl shadow-md transition">
                        Batal
                    </a>

                    <button type="submit"
                        class="bg-gradient-to-r from-yellow-400 to-amber-500 hover:from-yellow-500 hover:to-amber-600 text-white font-semibold px-6 py-2 rounded-xl shadow-md transition">
                        Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function previewImage(input, previewId, iconId) {
            const preview = document.getElementById(previewId);
            const icon = document.getElementById(iconId);

            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                icon.classList.add('hidden');
            };

            if (input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>