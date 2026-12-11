<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TourismController;
use App\Http\Controllers\TripPlannerController;
use App\Http\Controllers\NearbyController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\EmergencyController;
use App\Http\Controllers\AIChatController;
use App\Http\Controllers\CyberDNAController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AttractionController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\HotelBookingController as AdminHotelBookingController;

// ============================================================
// ===== 1. الصفحات العامة =====
// ============================================================
Route::get('/', [TourismController::class, 'home'])->name('home');
Route::get('/attractions', [TourismController::class, 'attractions'])->name('attractions');
Route::get('/attractions/{id}', [TourismController::class, 'attractionShow'])->name('attraction.show');
Route::get('/ai-guide', [TourismController::class, 'aiGuide'])->name('ai-guide');
Route::get('/itinerary', [TourismController::class, 'itinerary'])->name('itinerary');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/accessibility', [TourismController::class, 'accessibility'])->name('accessibility');

// ============================================================
// ===== 2. تغيير اللغة 🌍 =====
// ============================================================
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// ============================================================
// ===== 3. المصادقة =====
// ============================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================================================
// ===== 4. التحقق من البريد =====
// ============================================================
Route::get('/verify-email', [AuthController::class, 'showVerifyForm'])->name('verify.email');
Route::post('/verify-email', [AuthController::class, 'verify'])->name('verify.email.submit');
Route::get('/verify-email/resend', [AuthController::class, 'resendVerification'])->name('verify.resend');

// ============================================================
// ===== 5. Smart Tourist Companion =====
// ============================================================

// 5.1 خطط رحلتي
Route::get('/trip-planner', [TripPlannerController::class, 'index'])->name('trip-planner.index');
Route::post('/trip-planner', [TripPlannerController::class, 'plan'])->name('trip-planner.plan');

// 5.2 أماكن قريبة
Route::get('/nearby', [NearbyController::class, 'index'])->name('nearby.index');
Route::post('/nearby', [NearbyController::class, 'find'])->name('nearby.find');

// 5.3 حاسبة الميزانية
Route::get('/budget-calculator', [BudgetController::class, 'index'])->name('budget.index');
Route::post('/budget-calculator', [BudgetController::class, 'calculate'])->name('budget.calculate');

// 5.4 الطوارئ
Route::get('/emergency', [EmergencyController::class, 'index'])->name('emergency.index');
Route::post('/emergency/find-embassy', [EmergencyController::class, 'findEmbassy'])->name('emergency.find-embassy');
Route::post('/emergency/find-hospital', [EmergencyController::class, 'findHospital'])->name('emergency.find-hospital');
Route::post('/emergency/save-location', [EmergencyController::class, 'saveLocation'])->name('emergency.save-location');

// 5.5 المساعد الذكي
Route::get('/ai-chat', [AIChatController::class, 'index'])->name('ai-chat.index');
Route::post('/ai-chat', [AIChatController::class, 'ask'])->name('ai-chat.ask');

// ============================================================
// ===== 6. CyberDNA =====
// ============================================================
Route::get('/cyberdna/dashboard', [CyberDNAController::class, 'dashboard'])->name('cyberdna.dashboard');
Route::get('/cyberdna/otp', [CyberDNAController::class, 'showOtpForm'])->name('cyberdna.otp');
Route::post('/cyberdna/otp/send', [CyberDNAController::class, 'sendOtp'])->name('cyberdna.otp.send');
Route::post('/cyberdna/otp/verify', [CyberDNAController::class, 'verifyOtp'])->name('cyberdna.otp.verify');
Route::get('/cyberdna/email-verify', [CyberDNAController::class, 'showEmailVerifyForm'])->name('cyberdna.email-verify');
Route::post('/cyberdna/email-verify/send', [CyberDNAController::class, 'sendEmailVerification'])->name('cyberdna.email-verify.send');
Route::post('/cyberdna/email-verify/verify', [CyberDNAController::class, 'verifyEmail'])->name('cyberdna.email-verify.verify');
Route::get('/cyberdna/blocked', [CyberDNAController::class, 'showBlockedPage'])->name('cyberdna.blocked');

// ============================================================
// ===== 7. الشريط الإعلاني 🎯 =====
// ============================================================
Route::post('/banner/close', function () {
    session(['banner_closed' => true]);
    return response()->json(['success' => true]);
})->name('banner.close');

