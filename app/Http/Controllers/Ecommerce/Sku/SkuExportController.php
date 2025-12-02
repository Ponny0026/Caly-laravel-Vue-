<?php

namespace App\Http\Controllers\Ecommerce\Sku;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\SkuExportRegistry;
use Illuminate\Http\Request;
use App\Services\Ecommerce\ShopifyApiService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**==========================================================================================================
 * NOTA:
 * Shopify consente massimo 100 varianti per prodotto (piani standard).
 * Il controller seguente blocca la creazione se il limite viene superato.
 * 
 * ➤ Per disattivare questo limite (es. per merchant con Shopify Plus),
 *    commentare o rimuovere la chiamata a `checkVariantLimit($product);`
 */
// ==========================================================================================================


class SkuExportController extends Controller
{
    /**
     * Riceve payload da frontend Vue e crea un nuovo prodotto in Shopify.
     * Effettua pulizia delle varianti non valide secondo regole Shopify.
     * Salva le varianti nel registro locale se la creazione va a buon fine.
     */
    public function createProduct(Request $request)
    {
        // Validazione payload ricevuto da frontend
        $payload = $request->validate([
            'product' => ['required', 'array'],
            'fatherSku' => ['nullable', 'string'],
        ]);

        $useGraphQL = $request->boolean('useGraphQL', true); // default true

        $product = $payload['product'];
        $fatherSku = $payload['fatherSku'] ?? null;

        Log::info('📦 PAYLOAD Shopify ricevuto da Vue', $payload);

        // Filtro delle varianti già esportate
        $product = $this->filterAlreadyExportedSkus($product, $fatherSku);

        // Se non ci sono nuove varianti, blocca subito
        if (empty($product['variants'])) {
            return response()->json([
                'success' => false,
                'error' => 'Tutte le varianti sono già state esportate su Shopify',
            ], 409); // 409 = Conflict
        }

        // Controllo limite varianti
        if ($limitError = $this->checkVariantLimit($product)) {
            return $limitError;
        }

        try {
            // Pulizia payload secondo regole Shopify (es. rimozione opzioni con 1 solo valore)
            $product = $this->cleanShopifyPayload($product);

            Log::info('📦 PAYLOAD Shopify ripulito', $product);

            $shopify = app(ShopifyApiService::class);

            if ($useGraphQL) {
                return $this->handleGraphQLExport($product, $fatherSku);
            } else {

                // Chiamata al servizio Shopify per creazione prodotto
                $response = $shopify->createProduct($product);
            }


            // Log unificato (solo per REST, perché GraphQL ha già un return sopra)
            if ($response) {
                Log::info('✅ Risposta Shopify:', [
                    'status' => $response['status'],
                    'body' => $response['body'],
                ]);
            }


            // Se creazione avvenuta con successo e varianti presenti, salviamo nella tabella locale sku_export_registry
            if (
                $response['status'] === 201 &&
                isset($response['body']['product']['variants']) &&
                is_array($response['body']['product']['variants'])
            ) {
                $this->storeExportedVariants($response['body']['product'], $request->user()?->id ?? 'system', $fatherSku);
            }


            return response()->json([
                'success' => true,
                'shopify_product_id' => $response['body']['product']['id'] ?? null,
                'status' => $response['status'],
                'body' => $response['body'],
            ]);
        } catch (\Throwable $e) {
            // Log dell’errore in caso di eccezione imprevista
            Log::error('❌ Errore durante invio a Shopify: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'Errore durante invio a Shopify',
                'details' => $e->getMessage(),
            ], 500);
        }
    }


    /**
     * Filtra dal payload le varianti già presenti in sku_export_registry per lo stesso fatherSku.
     */
    private function filterAlreadyExportedSkus(array $product, ?string $fatherSku): array
    {
        if (!isset($product['variants']) || !is_array($product['variants'])) {
            return $product;
        }

        // Prendi solo gli SKU già esportati per lo stesso sku_father
        $alreadyExported = SkuExportRegistry::query()
            ->when($fatherSku, fn($q) => $q->where('sku_father', $fatherSku))
            ->pluck('sku')
            ->toArray();

        // Filtra le varianti nuove (non ancora esportate)
        $filteredVariants = array_filter($product['variants'], function ($variant) use ($alreadyExported) {
            return !in_array($variant['sku'] ?? '', $alreadyExported);
        });

        $product['variants'] = array_values($filteredVariants); // reindicizza array

        return $product;
    }


    /**
     * Controlla che il numero di varianti non superi il limite consentito da Shopify.
     * Restituisce una response se il limite è superato, altrimenti null.
     */
    private function checkVariantLimit(array $product): ?\Illuminate\Http\JsonResponse
    {
        $variantLimit = 100;
        $enforceLimit = true; // oppure spostarlo in config/env

        $variantCount = count($product['variants'] ?? []);

        if ($enforceLimit && $variantCount > $variantLimit) {
            return response()->json([
                'success' => false,
                'error' => "Il numero di varianti ($variantCount) supera il limite Shopify di $variantLimit. Operazione bloccata.",
                'code' => 'VARIANT_LIMIT_EXCEEDED'
            ], 422);
        }

        return null;
    }


    /**
     * Pulisce il payload prodotto rimuovendo le optionX con un solo valore
     * (Shopify non le accetta come vere varianti).
     * Riallinea le varianti mantenendo coerenza su option1, option2, ecc.
     */
    private function cleanShopifyPayload(array $product): array
    {
        if (!isset($product['variants']) || !is_array($product['variants'])) {
            return $product;
        }

        // Analizza utilizzo delle optionX nelle varianti
        $optionUsage = [];
        foreach ($product['variants'] as $variant) {
            foreach ($variant as $key => $value) {
                if (str_starts_with($key, 'option') && $value !== null && $value !== '') {
                    $index = (int) str_replace('option', '', $key);
                    $optionUsage[$index] = $optionUsage[$index] ?? [];
                    $optionUsage[$index][$value] = true;
                }
            }
        }

        // Conserva solo le opzioni usate in almeno 2 varianti
        $keptIndexes = [];
        foreach ($optionUsage as $idx => $values) {
            if (count($values) > 1) {
                $keptIndexes[] = $idx;
            }
        }

        // Ricostruisce la sezione `options[]` del payload
        $newOptions = [];
        foreach ($keptIndexes as $newIdx => $oldIdx) {
            if (isset($product['options'][$oldIdx - 1])) {
                $newOptions[$newIdx + 1] = $product['options'][$oldIdx - 1];
            }
        }

        $product['options'] = array_values($newOptions);

        // Ricostruisce ciascuna variante mantenendo solo le optionX valide
        foreach ($product['variants'] as &$variant) {
            $newVariant = [
                'price' => $variant['price'] ?? '0.00',
                'sku' => $variant['sku'] ?? '',
            ];

            foreach ($keptIndexes as $newIdx => $oldIdx) {
                $key = 'option' . $oldIdx;
                if (isset($variant[$key])) {
                    $newVariant['option' . ($newIdx + 1)] = $variant[$key];
                }
            }

            $variant = $newVariant;
        }

        return $product;
    }


    private function getOptionNameFromIndex(string $optionKey, array $options): string
    {
        if (preg_match('/option(\d+)/', $optionKey, $match)) {
            $index = intval($match[1]) - 1;
            return $options[$index]['name'] ?? $optionKey;
        }
        return $optionKey;
    }


    /**
     * Gestisce l'esportazione su Shopify tramite GraphQL.
     *
     * @param array $product   Payload prodotto da frontend
     * @param string|null $fatherSku SKU padre del prodotto
     * @return \Illuminate\Http\JsonResponse
     */
    private function handleGraphQLExport(array $product, ?string $fatherSku): \Illuminate\Http\JsonResponse
    {
        $shopify = app(ShopifyApiService::class);

        // STEP 1 - crea prodotto vuoto (bozza)
        $createRes = $shopify->createProductViaGraphQL(
            $product['title'] ?? 'Prodotto',
            $product['product_type'] ?? 'Gioielli',
            explode(',', $product['tags'] ?? '')
        );

        $productGid = $createRes['body']['data']['productCreate']['product']['id'] ?? null;
        if (!$productGid) {
            return response()->json([
                'success' => false,
                'error' => 'Errore creazione prodotto su Shopify',
                'details' => $createRes['body']['data']['productCreate']['userErrors'] ?? [],
            ], 500);
        }

        // STEP 2 - definisci opzioni
        $optionsPayload = $product['options'] ?? [];
        $shopify->productOptionsCreate($productGid, $optionsPayload);

        // STEP 3 - crea varianti
        $variants = collect($product['variants'] ?? [])->map(fn($v) => [
            'sku' => $v['sku'],
            'price' => $v['price'] ?? '0.00',
            'options' => collect($v)
                ->filter(fn($val, $key) => str_starts_with($key, 'option'))
                ->map(fn($val, $k) => [
                    'name' => $val,
                    'optionName' => $this->getOptionNameFromIndex($k, $optionsPayload)
                ])
                ->values()
                ->all()
        ])->all();

        $shopify->productVariantsBulkCreate($productGid, $variants);

        $variantRes = $shopify->getProductVariants($productGid);

        // Recupera ID reali delle varianti
        $shopifyVariants = collect($variantRes['body']['data']['product']['variants']['edges'] ?? [])
            ->pluck('node')
            ->map(fn($v) => [
                'sku' => $v['sku'],
                'id' => $v['id']
            ])
            ->values()
            ->all();

        $this->storeExportedVariants([
            'id' => $productGid,
            'variants' => $shopifyVariants,
        ], Auth::user()?->id ?? 'system', $fatherSku);



        // STEP 4 - salva metafields
        $metafields = [
            ['namespace' => 'custom', 'key' => 'father', 'value' => $fatherSku, 'type' => 'single_line_text_field'],
            ['namespace' => 'custom', 'key' => 'descriptive_name', 'value' => $product['title'] ?? '', 'type' => 'single_line_text_field'],
        ];
        $shopify->setMetafields($productGid, $metafields);

        // LOG finale
        Log::info('✅ Prodotto creato via GraphQL su Shopify', [
            'product_gid' => $productGid,
            'title' => $product['title'] ?? '',
            'sku_father' => $fatherSku,
        ]);

        return response()->json([
            'success' => true,
            'shopify_product_id' => $productGid,
            'status' => 200,
        ]);
    }


    /**
     * Salva nel registro locale tutte le varianti effettivamente esportate su Shopify.
     * Questo consente tracciamento e successiva sincronizzazione con Mago.
     */
    private function storeExportedVariants(array $shopifyProduct, string $user, ?string $fatherSku)
    {
        // $productId = $shopifyProduct['id'] ?? null;
        $productId = $this->extractShopifyNumericId($shopifyProduct['id'] ?? null);
        $variants = $shopifyProduct['variants'] ?? [];



        foreach ($variants as $variant) {
            SkuExportRegistry::create([
                'sku' => $variant['sku'] ?? '',
                'sku_father' => $fatherSku,
                'id_product' => $productId,
                // 'id_variant' => $variant['id'] ?? null,
                'id_variant' => $this->extractShopifyNumericId($variant['id'] ?? null),
                'sent_to_mago' => 0,
                'user_add' => $user,
            ]);
        }
    }


    private function extractShopifyNumericId($id): ?string
    {
        if (is_numeric($id)) {
            return $id;
        }

        if (is_string($id) && str_contains($id, '/')) {
            $parts = explode('/', $id);
            return end($parts);
        }

        return $id;
    }
}
