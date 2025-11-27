<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="flex items-center justify-center h-screen bg-gray-100">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Welcome</h1>
            <p class="text-gray-500">Mengalihkan ke halaman utama...</p>
        </div>
    </div>

    <script>
        // Tunggu 2 detik, lalu redirect ke /home (bisa ubah ke /dashboard sesuai kebutuhan)
        setTimeout(() => {
            window.location.href = "{{ route('user.dashboard') }}";
        }, 2000);
    </script>
</x-app-layout>