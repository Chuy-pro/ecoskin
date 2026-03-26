<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ConfirmPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\OrderController as AdminOrder;
use App\Http\Controllers\Admin\CartController as AdminCart;
use App\Http\Controllers\Admin\CartSyncController;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\LoginController as AdminLogin;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;


use App\Http\Controllers\UserController;

Route::get("/", [ProductController::class , "welcome"])->name("welcome");
Route::get("/productos/{product}", [ProductController::class, "show"])->name("products.show");
Route::get("/nosotros", fn() => view("nosotros"))->name("nosotros");


// Custom auth routes with better control
Route::get("login", [LoginController::class , "showLoginForm"])->name("login");
Route::post("login", [LoginController::class , "login"]);
Route::match (["get", "post"], "logout", [LoginController::class , "logout"])
    ->name("logout")
    ->middleware(["auth", "security:logout"]);

Route::get("register", [
    RegisterController::class ,
    "showRegistrationForm",
])->name("register");
Route::post("register", [RegisterController::class , "register"]);

Route::get("password/reset", [
    ForgotPasswordController::class ,
    "showLinkRequestForm",
])->name("password.request");
Route::post("password/email", [
    ForgotPasswordController::class ,
    "sendResetLinkEmail",
])->name("password.email");
Route::get("password/reset/{token}", [
    ResetPasswordController::class ,
    "showResetForm",
])->name("password.reset");
Route::post("password/reset", [ResetPasswordController::class , "reset"])->name(
    "password.update",
);
Route::get("password/confirm", [
    ConfirmPasswordController::class ,
    "showConfirmForm",
])->name("password.confirm");
Route::post("password/confirm", [ConfirmPasswordController::class , "confirm"]);

Route::middleware(["auth", "security:auth"])->group(function () {
    Route::get("/home", [HomeController::class , "index"])->name("home");

    // Ruta del carrito
    Route::get('/cart', [CartController::class , 'index'])->name('cart.index');
    Route::post('/cart/sync', [CartSyncController::class , 'sync'])->name('cart.sync');

    // Pedidos (Usuario)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Perfil de Usuario
    Route::get('/profile', [UserController::class , 'profile'])->name('profile');
    Route::post('/profile/update', [UserController::class , 'updateProfile'])->name('profile.update');
    Route::post('/profile/deactivate', [UserController::class , 'deactivate'])->name('profile.deactivate');
    Route::post('/profile/delete', [UserController::class , 'deleteAccount'])->name('profile.delete');

    // Rutas de empresas
    Route::resource('companies', CompanyController::class)->except(['show', 'update']);
    Route::get('companies/data', [CompanyController::class , 'dataTable'])->name('companies.data');

    // Rutas de Checkout
    Route::get('/checkout', [CheckoutController::class , 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class , 'store'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class , 'success'])->name('checkout.success');
    Route::get('/checkout/order/{order}/receipt/download', [CheckoutController::class, 'downloadReceipt'])->name('checkout.receipt.download');
    Route::get('/checkout/order/{order}/receipt/print', [CheckoutController::class, 'printReceipt'])->name('checkout.receipt.print');
    Route::get('/checkout/order/{order}/ticket/download', [CheckoutController::class, 'downloadTicket'])->name('checkout.ticket.download');
    Route::get('/checkout/order/{order}/ticket/print', [CheckoutController::class, 'printTicket'])->name('checkout.ticket.print');
    Route::post('/checkout/order/{order}/ticket/raw-print', [CheckoutController::class, 'rawPrint'])->name('checkout.ticket.raw-print');
    Route::get('/checkout/cancel/{order}', [CheckoutController::class , 'cancel'])->name('checkout.cancel');

    // Rutas de administración
    Route::get('admin/login', [AdminLogin::class , 'showLoginForm'])->name('admin.login');
    Route::post('admin/login', [AdminLogin::class , 'login']);

    Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['role:admin|alpha_admin']], function () {
            Route::get('/dashboard', [AdminDashboard::class , 'index'])->name('dashboard');

            // Usuarios
            Route::get('/users', [AdminUser::class , 'index'])->name('users.index');
            Route::get('/users/data', [AdminUser::class , 'dataTable'])->name('users.data');
            Route::post('/users/{user}/toggle-status', [AdminUser::class , 'toggleStatus'])->name('users.toggle-status');
            Route::post('/users/{user}/assign-role', [AdminUser::class , 'assignRole'])->name('users.assign-role');
            Route::get('/users/{user}/edit', [AdminUser::class , 'edit'])->name('users.edit');
            Route::post('/users/{user}/update', [AdminUser::class , 'update'])->name('users.update');
            Route::delete('/users/{user}', [AdminUser::class , 'destroy'])->name('users.destroy');

            // Categorías
            Route::resource('categories', AdminCategory::class)->names([
                'index'   => 'categories.index',
                'create'  => 'categories.create',
                'store'   => 'categories.store',
                'edit'    => 'categories.edit',
                'update'  => 'categories.update',
                'destroy' => 'categories.destroy',
            ]);

            // Productos
            Route::resource('products', AdminProduct::class)->names([
                'index' => 'products.index',
                'create' => 'products.create',
                'store' => 'products.store',
                'edit' => 'products.edit',
                'update' => 'products.update',
                'destroy' => 'products.destroy',
            ]);
            Route::get('products-data', [AdminProduct::class , 'dataTable'])->name('products.data');

            // Pedidos
            Route::get('/orders', [AdminOrder::class , 'index'])->name('orders.index');
            Route::get('/orders/{order}', [AdminOrder::class , 'show'])->name('orders.show');
            Route::post('/orders/{order}/status', [AdminOrder::class , 'updateStatus'])->name('orders.update-status');
            Route::post('/orders/bulk-status', [AdminOrder::class, 'bulkStatusUpdate'])->name('orders.bulk-status');

            // Carritos Abandonados
            Route::get('/carts/abandoned', [AdminCart::class , 'abandoned'])->name('carts.abandoned');
            Route::post('/carts/{cart}/remind', [AdminCart::class , 'sendReminder'])->name('carts.remind');
        }
        );
    });
