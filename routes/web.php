<?php
// routes/web.php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WarpManController;
use App\Http\Controllers\LoomManController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\WarpController;
use App\Http\Controllers\WeftEntryController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeftAdjustmentController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WeftInventoryController;
use App\Http\Controllers\WarpConeStockController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== PUBLIC ROUTES ====================
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ==================== PROTECTED ROUTES ====================
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==================== MASTER ROUTES ====================
    Route::resource('warp-men', WarpManController::class);
    Route::resource('loom-men', LoomManController::class);
    Route::resource('designs',  DesignController::class);

    // Warp Men modals
    Route::get('/warp-men/{id}/edit-data', [WarpManController::class, 'editData'])->name('warp-men.edit-data');
    Route::get('/warp-men/{id}/view',      [WarpManController::class, 'viewModal'])->name('warp-men.view');
    Route::post('/warp-men/quick-store',   [WarpManController::class, 'quickStore'])->name('warp-men.quick-store');

    // Loom Men modals
    Route::get('/loom-men/{id}/edit-data', [LoomManController::class, 'editData'])->name('loom-men.edit-data');
    Route::get('/loom-men/{id}/view',      [LoomManController::class, 'viewModal'])->name('loom-men.view');
    Route::post('/loom-men/quick-store',   [LoomManController::class, 'quickStore'])->name('loom-men.quick-store');

    // Design modals
    Route::get('/designs/{id}/edit-data', [DesignController::class, 'editData'])->name('designs.edit-data');
    Route::get('/designs/{id}/view',      [DesignController::class, 'viewModal'])->name('designs.view');
    Route::post('/designs/quick-store',   [DesignController::class, 'quickStore'])->name('designs.quick-store');

    // ==================== WARP ROUTES ====================
    Route::get('/warps/{id}/edit-data',         [WarpController::class, 'editData'])->name('warps.edit-data');
    Route::get('/warps/{id}/view',              [WarpController::class, 'viewModal'])->name('warps.view');
    Route::get('/warps/{id}/weft-create',       [WarpController::class, 'weftCreate'])->name('warps.weft-create');
    Route::post('/warps/{id}/weft-store',       [WarpController::class, 'weftStore'])->name('warps.weft-store');
    Route::get('/warps/{id}/close-modal',       [WarpController::class, 'closeModal'])->name('warps.close-modal');
    Route::post('/warps/{id}/complete',         [WarpController::class, 'markComplete'])->name('warps.complete');
    Route::get('/warps/{id}/assign-loom-modal', [WarpController::class, 'assignLoomModal'])->name('warps.assign-loom-modal');
    Route::post('/warps/{id}/assign-loom',      [WarpController::class, 'assignLoom'])->name('warps.assign-loom');
    Route::resource('warps', WarpController::class);

    // Weft Adjustment
    Route::get('/weft/adjustment/{warpId}/create', [WeftAdjustmentController::class, 'create'])->name('weft.adjustment.create');
    Route::post('/weft/adjustment/store',          [WeftAdjustmentController::class, 'store'])->name('weft.adjustment.store');

    // ==================== PRODUCTION ROUTES ====================
    Route::prefix('productions')->name('productions.')->group(function () {
        Route::get('/bulk-create',              [ProductionController::class, 'bulkCreate'])->name('bulk-create');
        Route::post('/bulk',                    [ProductionController::class, 'bulkStore'])->name('bulk-store');
        Route::get('/quick-modal',              [ProductionController::class, 'quickModal'])->name('quick-modal');
        Route::post('/bulk-store-ajax',         [ProductionController::class, 'bulkStoreAjax'])->name('bulk-store-ajax');
        Route::get('/warps-for-loom/{loomManId}', [ProductionController::class, 'warpsForLoom'])->name('warps-for-loom');
    });

    Route::get('/productions',                 [ProductionController::class, 'index'])->name('productions.index');
    Route::get('/productions/create',          [ProductionController::class, 'create'])->name('productions.create');
    Route::post('/productions',                [ProductionController::class, 'store'])->name('productions.store');
    Route::get('/productions/{production}',    [ProductionController::class, 'show'])->name('productions.show');
    Route::get('/productions/{production}/edit', [ProductionController::class, 'edit'])->name('productions.edit');
    Route::put('/productions/{production}',    [ProductionController::class, 'update'])->name('productions.update');
    Route::delete('/productions/{production}', [ProductionController::class, 'destroy'])->name('productions.destroy');
    Route::get('/productions/{id}/details',    [ProductionController::class, 'details'])->name('productions.details');
    Route::get('/productions/{id}/edit-data',  [ProductionController::class, 'editData'])->name('productions.edit-data');

    // ==================== SUPPLIER ROUTES ====================
    Route::get('/suppliers/{supplier}/edit-data', [SupplierController::class, 'editData'])->name('suppliers.edit-data');
    Route::get('/suppliers/list',                 [SupplierController::class, 'list'])->name('suppliers.list');
    Route::resource('suppliers', SupplierController::class)->except(['create','edit','show']);

    // ==================== WEFT INVENTORY ROUTES ====================
    Route::prefix('weft-inventory')->name('weft-inventory.')->group(function () {
        Route::get('/',                        [WeftInventoryController::class, 'index'])->name('index');
        Route::post('/',                       [WeftInventoryController::class, 'store'])->name('store');
        Route::post('/purchase',               [WeftInventoryController::class, 'purchase'])->name('purchase');
        Route::get('/{weft}/purchases',        [WeftInventoryController::class, 'purchaseHistory'])->name('purchases');
        Route::get('/{weft}/edit-data',        [WeftInventoryController::class, 'editData'])->name('edit-data');
        Route::put('/{weft}',                  [WeftInventoryController::class, 'update'])->name('update');
    });

    // ==================== WARP CONE STOCK ROUTES ====================
    Route::prefix('warp-cone-stock')->name('cone-stock.')->group(function () {
        Route::get('/',          [WarpConeStockController::class, 'index'])->name('index');
        Route::post('/stock-in', [WarpConeStockController::class, 'stockIn'])->name('stock-in');
        Route::post('/issue',    [WarpConeStockController::class, 'issue'])->name('issue');
    });

    // ==================== USER ROUTES ====================
    Route::resource('users', UserController::class);

    // ==================== REPORT ROUTES ====================
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/warp',          [ReportController::class, 'warpReport'])->name('warp');
        Route::get('/loom',          [ReportController::class, 'loomReport'])->name('loom');
        Route::get('/production',    [ReportController::class, 'productionReport'])->name('production');
        Route::get('/download/{type}', [ReportController::class, 'downloadReport'])->name('download');
    });

});

