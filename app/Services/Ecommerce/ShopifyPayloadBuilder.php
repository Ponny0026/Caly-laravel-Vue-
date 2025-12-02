<?php

namespace App\Services\Ecommerce;

use App\Models\Ecommerce\SkuSegment;
use App\Models\Ecommerce\SkuList;
use Illuminate\Support\Facades\Log;

class ShopifyPayloadBuilder
{
  public static function buildProductPayload(string $fatherSku, array $variants): array
  {

    Log::info("DEBUG parametri ricevuti in buildProductPayload", [
      'fatherSku' => $fatherSku,
      'variants' => $variants,
    ]);

    $title = "Prodotto $fatherSku";

    $segments = SkuSegment::orderBy('sort_order')->get();

    $segmentLists = SkuList::all()->mapToGroups(function ($list) {
      $items = is_string($list->values_json) ? json_decode($list->values_json, true) : $list->values_json;
      return [
        $list->segment_name => collect($items)->mapWithKeys(fn($i) => [$i['code'] => $i['description']])
      ];
    });

    $optionMap = [];
    $optionNames = [];
    $variantData = [];

    foreach ($variants as $v) {
      $variantEntry = [
        'sku' => $v['sku'],
        'price' => $v['price'] ?? '0.00',
      ];

      $labelBySegment = [];

      foreach ($v as $field => $value) {
        if (preg_match('/^option(\d+)$/', $field)) {
          foreach ($segments as $segment) {
            $map = $segmentLists[$segment->name] ?? null;
            if ($map && isset($map[$value])) {
              $labelBySegment[$segment->name] = $map[$value];
              $optionMap[$segment->name][] = $map[$value];
              break;
            }
          }
        }
      }



      $variantEntry['_raw_labels'] = $labelBySegment;
      $variantData[] = $variantEntry;
    }

    $optionList = [];
    foreach ($segments as $segment) {
      $map = $segmentLists[$segment->name] ?? null;
      if ($map && isset($map[$value])) {
        $labelBySegment[$segment->name] = $map[$value];
        $optionMap[$segment->name][] = $map[$value];
        break;
      }
    }


    foreach ($variantData as &$entry) {
      foreach ($optionNames as $i => $segmentName) {
        $entry["option" . ($i + 1)] = $entry['_raw_labels'][$segmentName] ?? null;
      }
      unset($entry['_raw_labels']);
    }

    Log::info("PAYLOAD FINALE PER SHOPIFY", [
      'payload' => [
        'title' => $title,
        'options' => $optionList,
        'variants' => $variantData,
      ]
    ]);



    return [
      'product' => [
        'title' => $title,
        'body_html' => $title,
        'status' => 'draft',
        'options' => array_map(fn($opt) => [
          'name' => $opt['name'],
          'values' => $opt['values']
        ], $optionList),
        'variants' => $variantData,
      ]
    ];
  }
}
