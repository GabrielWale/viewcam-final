<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEquipmentController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminRentalController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use Laravel\Socialite\Contracts\Factory as SocialiteFactory;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Equipment;
use App\Http\Middleware\EnsureUserIsVerified;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\HomeController;



// =====================
// 🔹 Halaman Utama (Dashboard Publik)
// =====================
Route::get('/', [HomeController::class, 'index'])->name('home');


// =====================
// 🔹 Login Google
// =====================
Route::get('/auth/google', function (SocialiteFactory $socialite) {
    return $socialite->driver('google')->stateless()->redirect();
})->name('auth.google');

Route::get('/auth/google/callback', function (SocialiteFactory $socialite) {
    try {
        $googleUser = $socialite->driver('google')->stateless()->user();

        // Tentukan role otomatis berdasarkan email
        $role = $googleUser->getEmail() === 'smpsslametriyadisoa@gmail.com' ? 'admin' : 'user';

        // Simpan atau update user
        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => bcrypt('google_login'),
                'role' => $role,
            ]
        );

        Auth::login($user, true);

        // Arahkan sesuai role
        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');

    } catch (\Exception $e) {
        return redirect('/login')->with('error', 'Login Google gagal. Silakan coba lagi.');
    }
});

// =====================
// 🔹 Dashboard Admin (Proteksi Role Admin)
// =====================
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('/equipment', AdminEquipmentController::class);
        Route::resource('/users', AdminUserController::class);
        Route::resource('/rentals', AdminRentalController::class);
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::post('/rentals/{id}/update-status', [AdminRentalController::class, 'updateStatus'])
         ->name('rentals.updateStatus');
        Route::post('/rentals/{id}/update-status-rental', [AdminRentalController::class, 'updateStatusRental'])
         ->name('rentals.updateStatusRental');


    });

// =====================
// 🔹 Dashboard User
// =====================
Route::get('/dashboard', function () {
    return redirect()->route('home'); // setelah login, user langsung ke home
})
->middleware(['auth', 'verified'])
->name('user.dashboard');

// =====================
// 🔹 Profile (Breeze Default)
// =====================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =====================
// 🔹 Verifikasi Data Diri (Lengkapi Profil)
// =====================
Route::middleware(['auth'])->group(function () {
    Route::get('/complete-profile', [UserProfileController::class, 'create'])->name('user.complete-profile');
    Route::post('/complete-profile', [UserProfileController::class, 'store'])->name('user.complete-profile.store');
});

// =====================
// 🔹 About Page
// =====================
Route::get('/about', function () {
    return view('about');
})->name('about');

// =====================
// 🔹 Auth Routes (Login/Register Default Breeze)
// =====================
require __DIR__.'/auth.php';

// =====================
// 🔹 Rental (User)
// =====================

// Halaman yang butuh profil lengkap
Route::middleware(['auth', EnsureUserIsVerified::class])->group(function () {
    Route::get('/rental', [RentalController::class, 'index'])->name('rental.index');
    Route::get('/rental/{id}/create', [RentalController::class, 'create'])->name('rental.create');
    Route::post('/rental/store', [RentalController::class, 'store'])->name('rental.store');
    Route::get('/my-rentals', [RentalController::class, 'myRentals'])->name('rental.myRentals');
});


// Halaman yang cukup butuh login aja
Route::middleware(['auth'])->group(function () {
    Route::get('/rental/{id}/show', [RentalController::class, 'show'])
    ->name('rental.show');
    Route::get('/rental/{id}/prepare', [RentalController::class, 'prepare'])
    ->name('rental.prepare');

});

// CART/keranjang
use App\Http\Controllers\CartController;
Route::middleware(['auth', EnsureUserIsVerified::class])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
});

// Search barr
Route::get('/search', [EquipmentController::class, 'search'])->name('search.equipment');


// =====================
// 🔹 Rekomendasi Alat (ML Service Integration
// =====================)
Route::middleware(['auth'])->group(function () {
    Route::get('/rekomendasi', [RecommendationController::class, 'form'])->name('rekom.form');
    Route::post('/rekomendasi/process', [RecommendationController::class, 'process'])->name('rekom.process');
Route::middleware(['auth'])->get('/rekomendasi/user-based', [RecommendationController::class, 'userBased'])
    ->name('rekom.user-based');

});
// =====================
// 🔹 Pengembalian 
// =====================


//====================
// 🔹 About Page
//====================
Route::get('/about', function () {
    return view('about');
})->name('about');


// =====================
// 🔹 Payment Routes    
// =====================
use App\Http\Controllers\PaymentController;

Route::middleware(['auth'])->group(function () {

    // Pilih metode pembayaran
    Route::get('/payment/{id}/choose', [PaymentController::class, 'choose'])
        ->name('payment.choose');

    // Create pembayaran (Midtrans / Cash)
    Route::post('/payment/{id}/create', [PaymentController::class, 'create'])
        ->name('payment.create');

    // Detail pembayaran (VA, QR, Redirect)
    Route::get('/payment/detail/{payment}', [PaymentController::class, 'detail'])
        ->name('payment.detail');

    // Halaman status (bisa diakses user)
    Route::get('/payment/show/{payment}', [PaymentController::class, 'show'])
        ->name('payment.show');

    Route::get('/payment/status/{payment}', [PaymentController::class, 'status'])
    ->name('payment.status');

});

//======================
//review
//======================

use App\Http\Controllers\ReviewController;

Route::middleware('auth')->group(function () {
    Route::post('/review/store', [ReviewController::class, 'store'])->name('review.store');
    Route::post('/review/{id}/update', [ReviewController::class, 'update'])->name('review.update');
    Route::delete('/review/{id}/delete', [ReviewController::class, 'destroy'])->name('review.delete');
});



// =====================
// 🔹 Midtrans Webhook Endpoint (tidak pakai auth)
// =====================

