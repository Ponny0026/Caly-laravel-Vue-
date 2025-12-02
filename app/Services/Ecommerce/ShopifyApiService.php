<?php

namespace App\Services\Ecommerce;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ShopifyApiService
{
    protected string $shopUrl;
    protected string $accessToken;

    public function __construct()
    {
        $this->shopUrl = config('services.shopify.shop_url');
        $this->accessToken = config('services.shopify.access_token');
    }

    /**
     * esegue una chiamata GraphQL verso Shopify per verificare se lo specifico SKU (variante) è già presente in Shopify o meno
     * !! IMPORTANTE - questa chiamata non funziona con SKU parziali ma esegue il controllo sullo SKU intero
     *
     * @param string $sku
     * @return boolean
     */
    public function checkVariantInShopify(string $sku): bool
    {
        $query = <<<GQL
        {
            productVariants(first: 1, query: "sku:$sku") {
                edges {
                    node {
                        id
                        product {
                            id
                        }
                    }
                }
            }
        }
        GQL;

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'X-Shopify-Access-Token' => $this->accessToken,
            ])->post("https://{$this->shopUrl}/admin/api/2025-04/graphql.json", [
                'query' => $query,
            ]);

            if ($response->failed()) {
                Log::error('Shopify API error', ['response' => $response->body()]);
                return false;
            }

            $data = $response->json();
            return !empty($data['data']['productVariants']['edges']);
        } catch (\Throwable $e) {
            Log::error('Exception in Shopify checkVariantInShopify', ['exception' => $e]);
            return false;
        }
    }


    /*
    public function createProduct(array $productData): array
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'X-Shopify-Access-Token' => $this->accessToken,
            ])->post("https://{$this->shopUrl}/admin/api/2025-04/products.json", [
                'product' => $productData,
            ]);

            if ($response->failed()) {
                Log::error('Shopify createProduct failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'error' => $response->json()
                ];
            }

            return [
                'success' => true,
                'product' => $response->json()['product']
            ];
        } catch (\Throwable $e) {
            Log::error('Exception in Shopify createProduct', ['exception' => $e]);

            return [
                'success' => false,
                'status' => 500,
                'error' => $e->getMessage()
            ];
        }
    }
*/
    /**
     * avvia la generazione di un nuovo prodotto in shopify via API
     *
     * @param array $product
     * @return array
     */
    public function createProduct(array $product): array
    {
        $shopUrl = config('services.shopify.shop_url');
        $accessToken = config('services.shopify.access_token');

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
            'Content-Type' => 'application/json',
        ])->post("https://{$shopUrl}/admin/api/2025-04/products.json", [
            'product' => $product,
        ]);

        return [
            'status' => $response->status(),
            'body' => $response->json(),
        ];
    }



    /**
     * Crea un prodotto vuoto su Shopify via GraphQL (senza varianti).
     *
     * @param string $title        Titolo del prodotto
     * @param string $productType  Tipo prodotto (es: "Gioielli")
     * @param array  $tags         Tag da associare
     * @return array               Risposta con 'status' e 'body'
     */
    public function createProductViaGraphQL(string $title, string $productType = 'Gioielli', array $tags = []): array
    {
        $query = <<<GQL
        mutation {
        productCreate(input: {
            title: "$title",
            status: DRAFT,
            productType: "$productType",
            tags: [{$this->formatTagsForGraphQL($tags)}]
        }) {
            product {
            id
            title
            status
            }
            userErrors {
            field
            message
            }
        }
        }
        GQL;

        // Esegue la chiamata usando l'helper centralizzato per tutte le GraphQL
        return $this->sendGraphQLQuery($query);
    }


    /**
     * Aggiunge opzioni (es. Materiale, Lettera) a un prodotto Shopify via GraphQL.
     *
     * @param string $productGid  GID del prodotto (es. gid://shopify/Product/123...)
     * @param array  $options     Opzioni con nome e valori
     * @return array              Risposta con 'status' e 'body'
     */
    public function productOptionsCreate(string $productGid, array $options): array
    {
        $optionsString = collect($options)->map(function ($opt) {
            $valuesStr = collect($opt['values'])->map(fn($v) => '{ name: "' . addslashes($v) . '" }')->implode(', ');
            return '{ name: "' . addslashes($opt['name']) . '", values: [' . $valuesStr . '] }';
        })->implode(', ');

        $query = <<<GQL
        mutation {
        productOptionsCreate(
            productId: "$productGid",
            options: [ $optionsString ]
        ) {
            product {
            id
            options {
                id
                name
                values
            }
            }
            userErrors {
            field
            message
            }
        }
        }
        GQL;

        return $this->sendGraphQLQuery($query);
    }


    /**
     * Aggiunge varianti a un prodotto esistente via GraphQL.
     *
     * @param string $productGid  GID del prodotto
     * @param array  $variants    Lista varianti con prezzo, SKU e opzioni
     * @return array              Risposta con 'status' e 'body'
     */
    public function productVariantsBulkCreate(string $productGid, array $variants): array
    {
        $variantsString = collect($variants)->map(function ($variant) {
            $optionValuesStr = collect($variant['options'])->map(
                fn($opt) =>
                '{ name: "' . addslashes($opt['name']) . '", optionName: "' . addslashes($opt['optionName']) . '" }'
            )->implode(', ');

            return <<<V
            {
            price: "{$variant['price']}",
            inventoryItem: { sku: "{$variant['sku']}" },
            optionValues: [ $optionValuesStr ]
            }
            V;
        })->implode(",\n");

        $query = <<<GQL
        mutation {
        productVariantsBulkCreate(
            productId: "$productGid",
            strategy: REMOVE_STANDALONE_VARIANT,
            variants: [ $variantsString ]
        ) {
            productVariants {
            id
            sku
            }
            userErrors {
            field
            message
            }
        }
        }
        GQL;

        return $this->sendGraphQLQuery($query);
    }


    /**
     * Imposta uno o più metafields su un'entità Shopify.
     *
     * @param string $ownerGid     GID dell'entità (es. prodotto)
     * @param array  $metafields   Lista metafields da salvare
     * @return array               Risposta con 'status' e 'body'
     */
    public function setMetafields(string $ownerGid, array $metafields): array
    {
        $metafieldStrings = collect($metafields)->map(fn($field) => <<<M
        {
        ownerId: "$ownerGid",
        namespace: "{$field['namespace']}",
        key: "{$field['key']}",
        value: "{$field['value']}",
        type: "{$field['type']}"
        }
        M)->implode(",\n");

        $query = <<<GQL
        mutation {
            metafieldsSet(metafields: [
            $metafieldStrings
            ]) {
            metafields {
                id
                key
                namespace
                value
            }
            userErrors {
                field
                message
            }
            }
        }
        GQL;

        return $this->sendGraphQLQuery($query);
    }


    /**
     * Helper per formattare correttamente i tag in formato GraphQL.
     * Esempio: ["test", "bulk"] → "test","bulk"
     */
    private function formatTagsForGraphQL(array $tags): string
    {
        return collect($tags)
            ->map(fn($t) => '"' . addslashes($t) . '"')
            ->implode(',');
    }


    /**
     * Esegue una richiesta GraphQL a Shopify con le intestazioni standard.
     *
     * @param string $query La query GraphQL (mutation o query)
     * @return array Risposta con 'status' HTTP e 'body' decodificato
     */
    private function sendGraphQLQuery(string $query): array
    {
        $shopUrl = config('services.shopify.shop_url');
        $accessToken = config('services.shopify.access_token');

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
            'Content-Type' => 'application/json',
        ])->post("https://{$shopUrl}/admin/api/2025-04/graphql.json", [
            'query' => $query,
        ]);

        return [
            'status' => $response->status(),
            'body' => $response->json(),
        ];
    }

    /**
     * Recupera le varianti di un prodotto da Shopify usando l'ID globale (gid).
     *
     * @param string $productGid L'ID globale del prodotto in formato gid (es. "gid://shopify/Product/1234567890")
     * @return array Risposta con 'status' HTTP e 'body' contenente le varianti (id e sku)
     */
    public function getProductVariants(string $productGid): array
    {
        $query = <<<GQL
        query {
            product(id: "$productGid") {
                variants(first: 100) {
                    edges {
                        node {
                            id
                            sku
                        }
                    }
                }
            }
        }
        GQL;

        return $this->sendGraphQLQuery($query);
    }

    
}
