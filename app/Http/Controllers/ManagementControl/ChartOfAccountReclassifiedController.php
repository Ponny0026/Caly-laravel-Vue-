<?php

/*
 * file: /app/Http/Controllers/ManagementControl/ChartOfAccountReclassifiedController.php
 */

namespace App\Http\Controllers\ManagementControl;

use App\Models\Module;
use App\Models\ModuleRow;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ChartOfAccountReclassifiedController extends Controller
{
    
    /**
     * richiama la view del riclassificatore
     */
    public function chartOfAccountReclassifiedManagement()
    {
        return view('ManagementControl.chartOfAccountReclassified.index');
    }
    
    
    /**
     * verifica la presenza delle tabelle necessarie alla gestione
     * @return array
     */
    public function checkTablesExists(): array
    {
        $tablesExists = true;
        
        $ar_tables = [
            "atk_ManagementControl_ChartOfAccounts",                // Tabella del piano dei conti originale
            "atk_ManagementControl_Ledgers",                        // Tabella di definizione Ledger e natura (come enumerativo)
            "atk_ManagementControl_enums",                          // Tabella di dettaglio degli enumerativi
            "atk_ManagementControl_ChartOfAccountConfiguration",    // Tabella di definizione della struttura dei mastrini
            "atk_ManagementControl_ChartOfAccountReclassification", // Tabella per conti riclassificati
            "atk_ManagementControl_ChartOfAccountsReclassifiedLabels", // Tabella delle etichette riclassificate
            "atk_ManagementControl_ChartOfAccountsReclassified",    // Tabella dei conti riclassificati
        ];
        
        $missingTables = [];
        
        foreach ($ar_tables as $table) {
            $chkTableExists = DB::getSchemaBuilder()->hasTable($table);
            if (!$chkTableExists) {
                $tablesExists = false;
                $missingTables[] = $table;
            }
        }
        
        // Log delle tabelle mancanti
        if (!$tablesExists) {
            \Log::error('Tabelle mancanti: ', $missingTables);
        }
        
        return [
            'status' => $tablesExists,
            'missingTables' => $missingTables,
        ];
    }

    public function ciao()
    {
        return ['message' => 'Ciao, tutto funziona!'];
    }


    /**
     * acquisizione piano dei conti ogirinale
     * @return unknown
     */
    /*
    public function getChartOfAccounts()
    {
        try {
             $data = DB::table('atk_ManagementControl_ChartOfAccounts as a')
                ->leftJoin('atk_ManagementControl_Ledgers as l', 'l.Ledger', '=', 'a.Ledger')
                ->leftJoin('atk_ManagementControl_enums as e', 'e.Enum', '=', 'l.Nature')
                ->select(
                    'a.*',
                    'l.Ledger',
                    'e.Description as LedgerDescription',
                    DB::raw("CONCAT('[', l.Ledger, '] ', COALESCE(e.Description, 'Descrizione non disponibile')) as LedgerView")
                    )
                    ->whereIn('l.Ledger', ['06', '07']) // Filtro da personalizzare
                    ->orderBy('a.Account')
                    ->get();
            
            return response()->json([
                'status' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            // In caso di errore, restituisci una risposta JSON con l'errore
            return response()->json([
                'status' => false,
                'message' => 'Errore nel recupero dei dati: ' . $e->getMessage(),
            ], 500);
        }
    }
    */
    
    /**
     * Acquisizione del piano dei conti originale, escludendo quelli già associati.
     *
     * @return JsonResponse
     */
    public function getChartOfAccounts(): JsonResponse
    {
        try {
            // Recupera gli account già associati
            $associatedAccounts = DB::table('atk_ManagementControl_ChartOfAccountReclassification')
            ->pluck('OriginalAccount')
            ->toArray();
            
            // Preleva i conti originali non associati
            $data = DB::table('atk_ManagementControl_ChartOfAccounts as a')
            ->leftJoin('atk_ManagementControl_Ledgers as l', 'l.Ledger', '=', 'a.Ledger')
            ->leftJoin('atk_ManagementControl_enums as e', 'e.Enum', '=', 'l.Nature')
            ->select(
                'a.*',
                'l.Ledger',
                'e.Description as LedgerDescription',
                DB::raw("CONCAT('[', l.Ledger, '] ', COALESCE(e.Description, 'Descrizione non disponibile')) as LedgerView")
                )
                ->whereNotIn('a.Account', $associatedAccounts) // Escludi i conti già associati
                ->whereIn('l.Ledger', ['06', '07']) // Filtro da personalizzare
                ->orderBy('a.Account')
                ->get();
                
                return response()->json([
                    'status' => true,
                    'data' => $data,
                ]);
        } catch (\Exception $e) {
            // Gestione errore
            return response()->json([
                'status' => false,
                'message' => 'Errore nel recupero dei dati: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    
    
    
    /**
     * acquisizione etichette delle sezioni per il riclassificato
     * @return JsonResponse
     */
    public function getReclassifiedLabels()
    {
        try {
            // Recupera le etichette ordinate per "Order"
            $labels = DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
            ->orderBy('Order', 'ASC')
            ->select('id', 'Name', 'Description', 'Ledger', 'Order') // Aggiunto Ledger
            ->get();
            
            return response()->json([
                'status' => true,
                'data' => $labels,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore nel recupero delle etichette: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    
    /**
     * Restituisce le sezioni (etichette) con i conti riclassificati associati.
     *
     * @return JsonResponse
     */
    public function getReclassifiedLabelsWithAccounts(): JsonResponse
    {
        try {
            // Recupera le etichette ordinate per "Order" includendo il LedgerDescription
            $labels = DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels as l')
                ->leftJoin('atk_ManagementControl_Ledgers as le', 'le.Ledger', '=', 'l.Ledger') // Join per il ledger
                ->leftJoin('atk_ManagementControl_enums as e', 'e.Enum', '=', 'le.Nature') // Join per la descrizione del ledger
                ->select(
                    'l.id',
                    'l.Name',
                    'l.Description',
                    'l.Ledger',
                    'l.Order',
                    DB::raw("CONCAT('[', le.Ledger, '] ', COALESCE(e.Description, 'Descrizione non disponibile')) as LedgerDescription")
                    )
                    ->orderBy('l.Order', 'ASC')
                    ->get();
    
            // Mappa ogni etichetta con i conti riclassificati associati
            $labelsWithAccounts = $labels->map(function ($label) {
                $accounts = DB::table('atk_ManagementControl_ChartOfAccountsReclassified as a')
                    ->leftJoin('atk_ManagementControl_Ledgers as l', 'l.Ledger', '=', 'a.Ledger')
                    ->leftJoin('atk_ManagementControl_enums as e', 'e.Enum', '=', 'l.Nature')
                    ->select(
                        'a.id',
                        'a.Account',
                        'a.Description',
                        'a.Ledger',
                        DB::raw("CONCAT('[', l.Ledger, '] ', COALESCE(e.Description, 'Descrizione non disponibile')) as LedgerDescription")
                    )
                    ->where('a.LabelId', $label->id)
                    ->orderBy('a.Account', 'ASC') // Ordinamento per Account
                    ->get();
                
                return array_merge((array)$label, ['Accounts' => $accounts]);
            });
    
            return response()->json([
                'status' => true,
                'data' => $labelsWithAccounts,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante il recupero dei dati: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    
    
    /**
     * acquisisce il numero di conti originali associati ad un conto riclassificato
     * @return JsonResponse
     */
    public function getAssociatedAccountsCount(): JsonResponse
    {
        try {
            $counts = DB::table('atk_ManagementControl_ChartOfAccountReclassification as acr')
            ->select('acr.ReclassifiedAccount', DB::raw('COUNT(acr.OriginalAccount) as count'))
            ->groupBy('acr.ReclassifiedAccount')
            ->get()
            ->pluck('count', 'ReclassifiedAccount'); // Trasforma il risultato in una struttura piatta
            
            return response()->json([
                'status' => true,
                'data' => $counts, // Ora il risultato sarà un array associativo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante il calcolo dei conti associati: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    

    
    
    
    /**
     * aggiorna l'ordinalemnto delle label (sezioni)
     * @param Request $request
     * @return JsonResponse
     */
    public function updateLabelOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:atk_ManagementControl_ChartOfAccountsReclassifiedLabels,id', 
            'new_order' => 'required|integer|min:1',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        try {
            // Aggiorna l'ordine dell'etichetta
            DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
            ->where('id', $request->id)
            ->update(['Order' => $request->new_order]);
            
            return response()->json([
                'status' => true,
                'message' => 'Ordine aggiornato con successo.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante l\'aggiornamento: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * riordina la specifica etichetta (sezione)
     * @param Request $request
     * @return JsonResponse
     */
    public function reorderLabels(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reorderedData' => 'required|array',
            'reorderedData.*.id' => 'required|integer|exists:atk_ManagementControl_ChartOfAccountsReclassifiedLabels,id',
            'reorderedData.*.newOrder' => 'required|integer|min:1',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        try {
            foreach ($request->reorderedData as $label) {
                DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
                ->where('id', $label['id'])
                ->update(['Order' => $label['newOrder']]);
            }
            
            return response()->json([
                'status' => true,
                'message' => 'Ordine aggiornato con successo.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante l\'aggiornamento: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * crea una nuova label (sezione)
     * @param Request $request
     * @return unknown
     *//*
    public function createLabel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:30|unique:atk_ManagementControl_ChartOfAccountsReclassifiedLabels,Name',
            'description' => 'nullable|string|max:200',
            'ledger' => 'required|string|max:16|exists:atk_ManagementControl_Ledgers,Ledger', // Nuova validazione
            'order' => 'required|integer|min:1',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        try {
            $id = DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')->insertGetId([
                'Name' => $request->name,
                'Description' => $request->description,
                'Ledger' => $request->ledger, // Salvataggio del Ledger
                'Order' => $request->order,
            ]);
            
            return response()->json([
                'status' => true,
                'id' => $id,
                'message' => 'Sezione creata con successo.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante la creazione della sezione: ' . $e->getMessage(),
            ], 500);
        }
    }*/
    /**
     * Crea una nuova label (sezione)
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createLabel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:30',
            'description' => 'nullable|string|max:200',
            'ledger' => [
                'required',
                'string',
                'max:16',
                'exists:atk_ManagementControl_Ledgers,Ledger',
                function ($attribute, $value, $fail) use ($request) {
                    $exists = DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
                    ->where('Name', $request->name)
                    ->where('Ledger', $value)
                    ->exists();
                    if ($exists) {
                        $fail('Esiste già una sezione con questo nome e lo stesso Ledger.');
                    }
                },
                ],
                'order' => 'required|integer|min:1',
                ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        try {
            $id = DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')->insertGetId([
                'Name' => $request->name,
                'Description' => $request->description,
                'Ledger' => $request->ledger,
                'Order' => $request->order,
            ]);
            
            return response()->json([
                'status' => true,
                'id' => $id,
                'message' => 'Sezione creata con successo.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante la creazione della sezione: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    
    /**
     * aggiorna la specifica label (sezione)
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     *//*
    public function updateLabel(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => "required|string|max:30|unique:atk_ManagementControl_ChartOfAccountsReclassifiedLabels,Name,{$id},id",
            'description' => 'nullable|string|max:200',
            ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        try {
            // Recupera l'etichetta esistente per il Ledger
            $label = DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
            ->select('Ledger')
            ->where('id', $id)
            ->first();
            
            if (!$label) {
                return response()->json([
                    'status' => false,
                    'message' => 'Etichetta non trovata.',
                ], 404);
            }            
            
            // Aggiorna la sezione nel database
            DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
            ->where('id', $id)
            ->update([
                'Name' => $request->name,
                'Description' => $request->description,
            ]);
            
            return response()->json([
                'status' => true,
                'message' => 'Sezione aggiornata con successo.',
                'ledger' => $label->Ledger, // Includi il Ledger nella risposta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante l\'aggiornamento: ' . $e->getMessage(),
            ], 500);
        }
    }*/
    public function updateLabel(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:30',
                function ($attribute, $value, $fail) use ($request, $id) {
                    $exists = DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
                    ->where('Name', $value)
                    ->where('Ledger', $request->ledger)
                    ->where('id', '!=', $id) // Escludiamo la riga attuale
                    ->exists();
                    if ($exists) {
                        $fail('Esiste già una sezione con questo nome e lo stesso Ledger.');
                    }
                },
                ],
                'description' => 'nullable|string|max:200',
                ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        try {
            // Recupera l'etichetta esistente per il Ledger
            $label = DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
            ->select('Ledger')
            ->where('id', $id)
            ->first();
            
            if (!$label) {
                return response()->json([
                    'status' => false,
                    'message' => 'Etichetta non trovata.',
                ], 404);
            }
            
            // Aggiorna la sezione nel database
            DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
            ->where('id', $id)
            ->update([
                'Name' => $request->name,
                'Description' => $request->description,
            ]);
            
            return response()->json([
                'status' => true,
                'message' => 'Sezione aggiornata con successo.',
                'ledger' => $label->Ledger,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante l\'aggiornamento: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Elimina una label (sezione) se non ha conti associati.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function deleteLabel($id)
    {
        try {
            // Verifica se ci sono conti associati
            $associatedAccounts = DB::table('atk_ManagementControl_ChartOfAccountsReclassified')
            ->where('LabelId', $id)
            ->count();
            
            if ($associatedAccounts > 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Non è possibile eliminare la sezione con conti associati.',
                ], 400);
            }
            
            // Elimina la sezione
            DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
            ->where('id', $id)
            ->delete();
            
            // Ricalcola i valori di 'Order' per le etichette rimanenti
            $labels = DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
            ->orderBy('Order', 'ASC')
            ->get();
            
            foreach ($labels as $index => $label) {
                DB::table('atk_ManagementControl_ChartOfAccountsReclassifiedLabels')
                ->where('id', $label->id)
                ->update(['Order' => $index + 1]);
            }
            
            return response()->json([
                'status' => true,
                'message' => 'Sezione eliminata con successo.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante l\'eliminazione: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    
    /**
     * Recupera tutti i Ledger disponibili con la descrizione collegata.
     *
     * @return JsonResponse
     */
    public function getAllLedgers(): JsonResponse
    {
        try {
            $ledgers = DB::table('atk_ManagementControl_Ledgers as l')
            ->leftJoin('atk_ManagementControl_enums as e', 'e.Enum', '=', 'l.Nature')
            ->select(
                'l.Ledger',
                DB::raw("CONCAT('[', l.Ledger, '] ', COALESCE(e.Description, 'Descrizione non disponibile')) as LedgerDescription")
                )
                ->whereIn('l.Ledger', ['06', '07']) // Filtro temporaneo per i ledger 06 e 07
                ->orderBy('l.Ledger', 'ASC')
                ->get();
                
                return response()->json([
                    'status' => true,
                    'data' => $ledgers,
                ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante il recupero dei Ledger: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    
    /**
     * Crea un nuovo conto riclassificato.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function createReclassifiedAccount(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'Account' => 'required|string|max:16|unique:atk_ManagementControl_ChartOfAccountsReclassified,Account',
            'Description' => 'required|string|max:64',
            'Ledger' => 'required|string|max:16|exists:atk_ManagementControl_Ledgers,Ledger',
            'LabelId' => 'required|integer|exists:atk_ManagementControl_ChartOfAccountsReclassifiedLabels,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        
        try {
            DB::table('atk_ManagementControl_ChartOfAccountsReclassified')->insert([
                'Account' => $request->Account,
                'Description' => $request->Description,
                'Ledger' => $request->Ledger,
                'LabelId' => $request->LabelId,
            ]);
            
            return response()->json([
                'status' => true,
                'message' => 'Conto riclassificato creato con successo.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante la creazione del conto: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    
    /**
     * Elimina un conto riclassificato.
     *
     * @param string $account
     * @return JsonResponse
     */
    public function deleteReclassifiedAccount(string $account): JsonResponse
    {
        try {
            // Verifica se il conto esiste
            $exists = DB::table('atk_ManagementControl_ChartOfAccountsReclassified')
                ->where('Account', $account)
                ->exists();
    
            if (!$exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'Il conto specificato non esiste.',
                ], 404);
            }
    
            // Elimina le associazioni dei conti originali dalla tabella di riclassificazione
            DB::table('atk_ManagementControl_ChartOfAccountReclassification')
                ->where('ReclassifiedAccount', $account)
                ->delete();
    
            // Elimina il conto riclassificato
            DB::table('atk_ManagementControl_ChartOfAccountsReclassified')
                ->where('Account', $account)
                ->delete();
    
            return response()->json([
                'status' => true,
                'message' => 'Conto eliminato con successo e tutte le associazioni sono state rimosse.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante l\'eliminazione: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Aggiorna un conto riclassificato
     * @param Request $request
     * @param int $account
     * @return JsonResponse
     */
    public function updateReclassifiedAccount(Request $request, $id)
    {
        \Log::info('Request ricevuta per update:', $request->all());
        \Log::info('ID ricevuto:', ['id' => $id]);
        
        // Validazione dei dati
        $validator = Validator::make($request->all(), [
            'Account' => 'required|string|max:16|unique:atk_ManagementControl_ChartOfAccountsReclassified,Account,' . $id . ',id',
            'Description' => 'required|string|max:64',
            'Ledger' => 'required|string|max:16|exists:atk_ManagementControl_Ledgers,Ledger',
            'LabelId' => 'required|integer|exists:atk_ManagementControl_ChartOfAccountsReclassifiedLabels,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            // Aggiorna il conto riclassificato
            DB::table('atk_ManagementControl_ChartOfAccountsReclassified')
            ->where('id', $id)
            ->update([
                'Account' => $request->Account,
                'Description' => $request->Description,
                'Ledger' => $request->Ledger,
                'LabelId' => $request->LabelId,
            ]);
            
            // Aggiorna l'associazione dei conti originali
            DB::table('atk_ManagementControl_ChartOfAccountReclassification')
            ->where('ReclassifiedAccount', function ($query) use ($id) {
                $query->select('Account')
                ->from('atk_ManagementControl_ChartOfAccountsReclassified')
                ->where('id', $id)
                ->limit(1);
            })
            ->update(['ReclassifiedAccount' => $request->Account]);
            
            return response()->json(['status' => true, 'message' => 'Conto aggiornato con successo.']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Recupera i conti originali associati a un conto riclassificato.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function getAssociatedAccounts($id): JsonResponse
    {
        try {
            // Verifica se il conto riclassificato esiste
            $reclassifiedAccount = DB::table('atk_ManagementControl_ChartOfAccountsReclassified')
            ->where('id', $id)
            ->first();
            
            if (!$reclassifiedAccount) {
                return response()->json([
                    'status' => false,
                    'message' => 'Conto riclassificato non trovato.',
                ], 404);
            }
            
            // Recupera i conti originali associati
            $associatedAccounts = DB::table('atk_ManagementControl_ChartOfAccountReclassification as cr')
            ->join('atk_ManagementControl_ChartOfAccounts as co', 'cr.OriginalAccount', '=', 'co.Account')
            ->leftJoin('atk_ManagementControl_Ledgers as l', 'co.Ledger', '=', 'l.Ledger')
            ->leftJoin('atk_ManagementControl_enums as e', 'l.Nature', '=', 'e.Enum')
            ->where('cr.ReclassifiedAccount', $reclassifiedAccount->Account)
            ->select(
                'co.Account',
                'co.Description',
                DB::raw("CONCAT('[', l.Ledger, '] ', COALESCE(e.Description, 'Descrizione non disponibile')) as LedgerDescription")
                )
                ->orderBy('co.Account') // Ordinamento per OriginalAccount
                ->get();
                
                return response()->json([
                    'status' => true,
                    'data' => $associatedAccounts,
                ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Errore durante il recupero dei conti associati: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * acquisisce l'elenco dei conri riclassificati per la form di associazione
     * @param Request $request
     * @return JsonResponse
     */
    public function getReclassifiedAccounts(Request $request)
    {
        // Validazione: assicuriamoci che il parametro labelId sia presente
        $labelId = $request->query('labelId');
        if (!$labelId) {
            return response()->json([
                'status' => false,
                'message' => 'Parametro labelId mancante.'
            ], 400);
        }
        
        // Recupera i conti riclassificati associati alla sezione (LabelId)
        $accounts = DB::table('atk_ManagementControl_ChartOfAccountsReclassified')
        ->where('LabelId', $labelId)
        ->orderBy('Account', 'asc')
        ->get();
        
        // Se non ci sono conti, restituisce errore
        if ($accounts->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Nessun conto riclassificato trovato per questa sezione.'
            ], 404);
        }
        
        return response()->json([
            'status' => true,
            'data' => $accounts
        ]);
    }
    

    /**
     * metodo di associazione conti originali a conto riclassificato
     * @param Request $request
     * @return JsonResponse
     */
    public function associateAccounts(Request $request)
    {
        try {
            // LOG DEL PAYLOAD
            \Log::info("🔹 Dati ricevuti per l'associazione:", $request->all());
            
            // Validazione
            $validatedData = $request->validate([
                'originalAccounts' => 'required|array',
                'reclassifiedAccount' => 'required|string',
            ]);
            
            foreach ($validatedData['originalAccounts'] as $account) {
                \Log::info("🔹 Associazione: $account → {$validatedData['reclassifiedAccount']}");
                
                DB::table('atk_ManagementControl_ChartOfAccountReclassification')->insert([
                    'OriginalAccount' => $account,
                    'ReclassifiedAccount' => $validatedData['reclassifiedAccount']
                ]);
            }
            
            return response()->json(['status' => true, 'message' => 'Associazione completata.']);
            
        } catch (\Exception $e) {
            \Log::error("❌ ERRORE: " . $e->getMessage());
            return response()->json(['status' => false, 'message' => 'Errore durante l\'associazione.'], 500);
        }
    }
    
    
    
    /**
     * Rimuove l'associazione tra un conto originale e un conto riclassificato
     */
    public function removeAssociation(Request $request)
    {
        $request->validate([
            'account' => 'required|string',
            'reclassifiedAccount' => 'required|string',
        ]);
        
        try {
            DB::table('atk_ManagementControl_ChartOfAccountReclassification')
            ->where('OriginalAccount', $request->account)
            ->where('ReclassifiedAccount', $request->reclassifiedAccount)
            ->delete();
            
            return response()->json(['message' => 'Associazione rimossa con successo.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Errore durante la rimozione.'], 500);
        }
    }
}
