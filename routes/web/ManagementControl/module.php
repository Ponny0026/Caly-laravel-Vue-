<?php

/*
 * file: /routes/web/ManagementControl/module.php
 */

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\WSTokenMiddleware;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use App\Http\Controllers\ManagementControl\ChartOfAccountReclassifiedController;
use App\Http\Middleware\EnsureTwoFactorIsVerified;


/*
Route::middleware(['auth'])->group(function () {
    Route::get('management-control/chart-of-account-reclassified', [ChartOfAccountReclassifiedController::class, 'index'])
    ->name('chartOfAccountReclassified.index');
});
*/



// Escludi Laravel dal gestire questa richiesta
/*Route::get('/management-control/report', function () {
    return response()->file(public_path('management-control/reclassification-report-test.php'));
});*/
  

Route::middleware(['auth', EnsureTwoFactorIsVerified::class])->prefix('management-control')->group(function () {
//Route::middleware([WSTokenMiddleware::class])->prefix('management-control')->group(function () {
    
    Route::get('/chart-of-account-reclassified', [ChartOfAccountReclassifiedController::class, 'chartOfAccountReclassifiedManagement'])->name('chartOfAccountReclassifiedManagement');
    Route::get('/chart-of-account-reclassified/checkTables', [ChartOfAccountReclassifiedController::class, 'checkTablesExists']);
    
    /*Route::get('/report', function () {
        return response()->file(public_path('management-control/reclassification-report-test.php'));
    });
    */

    Route::get('/report', function () {
        // Avvia il buffer di output Laravel-side
        ob_start();

        // Esegui il file
        include public_path('management-control/reclassification-report-test.php');

        // Recupera e restituisce l’output generato
        return response(ob_get_clean());
    });

});

    Route::get('/test-tables', [ChartOfAccountReclassifiedController::class, 'checkTablesExists']);
    
    
?>