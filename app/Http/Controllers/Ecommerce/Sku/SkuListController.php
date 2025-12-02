<?php

namespace App\Http\Controllers\Ecommerce\Sku;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\SkuList;
use Illuminate\Http\Request;

class SkuListController extends Controller
{

    public function getLists()
    {
        return SkuList::all();
    }

    public function saveLists(Request $request)
    {
        $data = $request->input('data');

        foreach ($data as $segment) {
            if (!isset($segment['segment_name'], $segment['segment_type'], $segment['values'])) {
                return response()->json(['error' => 'Segmento incompleto.'], 422);
            }

            SkuList::updateOrCreate(
                [
                    'segment_name' => $segment['segment_name'],
                    'segment_type' => $segment['segment_type']
                ],
                [
                    'values_json' => $segment['values']
                ]
            );
        }

        return response()->json(['status' => 'success']);
    }
}