// ============================================================
// ===== 8. المتجر 🛍️ =====
// ============================================================
Route::middleware(['auth'])->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::put('/{item}', [CartController::class, 'update'])->name('update');
    Route::delete('/{item}', [CartController::class, 'remove'])->name('remove');
    Route::post('/clear', [CartController::class, 'clear'])->name('clear');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
});

// ============================================================
// ===== 9. الطلبات 📦 =====
// ============================================================
Route::middleware(['auth'])->prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/{order}', [OrderController::class, 'show'])->name('show');
    Route::post('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
});

// ============================================================
// ===== 10. الفنادق 🏨 =====
// ============================================================
Route::get('/hotels', [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/{hotel}', [HotelController::class, 'show'])->name('hotels.show');
Route::post('/hotels/{hotel}/book', [HotelController::class, 'book'])->name('hotels.book');
Route::get('/my-hotel-bookings', [HotelController::class, 'myBookings'])->name('hotels.my-bookings');
Route::post('/hotels/cancel/{booking}', [HotelController::class, 'cancel'])->name('hotels.cancel');

// ============================================================
// ===== 11. المحفظة =====
// ============================================================
Route::middleware(['auth', 'verified'])->prefix('wallet')->name('wallet.')->group(function () {
    Route::get('/', [WalletController::class, 'index'])->name('index');
    Route::post('/deposit', [WalletController::class, 'deposit'])->name('deposit');
    Route::get('/quick-add', [WalletController::class, 'quickAddBalance'])->name('quick-add');
});

// ============================================================
// ===== 12. الصفحات المحمية =====
// ============================================================
Route::middleware(['auth', 'verified', 'cyberdna'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create/{attractionId}', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}/payment', [TicketController::class, 'payment'])->name('tickets.payment');
    Route::post('/tickets/{ticket}/payment', [TicketController::class, 'processPayment'])->name('tickets.payment.process');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::get('/tickets/verify/{attractionId}', [TicketController::class, 'verify'])->name('tickets.verify');
    Route::post('/tickets/verify', [TicketController::class, 'verifySubmit'])->name('tickets.verify.submit');

    Route::post('/tickets/{ticket}/pay-with-wallet', [WalletController::class, 'payFromWallet'])->name('tickets.pay-with-wallet');
});

// ============================================================
// ===== 13. الأدمن =====
// ============================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/attractions', [AttractionController::class, 'index'])->name('attractions');
    Route::get('/attractions/create', [AttractionController::class, 'create'])->name('attractions.create');
    Route::post('/attractions', [AttractionController::class, 'store'])->name('attractions.store');
    Route::get('/attractions/{attraction}/edit', [AttractionController::class, 'edit'])->name('attractions.edit');
    Route::put('/attractions/{attraction}', [AttractionController::class, 'update'])->name('attractions.update');
    Route::delete('/attractions/{attraction}', [AttractionController::class, 'destroy'])->name('attractions.destroy');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings');

    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets');
    Route::put('/tickets/{ticket}', [AdminTicketController::class, 'update'])->name('tickets.update');

    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/{user}/details', [UserController::class, 'details'])->name('users.details');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/security', [SecurityController::class, 'index'])->name('security');

    // ===== إدارة المنتجات =====
    Route::get('/products', [AdminProductController::class, 'index'])->name('products');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    // ===== تقارير المنتجات =====
    Route::get('/products/reports', [AdminProductController::class, 'reports'])->name('products.reports');

    // ===== إدارة الفنادق =====
    Route::get('/hotels', [AdminHotelController::class, 'index'])->name('hotels');
    Route::get('/hotels/create', [AdminHotelController::class, 'create'])->name('hotels.create');
    Route::post('/hotels', [AdminHotelController::class, 'store'])->name('hotels.store');
    Route::get('/hotels/{hotel}/edit', [AdminHotelController::class, 'edit'])->name('hotels.edit');
    Route::put('/hotels/{hotel}', [AdminHotelController::class, 'update'])->name('hotels.update');
    Route::delete('/hotels/{hotel}', [AdminHotelController::class, 'destroy'])->name('hotels.destroy');

    // ===== إدارة حجوزات الفنادق =====
    Route::get('/hotel-bookings', [AdminHotelBookingController::class, 'index'])->name('hotel-bookings');
    Route::put('/hotel-bookings/{booking}', [AdminHotelBookingController::class, 'update'])->name('hotel-bookings.update');
});