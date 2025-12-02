<?php 

/*
 * file: /routes/api/ManagementControl/api.php
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManagementControl\ChartOfAccountReclassifiedController;

// Gruppo di rotte per "management-control"
Route::prefix('management-control')->group(function () {

    // Rotta per ottenere i dati della tabella
    Route::get('chart-of-account-reclassified/data', [ChartOfAccountReclassifiedController::class, 'getChartOfAccounts'])
    ->name('chartOfAccountReclassified.getTableData');
    
    // Rotta per ottenere le etichette riclassificate
    Route::get('chart-of-account-reclassified/labels', [ChartOfAccountReclassifiedController::class, 'getReclassifiedLabels'])
    ->name('chartOfAccountReclassified.getLabels');
    
    // Rotta per aggiornare la posizione (order) di una etichetta riclassificata
    Route::post('chart-of-account-reclassified/labels/update-order', [ChartOfAccountReclassifiedController::class, 'updateLabelOrder'])
    ->name('chartOfAccountReclassified.updateLabelOrder');
    
    // Rotta per il riordino delle labels
    Route::post('chart-of-account-reclassified/labels/reorder', [ChartOfAccountReclassifiedController::class, 'reorderLabels'])
    ->name('chartOfAccountReclassified.reorderLabels');
    
    // Rotta per la creazione di una label
    Route::post('chart-of-account-reclassified/labels', [ChartOfAccountReclassifiedController::class, 'createLabel'])
    ->name('chartOfAccountReclassified.createLabel');
    
    // Rotta per la modifica di una label
    Route::put('chart-of-account-reclassified/labels/{id}', [ChartOfAccountReclassifiedController::class, 'updateLabel'])
    ->name('chartOfAccountReclassified.updateLabel');
    
    // Rotta per acquisire l'elenco delle label con i relativi dati Account associati
    Route::get('chart-of-account-reclassified/labels-with-accounts', [ChartOfAccountReclassifiedController::class, 'getReclassifiedLabelsWithAccounts'])
    ->name('chartOfAccountReclassified.labelsWithAccounts');
    
    // Rotta per l'eliminazione di una label
    Route::delete('chart-of-account-reclassified/labels/{id}', [ChartOfAccountReclassifiedController::class, 'deleteLabel'])
    ->name('chartOfAccountReclassified.deleteLabel');
    
    // Recupera tutti i Ledger
    Route::get('ledgers', [ChartOfAccountReclassifiedController::class, 'getAllLedgers'])
    ->name('chartOfAccountReclassified.getAllLedgers');
    
    // Crea un nuovo conto riclassificato
    Route::post('chart-of-account-reclassified/create', [ChartOfAccountReclassifiedController::class, 'createReclassifiedAccount'])
    ->name('chartOfAccountReclassified.createReclassifiedAccount');
    
    // Rotta per eliminare un conto riclassificato
    Route::delete('chart-of-account-reclassified/delete/{account}', [ChartOfAccountReclassifiedController::class, 'deleteReclassifiedAccount'])
    ->name('chartOfAccountReclassified.deleteReclassifiedAccount');
    
    // Rotta per aggiornare i dati di un conto riclassificato
    Route::put('chart-of-account-reclassified/update/{id}', [ChartOfAccountReclassifiedController::class, 'updateReclassifiedAccount'])
    ->name('chartOfAccountReclassified.update');
    
    // Rotta per ottenere i conti associati a un conto riclassificato
    Route::get('chart-of-account-reclassified/associated/{id}', [ChartOfAccountReclassifiedController::class, 'getAssociatedAccounts'])
    ->name('chartOfAccountReclassified.getAssociatedAccounts');
    
    // Rotta per ottenere il conteggio dei conti originali associati ai conti riclassificati
    Route::get('/chart-of-account-reclassified/associated-accounts-count', [ChartOfAccountReclassifiedController::class, 'getAssociatedAccountsCount'])
    ->name('chart-of-account-reclassified.associated-accounts-count');
    
    // Rotta per l'acquisizione dei conti riclassificati in base alla sezione per la form di associazione 
    Route::get('/chart-of-account-reclassified/accounts',
        [ChartOfAccountReclassifiedController::class, 'getReclassifiedAccounts']
        );
    
    // Rotta per la creazione di associazione conto originale/riclassificato
    Route::post('/chart-of-account-reclassified/associate', [ChartOfAccountReclassifiedController::class, 'associateAccounts']);
    
    // Rotta per la rimozione di un conto originale da uno riclassificato
    Route::delete('/chart-of-account-reclassified/remove-association', [ChartOfAccountReclassifiedController::class, 'removeAssociation']);
    
    
});

