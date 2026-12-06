<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\ProfileController;

// Auth Controllers
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\WorkerLoginController;
use App\Http\Controllers\Auth\MemberAuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LogoutController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SnackController as AdminSnackController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\WorkerController as AdminWorkerController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\AccountingController as AdminAccountingController;
use App\Http\Controllers\Admin\WorkerTaskController as AdminWorkerTaskController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;

// Worker Controllers
use App\Http\Controllers\Worker\DashboardController as WorkerDashboardController;
use App\Http\Controllers\Worker\ProductController as WorkerProductController;
use App\Http\Controllers\Worker\SnackController as WorkerSnackController;
use App\Http\Controllers\Worker\TaskController as WorkerTaskController;

use App\Http\Controllers\Worker\NotificationController as WorkerNotificationController;

// Member Controllers
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\OrderController as MemberOrderController;

/*
|--------------------------------------------------------------------------
| Public Customer Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/testimoni', [HomeController::class, 'testimonials'])->name('testimonials');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');

// Catalog
Route::get('/handmade', [CatalogController::class, 'handmadeIndex'])->name('catalog.handmade');
Route::get('/handmade/{slug}', [CatalogController::class, 'handmadeShow'])->name('catalog.handmade.show');
Route::get('/snack', [CatalogController::class, 'snackIndex'])->name('catalog.snack');
Route::get('/snack/{slug}', [CatalogController::class, 'snackShow'])->name('catalog.snack.show');

// Shopping Cart (Guest & Member)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/keranjang/hapus', [CartController::class, 'remove'])->name('cart.remove');

// Checkout (Pickup only, WhatsApp integrated)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/proses', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/pesanan/sukses/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

// Order Tracking for Guest & Customers
Route::get('/lacak-pesanan', [OrderTrackingController::class, 'index'])->name('order.track');
Route::post('/lacak-pesanan/cek', [OrderTrackingController::class, 'track'])->name('order.track.post');
Route::get('/lacak-pesanan/{orderNumber}', [OrderTrackingController::class, 'show'])->name('order.track.show');

// Profile Photo Streaming (BLOB with nosniff header)
Route::get('/profile/photo/{user}', [ProfileController::class, 'photo'])->name('profile.photo');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Separated Portals)
|--------------------------------------------------------------------------
*/
// Admin Portal Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
});

// Worker Portal Authentication
Route::prefix('worker')->name('worker.')->group(function () {
    Route::get('/login', [WorkerLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [WorkerLoginController::class, 'login'])->name('login.submit');
});

// Member Authentication
Route::prefix('member')->name('member.')->group(function () {
    Route::get('/login', [MemberAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [MemberAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [MemberAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [MemberAuthController::class, 'register'])->name('register.submit');
});

// Google OAuth for Members
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

// Unified Logout
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Portal (Private - Bu Endang)
| Protected by: auth, role:admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Products Handmade CRUD
    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::post('products/{product}/toggle', [AdminProductController::class, 'toggleStatus'])->name('products.toggle');

    // Snacks Catering CRUD
    Route::resource('snacks', AdminSnackController::class)->except(['show']);
    Route::post('snacks/{snack}/toggle', [AdminSnackController::class, 'toggleStatus'])->name('snacks.toggle');

    // Categories CRUD
    Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');


    // Orders Management & History Batal
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/cancelled', [AdminOrderController::class, 'cancelled'])->name('orders.cancelled');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/pricing', [AdminOrderController::class, 'updatePricing'])->name('orders.pricing');
    Route::post('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');
    Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

    // Workers & Members Management (Dengan fitur hapus akun oleh Bu Endang)
    Route::resource('workers', AdminWorkerController::class)->except(['show']);
    Route::post('workers/{worker}/toggle', [AdminWorkerController::class, 'toggleStatus'])->name('workers.toggle');
    Route::get('members', [AdminMemberController::class, 'index'])->name('members.index');
    Route::post('members/{user}/toggle', [AdminMemberController::class, 'toggleStatus'])->name('members.toggle');
    Route::delete('members/{user}', [AdminMemberController::class, 'destroy'])->name('members.destroy');

    // Payments Management (Dengan fitur hapus pembayaran masuk oleh Bu Endang)
    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::post('payments', [AdminPaymentController::class, 'store'])->name('payments.store');
    Route::delete('payments/{payment}', [AdminPaymentController::class, 'destroy'])->name('payments.destroy');

    // Accounting & Financial Management
    Route::prefix('accounting')->name('accounting.')->group(function () {
        Route::get('daily-sales', [AdminAccountingController::class, 'dailySales'])->name('daily-sales');
        Route::get('daily-sales/export-excel', [AdminAccountingController::class, 'exportDailySalesExcel'])->name('daily-sales.excel');
        Route::get('accounts', [AdminAccountingController::class, 'accounts'])->name('accounts');
        Route::post('accounts', [AdminAccountingController::class, 'storeAccount'])->name('accounts.store');
        Route::get('journal', [AdminAccountingController::class, 'journal'])->name('journal');
        Route::get('journal/create', [AdminAccountingController::class, 'createJournal'])->name('journal.create');
        Route::post('journal', [AdminAccountingController::class, 'storeJournal'])->name('journal.store');
        Route::get('ledger', [AdminAccountingController::class, 'ledger'])->name('ledger');
        Route::get('reports', [AdminAccountingController::class, 'reports'])->name('reports');
        Route::get('export/pdf', [AdminAccountingController::class, 'exportPdf'])->name('export.pdf');
        Route::get('export/excel', [AdminAccountingController::class, 'exportExcel'])->name('export.excel');
    });

    // Testimonials
    Route::get('testimonials', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
    Route::post('testimonials', [AdminTestimonialController::class, 'store'])->name('testimonials.store');
    Route::post('testimonials/{testimonial}/toggle-featured', [AdminTestimonialController::class, 'toggleFeatured'])->name('testimonials.toggle-featured');
    Route::post('testimonials/{testimonial}/toggle-approval', [AdminTestimonialController::class, 'toggleApproval'])->name('testimonials.toggle-approval');
    Route::delete('testimonials/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('testimonials.destroy');

    // Business Settings
    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');

    // Profile Management
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::put('password', [ProfileController::class, 'updatePassword'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Worker Portal (Private - Pekerja)
| Protected by: auth, role:worker
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:worker'])->prefix('worker')->name('worker.')->group(function () {
    Route::get('/dashboard', [WorkerDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Produk Rajutan (Upload Langsung Tanpa Konfirmasi & Atur Etalase)
    Route::resource('products', WorkerProductController::class);
    Route::post('products/{product}/toggle', [WorkerProductController::class, 'toggleStatus'])->name('products.toggle');

    // Manajemen Snack Catering (Upload Langsung Tanpa Konfirmasi & Atur Etalase)
    Route::resource('snacks', WorkerSnackController::class);
    Route::post('snacks/{snack}/toggle', [WorkerSnackController::class, 'toggleStatus'])->name('snacks.toggle');

    // Notifications
    Route::get('notifications', [WorkerNotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/read-all', [WorkerNotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Profile Management
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::put('password', [ProfileController::class, 'updatePassword'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Member Portal (Pelanggan Terdaftar)
| Protected by: auth, role:member
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
    Route::get('orders', [MemberOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [MemberOrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/cancel', [MemberOrderController::class, 'cancel'])->name('orders.cancel');

    // Profile Management
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::put('password', [ProfileController::class, 'updatePassword'])->name('password.update');
});
