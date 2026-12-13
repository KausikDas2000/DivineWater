<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminAuthController;

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DashboardController;


/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('frontend.home');
})->name('home');

Route::view('/about', 'about')->name('about');

Route::view('/pricing', 'pricing')->name('pricing');

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

Route::view('/home-delivery', 'home-delivery')
    ->name('home-delivery');


/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin PIN Login Page
        Route::get('/login', [AdminAuthController::class, 'showLogin'])
            ->name('login');

        // Verify Admin PIN
        Route::post('/login', [AdminAuthController::class, 'login'])
            ->name('login.submit');

    });


/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin.auth')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');


        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Customer Management
        |--------------------------------------------------------------------------
        */

        Route::resource('customers', CustomerController::class)
            ->except(['show']);


        /*
        |--------------------------------------------------------------------------
        | Products Management
        |--------------------------------------------------------------------------
        */

        Route::resource('products', ProductController::class)
            ->except(['show']);

        Route::patch('/products/{product}/status', [ProductController::class, 'toggleStatus'])
            ->name('products.status');


        /*
        |--------------------------------------------------------------------------
        | Sales Management
        |--------------------------------------------------------------------------
        */

        Route::resource('sales', SaleController::class);


        /*
        |--------------------------------------------------------------------------
        | Inventory Management
        |--------------------------------------------------------------------------
        */

        Route::get('/inventory', [InventoryController::class, 'index'])
            ->name('inventory.index');

        Route::post('/inventory/stock-in', [InventoryController::class, 'stockIn'])
            ->name('inventory.stock-in');

        Route::post('/inventory/stock-out', [InventoryController::class, 'stockOut'])
            ->name('inventory.stock-out');

        Route::post('/inventory/adjust', [InventoryController::class, 'adjust'])
            ->name('inventory.adjust');

        Route::get('/inventory/history', [InventoryController::class, 'history'])
            ->name('inventory.history');

        Route::patch('/inventory/{inventory}/threshold', [InventoryController::class, 'updateThreshold'])
            ->name('inventory.threshold');


        /*
        |--------------------------------------------------------------------------
        | Orders Management
        |--------------------------------------------------------------------------
        */

        Route::resource('orders', OrderController::class);

        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.status');


        /*
        |--------------------------------------------------------------------------
        | Payments Management
        |--------------------------------------------------------------------------
        */

        Route::get('/payments', [PaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/create', [PaymentController::class, 'create'])
            ->name('payments.create');

        Route::post('/payments', [PaymentController::class, 'store'])
            ->name('payments.store');

        Route::get('/payments/{payment}', [PaymentController::class, 'show'])
            ->name('payments.show');


        /*
        |--------------------------------------------------------------------------
        | Contact Enquiries
        |--------------------------------------------------------------------------
        */

        Route::get('/enquiries', [ContactEnquiryController::class, 'index'])
            ->name('enquiries.index');

        Route::get('/enquiries/{enquiry}', [ContactEnquiryController::class, 'show'])
            ->name('enquiries.show');

        Route::patch('/enquiries/{enquiry}/status', [ContactEnquiryController::class, 'updateStatus'])
            ->name('enquiries.status');

        Route::delete('/enquiries/{enquiry}', [ContactEnquiryController::class, 'destroy'])
            ->name('enquiries.destroy');


        /*
        |--------------------------------------------------------------------------
        | Business Reports
        |--------------------------------------------------------------------------
        */

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports');

    });



    use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

Route::get('/db-check', function () {
    try {
        DB::connection()->getPdo();

        return response()->json([
            'status' => 'success',
            'message' => 'Database connected successfully!',
            'database' => DB::connection()->getDatabaseName(),
        ]);
    } catch (\Throwable $e) {
        Log::error('Database Connection Failed: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Database connection failed. Check Render Logs.',
        ], 500);
    }
});


Route::get('/health-check', function () {
    return response()->json([
        'status' => 'Laravel is working',
        'php' => PHP_VERSION,
        'laravel' => app()->version(),
    ]);
});

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

Route::get('/secure-admin-setup', function () {
    abort_unless(
        env('ADMIN_SETUP_SECRET'),
        404
    );

    return view('admin-setup');
});

Route::post('/secure-admin-setup', function (Request $request) {

    abort_unless(
        $request->input('secret') === env('ADMIN_SETUP_SECRET'),
        403
    );

    $request->validate([
        'pin' => ['required', 'digits:4'],
    ]);

    DB::table('admin_accounts')->updateOrInsert(
        ['id' => 1],
        [
            'name' => 'Divine Water Admin',
            'pin_hash' => Hash::make($request->pin),
            'is_active' => 1,
            'updated_at' => now(),
            'created_at' => now(),
        ]
    );

    return 'Admin PIN successfully generated!';
});
