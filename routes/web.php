<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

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

        Route::get('/login', [AdminAuthController::class, 'showLogin'])
            ->name('login');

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

        // Logout

        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');


        // Dashboard

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');


        // Customer Management

        Route::resource('customers', CustomerController::class)
            ->except(['show']);


        // Products Management

        Route::resource('products', ProductController::class)
            ->except(['show']);

        Route::patch('/products/{product}/status', [ProductController::class, 'toggleStatus'])
            ->name('products.status');


        // Sales Management

        Route::resource('sales', SaleController::class);


        // Inventory Management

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


        // Orders Management

        Route::resource('orders', OrderController::class);

        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.status');


        // Payments Management

        Route::get('/payments', [PaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/create', [PaymentController::class, 'create'])
            ->name('payments.create');

        Route::post('/payments', [PaymentController::class, 'store'])
            ->name('payments.store');

        Route::get('/payments/{payment}', [PaymentController::class, 'show'])
            ->name('payments.show');


        // Contact Enquiries

        Route::get('/enquiries', [ContactEnquiryController::class, 'index'])
            ->name('enquiries.index');

        Route::get('/enquiries/{enquiry}', [ContactEnquiryController::class, 'show'])
            ->name('enquiries.show');

        Route::patch('/enquiries/{enquiry}/status', [ContactEnquiryController::class, 'updateStatus'])
            ->name('enquiries.status');

        Route::delete('/enquiries/{enquiry}', [ContactEnquiryController::class, 'destroy'])
            ->name('enquiries.destroy');


        // Business Reports

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports');

    });


/*
|--------------------------------------------------------------------------
| Database Connection Check
|--------------------------------------------------------------------------
*/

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


/*
|--------------------------------------------------------------------------
| Application Health Check
|--------------------------------------------------------------------------
*/

Route::get('/health-check', function () {

    return response()->json([
        'status' => 'Laravel is working',
        'php' => PHP_VERSION,
        'laravel' => app()->version(),
    ]);

});



/*
|--------------------------------------------------------------------------
| Temporary Admin PIN Setup
|--------------------------------------------------------------------------
| Remove these routes after successful PIN initialization.
|--------------------------------------------------------------------------
*/

Route::get('/secure-admin-setup', function (Request $request) {

    $secret = (string) (
        config('services.admin_setup_secret')
        ?: getenv('ADMIN_SETUP_SECRET')
        ?: ''
    );

    abort_unless(strlen($secret) >= 32, 404);

    $providedKey = (string) $request->query('key', '');

    // Verify setup secret from the private setup URL.
    if ($providedKey !== '') {

        abort_unless(
            hash_equals($secret, $providedKey),
            403,
            'Invalid setup authorization.'
        );

        session()->put('admin_setup_authorized', true);
        session()->regenerate();

        return redirect()->route('admin.setup');
    }

    // Allow access only to an authorized session.
    abort_unless(session('admin_setup_authorized'), 403);

    return view('admin-setup');

})->name('admin.setup');


Route::post('/secure-admin-setup', function (Request $request) {

    // Verify session authorization.
    abort_unless(session('admin_setup_authorized'), 403);

    // Validate ONLY the four-digit PIN.
    $validated = $request->validate([
        'pin' => ['required', 'digits:4'],
    ]);

    // Prevent accidental replacement of an existing account.
    if (DB::table('admin_accounts')->exists()) {
        session()->forget('admin_setup_authorized');

        abort(409, 'An administrator account already exists.');
    }

    try {

        DB::table('admin_accounts')->insert([
            'id' => 1,
            'name' => 'Divine Water Admin',
            'pin_hash' => Hash::make($validated['pin']),
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session()->forget('admin_setup_authorized');

        Log::info('Divine Water Admin PIN initialized successfully.');

        return response()->view('admin-setup-success');

    } catch (\Throwable $e) {

        Log::error('Admin PIN Setup Failed: ' . $e->getMessage());

        return response(
            'Admin PIN setup failed. Please check Render logs.',
            500
        );
    }

})->middleware('throttle:5,1')->name('admin.setup.submit');


Route::post('/secure-admin-setup', function (Request $request) {

    /*
    |--------------------------------------------------------------------------
    | Retrieve Setup Secret
    |--------------------------------------------------------------------------
    */

    $configuredSecret = (string) (
        config('services.admin_setup_secret')
        ?: getenv('ADMIN_SETUP_SECRET')
        ?: ''
    );

    $submittedSecret = (string) $request->input('secret', '');

    /*
    |--------------------------------------------------------------------------
    | Verify Setup Secret
    |--------------------------------------------------------------------------
    */

    if (
        strlen($configuredSecret) < 32 ||
        !hash_equals($configuredSecret, $submittedSecret)
    ) {

        Log::warning('Admin PIN setup rejected: secret verification failed.', [
            'configured' => strlen($configuredSecret) >= 32,
            'configured_length' => strlen($configuredSecret),
            'submitted_length' => strlen($submittedSecret),
        ]);

        abort(403, 'Invalid admin setup secret.');

    }


    /*
    |--------------------------------------------------------------------------
    | Validate Admin PIN
    |--------------------------------------------------------------------------
    */

    $validated = $request->validate([
        'pin' => ['required', 'digits:4'],
    ]);


    /*
    |--------------------------------------------------------------------------
    | Generate Secure Admin PIN
    |--------------------------------------------------------------------------
    */

    try {

        DB::table('admin_accounts')->updateOrInsert(

            ['id' => 1],

            [
                'name' => 'Divine Water Admin',
                'pin_hash' => Hash::make($validated['pin']),
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]

        );

        Log::info('Divine Water Admin PIN successfully initialized.');

        return response()->view('admin-setup-success');

    } catch (\Throwable $e) {

        Log::error('Admin PIN Setup Failed: ' . $e->getMessage());

        return response(
            'Admin PIN setup failed. Please check Render logs.',
            500
        );

    }

})
    ->middleware('throttle:5,1')
    ->name('admin.setup.submit');
