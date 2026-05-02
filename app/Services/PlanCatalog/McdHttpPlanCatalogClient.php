<?php

namespace App\Services\PlanCatalog;

use App\Contracts\PlanCatalog\PlanCatalogClient;
use Illuminate\Support\Facades\Http;

/**
 * MCD read-only catalogue: GET airtime, GET data/{NETWORK} (same shape as Planet F client).
 */
class McdHttpPlanCatalogClient implements PlanCatalogClient
{
    public function fetchAirtimePlans(): array
    {
        $response = $this->request('airtime');

        $rows = is_array($response) ? ($response['data'] ?? []) : [];

        return $this->normalizeList(is_array($rows) ? $rows : []);
    }

    public function fetchDataPlans(string $networkPathSegment): array
    {
        $response = $this->request('data/'.$networkPathSegment);

        if (! is_array($response)) {
            return [];
        }

        $rows = $response['data'] ?? [];

        return $this->normalizeList(is_array($rows) ? $rows : []);
    }

    private function request(string $relativePath): mixed
    {
        $base = (string) config('services.mcd.catalog_base_url', '');
        if ($base === '') {
            return null;
        }

        $fullUrl = rtrim($base, '/').'/'.ltrim($relativePath, '/');

        $auth = (string) (config('services.mcd.catalog_authorization') ?? '');
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
        if ($auth !== '') {
            $headers['Authorization'] = $auth;
        }

        $timeout = max(5, (int) config('services.mcd.timeout_seconds', 30));

        return Http::withHeaders($headers)
            ->timeout($timeout)
            ->get($fullUrl)
            ->json();
    }

    /**
     * @param  list<mixed>  $list
     * @return list<array<string, mixed>>
     */
    private function normalizeList(array $list): array
    {
        $out = [];
        foreach ($list as $item) {
            if (! is_array($item)) {
                continue;
            }
            $out[] = $this->normalizePlanRow($item);
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function normalizePlanRow(array $row): array
    {
        $coded = $row['coded'] ?? $row['code'] ?? null;
        $name = $row['name'] ?? $row['product'] ?? $row['plan_name'] ?? '';
        $price = $row['price'] ?? $row['amount'] ?? null;

        return array_merge($row, [
            'coded' => $coded,
            'name' => $name,
            'price' => $price,
        ]);
    }
}
