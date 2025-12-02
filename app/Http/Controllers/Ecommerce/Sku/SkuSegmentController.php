<?php

namespace App\Http\Controllers\Ecommerce\Sku;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\SkuList;
use App\Models\Ecommerce\SkuSegment;
use App\Models\Ecommerce\SkuSeparator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SkuSegmentController extends Controller
{

    public function getSegments(Request $request)
    {
        $type = $request->query('type');

        // Se il parametro "type" è presente, filtriamo per tipo
        if ($type) {
            return SkuSegment::where('type', $type)
                ->orderBy('sort_order')
                ->get();
        }

        // Altrimenti, restituiamo tutto
        return SkuSegment::orderBy('sort_order')->get();
    }


    public function saveAll(Request $request)
    {
        $validated = $request->validate([
            'segments' => 'required|array|min:1',

            'segments.*.type' => 'required|string|in:father,static_variant,dynamic_variant|max:25',
            'segments.*.name' => 'required|string|max:100',
            'segments.*.max_length' => 'required|integer|min:1|max:255',
            'segments.*.sort_order' => 'required|integer|min:0|max:255',
            'segments.*.separator' => 'nullable|string|max:5',
            'segments.*.is_required' => 'nullable|boolean',
            'segments.*.is_combinable' => 'nullable|boolean',
            'segments.*.has_list' => 'nullable|boolean',
            'segments.*.skip_if_single' => 'nullable|boolean',
            // 'segments.*.selected_for_preview' => 'nullable|boolean',
        ]);

        if (empty($validated['segments'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nessun segmento fornito.'
            ], 400);
        }

        // Recupera i segmenti esistenti per confrontare has_list
        $oldSegments = SkuSegment::all()->keyBy('name');

        // Elimina la struttura esistente
        SkuSegment::truncate();

        $namesToDeleteFromLists = [];

        // Salva i nuovi segmenti
        foreach ($validated['segments'] as $segment) {
            $name = $segment['name'];
            $hasList = $segment['has_list'] ?? true;

            $wasList = $oldSegments[$name]->has_list ?? null;

            // Se prima era una lista e ora non più → va eliminata
            if ($wasList === true && $hasList === false) {
                $namesToDeleteFromLists[] = $name;
            }

            SkuSegment::create([
                'type' => $segment['type'],
                'name' => $name,
                'max_length' => intval($segment['max_length']),
                'sort_order' => intval($segment['sort_order']),
                'is_required' => $segment['is_required'] ?? true,
                'separator' => $segment['separator'],
                'is_combinable' => $segment['is_combinable'] ?? false,
                'has_list' => $hasList,
                'skip_if_single' => $segment['skip_if_single'] ?? false,
                // 'selected_for_preview' => $segment['selected_for_preview'] ?? false,
            ]);
        }

        // Elimina le liste obsolete
        if (!empty($namesToDeleteFromLists)) {
            SkuList::whereIn('segment_name', $namesToDeleteFromLists)->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Struttura SKU salvata con successo.'
        ]);
    }



    public function saveAllOLD(Request $request)
    {
        $validated = $request->validate([
            'segments' => 'required|array|min:1',

            'segments.*.type' => 'required|string|in:father,static_variant,dynamic_variant|max:25',
            'segments.*.name' => 'required|string|max:100',

            // TINYINT UNSIGNED → range: 0–255
            'segments.*.max_length' => 'required|integer|min:1|max:255',
            'segments.*.sort_order' => 'required|integer|min:0|max:255',

            // VARCHAR(5), può essere NULL
            'segments.*.separator' => 'nullable|string|max:5',

            // TINYINT(1) → booleano
            'segments.*.is_required' => 'nullable|boolean',
            'segments.*.is_combinable' => 'nullable|boolean',
            'segments.*.has_list' => 'nullable|boolean',
            'segments.*.skip_if_single' => 'nullable|boolean',
            // 'segments.*.selected_for_preview' => 'nullable|boolean',
        ]);

        if (empty($validated['segments'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nessun segmento fornito.'
            ], 400);
        }

        // Cancella tutto prima di salvare
        SkuSegment::truncate();

        foreach ($validated['segments'] as $segment) {
            SkuSegment::create([
                'type' => $segment['type'],
                'name' => $segment['name'],
                'max_length' => intval($segment['max_length']),
                'sort_order' => intval($segment['sort_order']),
                'is_required' => $segment['is_required'] ?? true,
                'separator' => $segment['separator'],
                'is_combinable' => $segment['is_combinable'] ?? false,
                'has_list' => $segment['has_list'] ?? true,
                'skip_if_single' => $segment['skip_if_single'] ?? false,

                // 'selected_for_preview' => $segment['selected_for_preview'] ?? false, //Non salvato in db
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Struttura SKU salvata con successo.'
        ]);
    }


    public function checkExistence()
    {
        $exists = SkuSegment::exists();
        return response()->json(['exists' => $exists]);
    }

    public function getSeparators()
    {
        return SkuSeparator::select('char', 'translation_key')->get();
    }

    public function getSegmentsWithValues(Request $request)
    {
        $segments = SkuSegment::orderBy('sort_order')->get();
        $lists = SkuList::all()->keyBy(function ($item) {
            return $item->segment_name . '|' . $item->segment_type;
        });

        $grouped = $segments->map(function ($segment) use ($lists) {
            $key = $segment->name . '|' . $segment->type;

            $values = [];
            if ($segment->has_list) {
                $list = $lists->get($key);
                if ($list) {
                    try {
                        $decoded = $list->values_json;
                        $values = is_array($decoded) ? $decoded : [];
                    } catch (\Throwable $e) {
                        Log::error("Errore nel JSON per il segmento {$key}: " . $e->getMessage());
                    }
                } else {
                    Log::warning("Lista mancante per il segmento {$key}");
                }
            }

            return [
                'id' => $segment->id,
                'type' => $segment->type,
                'name' => $segment->name,
                'is_required' => (bool) $segment->is_required,
                'skip_if_single' => (bool) $segment->skip_if_single,
                'separator' => $segment->separator,
                'sort_order' => $segment->sort_order,
                'max_length' => $segment->max_length,
                'is_combinable' => (bool) $segment->is_combinable,
                'values' => $values,
            ];
        })->groupBy('type');

        return response()->json(['segments' => $grouped]);
    }
}
