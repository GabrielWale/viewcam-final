@extends('layouts.app')

@section('content')
    <h1 style="font-size: 2rem; color: #f9c700;">Temukan Kamera Terbaik untuk Disewa 🎥</h1>
    <p style="margin-bottom: 30px;">Cari kamera sesuai kebutuhanmu dan lakukan penyewaan dengan mudah.</p>

    <!-- Form Pencarian -->
    <form action="{{ route('admin.cameras.index') }}" method="GET" style="margin-bottom: 30px;">
        <input type="text" name="search" placeholder="Cari kamera..."
            style="padding: 10px; width: 300px; border: 2px solid #f9c700; border-radius: 8px;">
        <button type="submit" class="btn-primary">Cari</button>
    </form>

    <!-- Daftar Kamera -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        @foreach ($cameras as $camera)
            <div style="border: 2px solid #f9c700; border-radius: 10px; padding: 15px; background: white;">
                <img src="{{ $camera->image_url ?? 'https://via.placeholder.com/200x150?text=Camera' }}"
                    alt="{{ $camera->name }}" style="width: 100%; border-radius: 8px;">
                <h3 style="margin-top: 10px;">{{ $camera->name }}</h3>
                <p>{{ $camera->brand }}</p>
                <p><strong>Rp {{ number_format($camera->price_per_day, 0, ',', '.') }}/hari</strong></p>
                <a href="#" class="btn-primary">Sewa Sekarang</a>
            </div>
        @endforeach
    </div>
@endsection