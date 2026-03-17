<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\JasaKirimController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\OrderStatusController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\ProfileController;
use App\Models\Divisi;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;

Route::get('/track/{no_pesanan}', 
    [OrdersController::class, 'publicDetail'])
    ->name('orders.public');


// Login page
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/* Dashboard & Menu */

Route::middleware(['auth'])->group(function () {

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('companies', CompanyController::class);
Route::resource('divisi', DivisiController::class);
Route::resource('pegawai', PegawaiController::class);

});

Route::get('/get-divisi/{companyId}', function($companyId) {
    $divisis = Divisi::where('company_id', $companyId)->get();
    return response()->json($divisis);
});

Route::get('/my-profile', [ProfileController::class, 'index'])->name('profile.index');
Route::put('/my-profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('/my-profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
Route::resource('order-status', OrderStatusController::class);
Route::get('/get-divisi/{companyId}', [OrdersController::class, 'getDivisi']);

Route::resource('orders', OrdersController::class);
Route::get('/get-status/{company}', 
    [OrdersController::class, 'getStatus']);

Route::post('/orders/{order}/next-status', [OrdersController::class, 'nextStatus'])
    ->name('orders.nextStatus');

Route::get('/orders/{order}/invoice', [OrdersController::class, 'invoice'])
    ->name('orders.invoice');


Route::get('/invoices', [OrdersController::class, 'invoiceIndex'])
    ->name('orders.invoice.index');

Route::get('/company-profile', [CompanyController::class, 'profile'])
    ->name('company.profile');

Route::put('/company-profile/update', [CompanyController::class, 'updateProfile'])
    ->name('company.profile.update');

Route::resource('jasa-kirim', JasaKirimController::class);

Route::get('/get-jasa-kirim/{companyId}', [OrdersController::class, 'getJasaKirim']);

Route::delete('/orders/{order}', [OrdersController::class,'destroy'])
    ->name('orders.destroy');

Route::get('/orders/{order}/kirim', [OrdersController::class,'kirim'])->name('orders.kirim');
Route::post('/orders/{order}/kirim', [OrdersController::class,'storeKirim']);

Route::get('/orders/{order}/selesaikan', [OrdersController::class,'selesaikan'])->name('orders.selesaikan');
Route::post('/orders/{order}/selesaikan', [OrdersController::class,'storeSelesaikan']);

Route::resource('notes', NoteController::class);

Route::get('/get-notes/{company}', function ($companyId) {

    return \App\Models\Note::where('company_id', $companyId)
        ->select('id','category_note')
        ->get();

});