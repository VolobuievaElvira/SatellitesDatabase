<?php
/*
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
}); 
*/

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    $stats = DB::table('dashboard_view')->first();
    $statuses = DB::table('status_view')->get();

    return view('dashboard', compact('stats','statuses'));
})->name('dashboard');

Route::get('/satellites', function () {
    $satellites = DB::table('satellites_view')->get();

    return view('satellites', compact('satellites'));
})->name('satellites');

Route::get('/satellites/status/{id}', function ($id) {
    $statusId = $id === 'null' ? null : (int) $id;
    $satellites = DB::select(
        'CALL FindByStatus(?)',
        [$statusId]
    );

    return view('satellites', compact('satellites'));
})->name('satellites.status');

Route::get('/satellites/{id}', function ($id) {
    $satellites = DB::select(
        'CALL FindByCountry(?)',
        [$id]
    );

    return view('satellites', compact('satellites'));
})->name('satellites.country');

Route::get('/countries', function () {
    $countries = DB::table('countries_view')->get();

    return view('countries', compact('countries'));
})->name('countries');

Route::get('/satellite/{norad}', function ($norad) {
    if (!ctype_digit($norad)) {
        abort(404);
    }
    
    $satellite = DB::select(
        'CALL FindSatelliteByNorad(?)',
        [$norad]
    );

    if (empty($satellite)) {
        abort(404);
    }

    $tle = DB::select(
        'CALL ShowTLE(?)',
        [$norad]
    );

    return view('satellite_details', [
        'satellite' => $satellite[0],
        'tle' => $tle
    ]);

})->name('satellite.details');

use App\Http\Controllers\AdminController;

Route::prefix('admin')->group(function () {

    Route::get('/', [AdminController::class, 'login'])
        ->name('admin.login');

    Route::post('/login', [AdminController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('admin.authenticate');

    Route::middleware(\App\Http\Middleware\AdminMiddleware::class)->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard');

        Route::post('/logout', [AdminController::class, 'logout'])
            ->name('admin.logout');

        Route::post('/satellite/add', [AdminController::class, 'addSatellite'])
            ->name('admin.satellite.add');

        Route::put('/satellite/{norad}', [AdminController::class, 'updateSatellite'])
            ->name('admin.satellite.update');

        Route::delete('/satellite/{norad}', [AdminController::class, 'deleteSatellite'])
            ->name('admin.satellite.delete');
    });
});