// ==================== SETUP / DEV ROUTES ====================

// Reset all user passwords — uses DB::table() to bypass Eloquent hashed cast entirely.
Route::get('/setup-admin', function () {

    $newPassword = 'Admin@1234';
    $hash        = \Illuminate\Support\Facades\Hash::make($newPassword);

    // DB::table() skips all Eloquent model casts — the raw bcrypt string is stored directly.
    $count = \Illuminate\Support\Facades\DB::table('users')->update([
        'password'   => $hash,
        'updated_at' => now(),
    ]);

    $users = \Illuminate\Support\Facades\DB::table('users')->select('name', 'email', 'role')->get();

    $rows = '';
    foreach ($users as $u) {
        $check = \Illuminate\Support\Facades\Hash::check($newPassword, $u->password ?? '');
        $tick  = $check ? '✓' : '✗';
        $color = $check ? '#28a745' : '#dc3545';
        $rows .= "<tr>
            <td style='padding:8px 16px;border-bottom:1px solid #eee'>{$u->name}</td>
            <td style='padding:8px 16px;border-bottom:1px solid #eee'>{$u->email}</td>
            <td style='padding:8px 16px;border-bottom:1px solid #eee;color:#6c757d'>{$u->role}</td>
            <td style='padding:8px 16px;border-bottom:1px solid #eee;color:{$color};font-weight:bold'>{$tick}</td>
        </tr>";
    }

    return response("<!DOCTYPE html><html><body style='font-family:sans-serif;max-width:640px;margin:60px auto'>
        <h2 style='color:#28a745'>Passwords Reset ({$count} users)</h2>
        <p>All accounts now use: <b><code>{$newPassword}</code></b></p>
        <table style='width:100%;border-collapse:collapse;margin:16px 0'>
            <tr style='background:#f8f9fa'>
                <th style='padding:8px 16px;text-align:left'>Name</th>
                <th style='padding:8px 16px;text-align:left'>Email</th>
                <th style='padding:8px 16px;text-align:left'>Role</th>
                <th style='padding:8px 16px;text-align:left'>Hash OK?</th>
            </tr>
            {$rows}
        </table>
        <p style='color:#6c757d;font-size:0.9rem'>All rows showing ✓ means the password is verified and login will work.</p>
        <a href='/login' style='display:inline-block;margin-top:12px;padding:10px 24px;background:#007bff;color:#fff;border-radius:6px;text-decoration:none'>Go to Login</a>
    </body></html>");
});

// Run pending migrations via browser (for remote DB where local artisan can't connect).
// Visit /run-migrations once after deploying new migration files.
Route::get('/run-migrations', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $output = \Illuminate\Support\Facades\Artisan::output();
        return response("<!DOCTYPE html><html><body style='font-family:monospace;max-width:700px;margin:40px auto;white-space:pre-wrap'>
<h3>✓ Migrations ran successfully</h3>
<pre style='background:#f4f4f4;padding:16px;border-radius:8px'>{$output}</pre>
<a href='/dashboard' style='display:inline-block;margin-top:12px;padding:10px 20px;background:#6366f1;color:#fff;border-radius:6px;text-decoration:none'>Go to Dashboard</a>
</body></html>");
    } catch (\Exception $e) {
        return response("<pre style='color:red'>Migration failed:\n{$e->getMessage()}</pre>", 500);
    }
});

// Debug: verify a single user's credentials without actually logging in.
// Usage: /check-login?email=superadmin@venkattex.com&password=Admin@1234
Route::get('/check-login', function (\Illuminate\Http\Request $request) {
    $email    = $request->query('email', '');
    $password = $request->query('password', '');

    if (!$email || !$password) {
        return "Usage: /check-login?email=superadmin@venkattex.com&password=Admin@1234";
    }

    $user = \Illuminate\Support\Facades\DB::table('users')->where('email', $email)->first();

    if (!$user) {
        return "<b style='color:red'>No user found with email: {$email}</b><br>
            Available emails: " .
            implode(', ', \Illuminate\Support\Facades\DB::table('users')->pluck('email')->toArray());
    }

    $ok    = \Illuminate\Support\Facades\Hash::check($password, $user->password);
    $color = $ok ? 'green' : 'red';
    $label = $ok ? 'MATCH — login will work' : 'NO MATCH — run /setup-admin first';

    return "<pre>Email:  {$user->email}
Role:   {$user->role}
Hash:   " . substr($user->password, 0, 35) . "...
Check:  <b style='color:{$color}'>{$label}</b></pre>
" . ($ok ? "<a href='/login'>Go to Login</a>" : "<a href='/setup-admin'>Reset Passwords</a>");
});
